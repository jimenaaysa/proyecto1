<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminInventarioController extends Controller
{
    private const UMBRAL_VARIANTE_BAJO = 5;
    private const UMBRAL_INSUMO_BAJO  = 10;

    private function soloAdmin(): void
    {
        abort_unless(Auth::check() && (int) Auth::user()->Id_rol === 2, 403);
    }

    public function resumen(Request $request)
    {
        $this->soloAdmin();

        $q = mb_strtolower(trim((string) $request->query('q', '')));
        $soloBajo = $request->boolean('bajo_stock');

        $variantes = DB::table('variante_producto as v')
            ->join('producto as p', 'p.Id_producto', '=', 'v.Id_producto')
            ->leftJoin('categoria as c', 'c.Id_categoria', '=', 'p.Id_categoria')
            ->select(
                'v.Id_variante',
                'v.Id_producto',
                'v.SKU',
                'v.Talle',
                'v.Color',
                'v.Precio_Venta',
                'v.Stock_Actual',
                'p.Nombre as Producto',
                'p.Activo as Producto_Activo',
                'c.Nombre as Categoria'
            )
            ->orderBy('v.Stock_Actual')
            ->orderBy('p.Nombre')
            ->orderBy('v.Id_variante')
            ->get()
            ->map(function ($v) {
                $stock = (int) $v->Stock_Actual;
                return [
                    'id'              => (int) $v->Id_variante,
                    'id_producto'     => (int) $v->Id_producto,
                    'sku'             => $v->SKU,
                    'producto'        => $v->Producto,
                    'categoria'       => $v->Categoria ?: 'Sin categoría',
                    'producto_activo' => (int) $v->Producto_Activo,
                    'talle'           => $v->Talle,
                    'color'           => $v->Color,
                    'precio_venta'    => (float) $v->Precio_Venta,
                    'stock_actual'    => $stock,
                    'bajo_stock'      => $stock <= self::UMBRAL_VARIANTE_BAJO,
                ];
            });

        $insumos = DB::table('insumo as i')
            ->leftJoin('proveedor as pr', 'pr.Id_proveedor', '=', 'i.Id_proveedor')
            ->select(
                'i.Id_insumo',
                'i.Id_proveedor',
                'i.Nombre',
                'i.Unidad_Medida',
                'i.Stock_Disponible',
                'i.Costo_Actual as Costo_Unitario_Actual',
                'pr.Nombre_Empresa as Proveedor'
            )
            ->orderBy('i.Stock_Disponible')
            ->orderBy('i.Nombre')
            ->orderBy('i.Id_insumo')
            ->get()
            ->map(function ($i) {
                $stock = (float) $i->Stock_Disponible;
                return [
                    'id'               => (int) $i->Id_insumo,
                    'id_proveedor'     => $i->Id_proveedor ? (int) $i->Id_proveedor : null,
                    'nombre'           => $i->Nombre,
                    'proveedor'        => $i->Proveedor ?: 'Sin proveedor',
                    'unidad_medida'    => $i->Unidad_Medida,
                    'stock_disponible' => $stock,
                    'costo_unitario'   => (float) $i->Costo_Unitario_Actual,
                    'bajo_stock'       => $stock <= self::UMBRAL_INSUMO_BAJO,
                ];
            });

        $metricas = [
            'total_variantes'      => $variantes->count(),
            'unidades_variantes'   => (int) $variantes->sum('stock_actual'),
            'variantes_bajo_stock' => $variantes->where('bajo_stock', true)->count(),
            'total_insumos'        => $insumos->count(),
            'insumos_bajo_stock'   => $insumos->where('bajo_stock', true)->count(),
            'total_movimientos'    => (int) DB::table('movimiento_stock')->count(),
        ];

        $variantesFiltradas = $variantes->filter(function ($item) use ($q, $soloBajo) {
            if ($soloBajo && !$item['bajo_stock']) {
                return false;
            }
            if ($q === '') {
                return true;
            }
            $texto = mb_strtolower(implode(' ', [
                $item['sku'] ?? '',
                $item['producto'] ?? '',
                $item['categoria'] ?? '',
                $item['talle'] ?? '',
                $item['color'] ?? '',
            ]));
            return str_contains($texto, $q);
        })->values();

        $insumosFiltrados = $insumos->filter(function ($item) use ($q, $soloBajo) {
            if ($soloBajo && !$item['bajo_stock']) {
                return false;
            }
            if ($q === '') {
                return true;
            }
            $texto = mb_strtolower(implode(' ', [
                $item['nombre'] ?? '',
                $item['proveedor'] ?? '',
                $item['unidad_medida'] ?? '',
            ]));
            return str_contains($texto, $q);
        })->values();

        return response()->json([
            'metricas'  => $metricas,
            'variantes' => $variantesFiltradas,
            'insumos'   => $insumosFiltrados,
        ]);
    }

    public function movimientos(Request $request)
    {
        $this->soloAdmin();

        $tipo   = $request->query('tipo');
        $origen = $request->query('origen');
        $q      = mb_strtolower(trim((string) $request->query('q', '')));
        $limite = min(200, max(10, (int) $request->query('limite', 60)));

        $filas = DB::table('movimiento_stock as m')
            ->leftJoin('variante_producto as v', 'v.Id_variante', '=', 'm.Id_variante')
            ->leftJoin('producto as p', 'p.Id_producto', '=', 'v.Id_producto')
            ->leftJoin('insumo as i', 'i.Id_insumo', '=', 'm.Id_insumo')
            ->select(
                'm.Id_movimiento',
                'm.Id_variante',
                'm.Id_insumo',
                'm.Tipo_Movimiento',
                'm.Cantidad',
                'm.Motivo',
                'm.Fecha_Movimiento',
                'v.SKU',
                'v.Talle',
                'v.Color',
                'p.Nombre as Producto',
                'i.Nombre as Insumo',
                'i.Unidad_Medida'
            )
            ->orderByDesc('m.Id_movimiento')
            ->limit($limite)
            ->get()
            ->map(function ($m) {
                $esVariante = !is_null($m->Id_variante);
                $detalleVariante = trim(implode(' · ', array_filter([
                    $m->Producto,
                    $m->Talle,
                    $m->Color,
                ])));

                return [
                    'id'               => (int) $m->Id_movimiento,
                    'origen'           => $esVariante ? 'variante' : 'insumo',
                    'id_variante'      => $m->Id_variante ? (int) $m->Id_variante : null,
                    'id_insumo'        => $m->Id_insumo ? (int) $m->Id_insumo : null,
                    'item'             => $esVariante
                        ? ($detalleVariante !== '' ? $detalleVariante : 'Variante #' . $m->Id_variante)
                        : ($m->Insumo ?: 'Insumo #' . $m->Id_insumo),
                    'extra'            => $esVariante
                        ? ($m->SKU ? 'SKU ' . $m->SKU : 'Variante')
                        : ($m->Unidad_Medida ?: 'Insumo'),
                    'tipo_movimiento'  => $m->Tipo_Movimiento,
                    'cantidad'         => (float) $m->Cantidad,
                    'motivo'           => $m->Motivo ?: '—',
                    'fecha_movimiento' => $m->Fecha_Movimiento,
                ];
            });

        $filtradas = $filas->filter(function ($item) use ($tipo, $origen, $q) {
            if (in_array($tipo, ['Entrada', 'Salida'], true) && $item['tipo_movimiento'] !== $tipo) {
                return false;
            }
            if (in_array($origen, ['variante', 'insumo'], true) && $item['origen'] !== $origen) {
                return false;
            }
            if ($q === '') {
                return true;
            }
            $texto = mb_strtolower(implode(' ', [
                $item['item'],
                $item['extra'],
                $item['motivo'],
                $item['tipo_movimiento'],
            ]));
            return str_contains($texto, $q);
        })->values();

        return response()->json($filtradas);
    }

    public function registrarMovimiento(Request $request)
    {
        $this->soloAdmin();

        $datos = $request->validate([
            'destino'         => ['required', 'in:variante,insumo'],
            'id_item'         => ['required', 'integer', 'min:1'],
            'tipo_movimiento' => ['required', 'in:Entrada,Salida'],
            'cantidad'        => ['required', 'numeric', 'gt:0', 'max:1000000'],
            'motivo'          => ['required', 'string', 'min:2', 'max:255'],
        ], [
            'destino.required'         => 'Elegí si el movimiento es para una variante o un insumo.',
            'destino.in'               => 'El destino del movimiento no es válido.',
            'id_item.required'         => 'Elegí el ítem a actualizar.',
            'id_item.integer'          => 'El ítem seleccionado no es válido.',
            'tipo_movimiento.required' => 'Elegí si es Entrada o Salida.',
            'tipo_movimiento.in'       => 'El tipo de movimiento tiene que ser Entrada o Salida.',
            'cantidad.required'        => 'Completá la cantidad.',
            'cantidad.numeric'         => 'La cantidad tiene que ser un número.',
            'cantidad.gt'              => 'La cantidad tiene que ser mayor a cero.',
            'cantidad.max'             => 'La cantidad supera el límite permitido.',
            'motivo.required'          => 'Escribí el motivo del movimiento.',
            'motivo.min'               => 'El motivo tiene que tener al menos 2 caracteres.',
            'motivo.max'               => 'El motivo puede tener hasta 255 caracteres.',
        ]);

        $destino  = $datos['destino'];
        $idItem   = (int) $datos['id_item'];
        $tipo     = $datos['tipo_movimiento'];
        $motivo   = trim($datos['motivo']);

        try {
            $resultado = DB::transaction(function () use ($destino, $idItem, $tipo, $datos, $motivo) {
                if ($destino === 'variante') {
                    $cantidad = (int) round((float) $datos['cantidad']);
                    if ($cantidad < 1) {
                        return response()->json(['message' => 'Para una variante, la cantidad tiene que ser al menos 1 unidad.'], 422);
                    }

                    $variante = DB::table('variante_producto')
                        ->where('Id_variante', $idItem)
                        ->lockForUpdate()
                        ->first();

                    if (!$variante) {
                        return response()->json(['message' => 'La variante seleccionada no existe.'], 404);
                    }

                    $stockActual = (int) $variante->Stock_Actual;
                    if ($tipo === 'Salida' && $stockActual < $cantidad) {
                        return response()->json([
                            'message' => 'No hay stock suficiente. Stock actual: ' . $stockActual . '.',
                        ], 422);
                    }

                    $nuevoStock = $tipo === 'Entrada'
                        ? $stockActual + $cantidad
                        : $stockActual - $cantidad;

                    DB::table('variante_producto')
                        ->where('Id_variante', $idItem)
                        ->update(['Stock_Actual' => $nuevoStock]);

                    DB::table('movimiento_stock')->insert([
                        'Id_variante'     => $idItem,
                        'Id_insumo'       => null,
                        'Tipo_Movimiento' => $tipo,
                        'Cantidad'        => $cantidad,
                        'Motivo'          => $motivo,
                    ]);

                    return response()->json([
                        'message'    => 'Movimiento registrado. Nuevo stock: ' . $nuevoStock . '.',
                        'stock_nuevo' => $nuevoStock,
                    ], 201);
                }

                $cantidad = round((float) $datos['cantidad'], 3);
                $insumo = DB::table('insumo')
                    ->where('Id_insumo', $idItem)
                    ->lockForUpdate()
                    ->first();

                if (!$insumo) {
                    return response()->json(['message' => 'El insumo seleccionado no existe.'], 404);
                }

                $stockActual = (float) $insumo->Stock_Disponible;
                if ($tipo === 'Salida' && $stockActual < $cantidad) {
                    return response()->json([
                        'message' => 'No hay stock suficiente del insumo. Disponible: ' . $stockActual . '.',
                    ], 422);
                }

                $nuevoStock = $tipo === 'Entrada'
                    ? round($stockActual + $cantidad, 3)
                    : round($stockActual - $cantidad, 3);

                DB::table('insumo')
                    ->where('Id_insumo', $idItem)
                    ->update(['Stock_Disponible' => $nuevoStock]);

                DB::table('movimiento_stock')->insert([
                    'Id_variante'     => null,
                    'Id_insumo'       => $idItem,
                    'Tipo_Movimiento' => $tipo,
                    'Cantidad'        => $cantidad,
                    'Motivo'          => $motivo,
                ]);

                return response()->json([
                    'message'     => 'Movimiento registrado. Nuevo stock disponible: ' . $nuevoStock . '.',
                    'stock_nuevo' => $nuevoStock,
                ], 201);
            });

            return $resultado;
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'No se pudo registrar el movimiento: ' . $e->getMessage(),
            ], 422);
        }
    }
}