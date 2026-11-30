

<?php $__env->startSection('titulo', 'Inventario'); ?>

<?php $__env->startSection('contenido'); ?>
<div class="max-w-6xl mx-auto">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
        <div>
            <h1 class="font-serif text-3xl sm:text-4xl mb-1">Inventario</h1>
            <p class="text-sm text-[#7a5c3e]">Controlá el stock de variantes e insumos y registrá entradas o salidas con motivo.</p>
        </div>
        <button id="btnNuevoMovimiento" type="button" class="rounded-full bg-[#4c3300] hover:opacity-90 text-[#faf0e6] px-6 py-3 text-xs font-bold tracking-widest uppercase transition-opacity cursor-pointer">
            Registrar movimiento
        </button>
    </div>

    <div id="avisoGlobal" class="hidden rounded-2xl px-5 py-3 text-sm mb-6"></div>

    <!-- Tarjetas resumen -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="rounded-2xl bg-white/90 border border-[#f0dfc8] p-4 shadow-sm">
            <div class="text-[10px] font-bold tracking-widest uppercase text-[#7a5c3e]">Unidades en variantes</div>
            <div id="met-unidades" class="text-2xl font-bold text-[#4c3300] mt-1">—</div>
            <div id="met-variantes" class="text-xs text-[#7a5c3e] mt-1">0 variantes</div>
        </div>
        <div class="rounded-2xl bg-white/90 border border-[#f0dfc8] p-4 shadow-sm">
            <div class="text-[10px] font-bold tracking-widest uppercase text-[#7a5c3e]">Variantes stock bajo</div>
            <div id="met-var-bajo" class="text-2xl font-bold text-[#4c3300] mt-1">—</div>
            <div class="text-xs text-[#7a5c3e] mt-1">5 unidades o menos</div>
        </div>
        <div class="rounded-2xl bg-white/90 border border-[#f0dfc8] p-4 shadow-sm">
            <div class="text-[10px] font-bold tracking-widest uppercase text-[#7a5c3e]">Insumos stock bajo</div>
            <div id="met-ins-bajo" class="text-2xl font-bold text-[#4c3300] mt-1">—</div>
            <div id="met-insumos" class="text-xs text-[#7a5c3e] mt-1">0 insumos · ≤ 10</div>
        </div>
        <div class="rounded-2xl bg-white/90 border border-[#f0dfc8] p-4 shadow-sm">
            <div class="text-[10px] font-bold tracking-widest uppercase text-[#7a5c3e]">Movimientos registrados</div>
            <div id="met-movimientos" class="text-2xl font-bold text-[#4c3300] mt-1">—</div>
            <div class="text-xs text-[#7a5c3e] mt-1">Historial completo</div>
        </div>
    </div>

    <!-- Filtros y pestañas -->
    <div class="bg-white/90 border border-[#f0dfc8] rounded-3xl p-4 sm:p-5 mb-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="flex flex-wrap gap-2">
            <button type="button" data-tab="variantes" class="tab-btn rounded-full bg-[#4c3300] text-[#faf0e6] px-5 py-2 text-xs font-bold tracking-widest uppercase cursor-pointer">
                Variantes
            </button>
            <button type="button" data-tab="insumos" class="tab-btn rounded-full bg-[#faf0e6] border border-[#f0dfc8] text-[#4c3300] hover:bg-[#f2a6a6]/40 px-5 py-2 text-xs font-bold tracking-widest uppercase cursor-pointer">
                Insumos
            </button>
            <button type="button" data-tab="movimientos" class="tab-btn rounded-full bg-[#faf0e6] border border-[#f0dfc8] text-[#4c3300] hover:bg-[#f2a6a6]/40 px-5 py-2 text-xs font-bold tracking-widest uppercase cursor-pointer">
                Movimientos
            </button>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 lg:w-auto w-full">
            <input id="buscador" type="search" placeholder="Buscar por nombre, SKU, talle, color o motivo..." class="sm:w-72 rounded-full border border-[#f0dfc8] bg-[#faf0e6]/60 px-5 py-2 text-sm outline-none focus:border-[#f2a6a6]">
            <label id="cajaBajoStock" class="flex items-center gap-2 text-xs font-semibold text-[#4c3300] px-3 py-2 rounded-full bg-[#faf0e6] border border-[#f0dfc8] cursor-pointer select-none">
                <input id="soloBajoStock" type="checkbox" class="w-4 h-4 accent-[#4c3300]">
                Solo stock bajo
            </label>
        </div>
    </div>

    <!-- Estado de carga / vacío -->
    <div id="estado" class="rounded-2xl bg-white/80 border border-[#f0dfc8] p-6 text-sm text-[#7a5c3e]">Cargando inventario...</div>

    <!-- Sección Variantes -->
    <div id="sec-variantes" class="hidden rounded-2xl bg-white border border-[#f0dfc8] overflow-x-auto shadow-sm">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-[10px] font-bold tracking-widest uppercase text-[#7a5c3e] border-b border-[#f0dfc8]">
                    <th class="px-4 py-3">SKU</th>
                    <th class="px-4 py-3">Producto</th>
                    <th class="px-4 py-3">Talle / Color</th>
                    <th class="px-4 py-3">Precio</th>
                    <th class="px-4 py-3">Stock</th>
                    <th class="px-4 py-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody id="filas-variantes"></tbody>
        </table>
    </div>

    <!-- Sección Insumos -->
    <div id="sec-insumos" class="hidden rounded-2xl bg-white border border-[#f0dfc8] overflow-x-auto shadow-sm">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-[10px] font-bold tracking-widest uppercase text-[#7a5c3e] border-b border-[#f0dfc8]">
                    <th class="px-4 py-3">Insumo</th>
                    <th class="px-4 py-3">Proveedor</th>
                    <th class="px-4 py-3">Unidad</th>
                    <th class="px-4 py-3">Costo unit.</th>
                    <th class="px-4 py-3">Disponible</th>
                    <th class="px-4 py-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody id="filas-insumos"></tbody>
        </table>
    </div>

    <!-- Sección Movimientos -->
    <div id="sec-movimientos" class="hidden space-y-4">
        <div class="flex flex-wrap gap-3">
            <select id="filtroTipo" class="rounded-full border border-[#f0dfc8] bg-white px-4 py-2 text-xs font-semibold text-[#4c3300] outline-none focus:border-[#f2a6a6]">
                <option value="">Todos los tipos</option>
                <option value="Entrada">Entrada</option>
                <option value="Salida">Salida</option>
            </select>
            <select id="filtroOrigen" class="rounded-full border border-[#f0dfc8] bg-white px-4 py-2 text-xs font-semibold text-[#4c3300] outline-none focus:border-[#f2a6a6]">
                <option value="">Variantes e insumos</option>
                <option value="variante">Solo variantes</option>
                <option value="insumo">Solo insumos</option>
            </select>
        </div>

        <div id="tablaMovimientos" class="rounded-2xl bg-white border border-[#f0dfc8] overflow-x-auto shadow-sm">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-[10px] font-bold tracking-widest uppercase text-[#7a5c3e] border-b border-[#f0dfc8]">
                        <th class="px-4 py-3">Fecha</th>
                        <th class="px-4 py-3">Ítem</th>
                        <th class="px-4 py-3">Tipo</th>
                        <th class="px-4 py-3">Cantidad</th>
                        <th class="px-4 py-3">Motivo</th>
                    </tr>
                </thead>
                <tbody id="filas-movimientos"></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal / Panel para registrar movimiento -->
<div id="modalMovimiento" class="hidden fixed inset-0 z-50 bg-black/30 flex items-center justify-center p-4">
    <div class="w-full max-w-lg rounded-3xl bg-[#fdfaf7] border border-[#f0dfc8] p-6 shadow-xl">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-serif text-2xl text-[#4c3300]">Registrar movimiento</h2>
            <button id="cerrarModal" type="button" class="text-3xl leading-none text-[#7a5c3e] hover:text-[#4c3300] cursor-pointer">&times;</button>
        </div>

        <div id="errorModal" class="hidden rounded-2xl px-4 py-3 text-sm mb-4 bg-[#f2a6a6]/40 text-[#4c3300]"></div>

        <form id="formMovimiento" class="space-y-4">
            <div>
                <label for="movDestino" class="block text-[10px] font-bold tracking-widest uppercase text-[#7a5c3e] mb-1">Tipo de ítem</label>
                <select id="movDestino" class="w-full rounded-full border border-[#f0dfc8] bg-[#faf0e6] px-4 py-2.5 text-sm text-[#4c3300] outline-none focus:border-[#f2a6a6]">
                    <option value="variante">Variante de producto</option>
                    <option value="insumo">Insumo</option>
                </select>
            </div>

            <div>
                <label for="movItem" class="block text-[10px] font-bold tracking-widest uppercase text-[#7a5c3e] mb-1">Seleccionar ítem</label>
                <select id="movItem" class="w-full rounded-full border border-[#f0dfc8] bg-[#faf0e6] px-4 py-2.5 text-sm text-[#4c3300] outline-none focus:border-[#f2a6a6]"></select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="movTipo" class="block text-[10px] font-bold tracking-widest uppercase text-[#7a5c3e] mb-1">Movimiento</label>
                    <select id="movTipo" class="w-full rounded-full border border-[#f0dfc8] bg-[#faf0e6] px-4 py-2.5 text-sm text-[#4c3300] outline-none focus:border-[#f2a6a6]">
                        <option value="Entrada">Entrada (+)</option>
                        <option value="Salida">Salida (-)</option>
                    </select>
                </div>

                <div>
                    <label for="movCantidad" class="block text-[10px] font-bold tracking-widest uppercase text-[#7a5c3e] mb-1">Cantidad</label>
                    <input id="movCantidad" type="number" step="any" min="0.001" required placeholder="Ej: 10" class="w-full rounded-full border border-[#f0dfc8] bg-[#faf0e6] px-4 py-2.5 text-sm text-[#4c3300] outline-none focus:border-[#f2a6a6]">
                </div>
            </div>

            <div>
                <label for="movMotivo" class="block text-[10px] font-bold tracking-widest uppercase text-[#7a5c3e] mb-1">Motivo</label>
                <input id="movMotivo" type="text" maxlength="255" required placeholder="Ej: Reposición de taller, ajuste de conteo..." class="w-full rounded-full border border-[#f0dfc8] bg-[#faf0e6] px-4 py-2.5 text-sm text-[#4c3300] outline-none focus:border-[#f2a6a6]">
            </div>

            <div class="pt-2 flex items-center justify-end gap-3">
                <button id="cancelarModal" type="button" class="rounded-full bg-[#faf0e6] border border-[#f0dfc8] text-[#4c3300] text-xs font-semibold px-5 py-2.5 hover:bg-[#f2a6a6]/40 cursor-pointer">
                    Cancelar
                </button>
                <button id="guardarMovimiento" type="submit" class="rounded-full bg-[#f2a6a6] text-[#4c3300] text-xs font-bold tracking-widest uppercase px-6 py-2.5 hover:opacity-90 cursor-pointer disabled:opacity-50">
                    Guardar
                </button>
            </div>
        </form>
    </div>
</div>

<script>
(function () {
    const urlResumen = "<?php echo e(url('/api/admin/inventario')); ?>";
    const urlMovimientos = "<?php echo e(url('/api/admin/inventario/movimientos')); ?>";
    const urlRegistrar = "<?php echo e(url('/api/admin/inventario/movimiento')); ?>";
    const token = document.querySelector('meta[name="csrf-token"]').content;

    const estado = document.getElementById('estado');
    const avisoGlobal = document.getElementById('avisoGlobal');
    const buscador = document.getElementById('buscador');
    const soloBajoStock = document.getElementById('soloBajoStock');
    const cajaBajoStock = document.getElementById('cajaBajoStock');
    const filtroTipo = document.getElementById('filtroTipo');
    const filtroOrigen = document.getElementById('filtroOrigen');

    const secVariantes = document.getElementById('sec-variantes');
    const secInsumos = document.getElementById('sec-insumos');
    const secMovimientos = document.getElementById('sec-movimientos');
    const filasVariantes = document.getElementById('filas-variantes');
    const filasInsumos = document.getElementById('filas-insumos');
    const filasMovimientos = document.getElementById('filas-movimientos');

    const modal = document.getElementById('modalMovimiento');
    const form = document.getElementById('formMovimiento');
    const errorModal = document.getElementById('errorModal');
    const movDestino = document.getElementById('movDestino');
    const movItem = document.getElementById('movItem');
    const movTipo = document.getElementById('movTipo');
    const movCantidad = document.getElementById('movCantidad');
    const movMotivo = document.getElementById('movMotivo');
    const guardarMovimiento = document.getElementById('guardarMovimiento');

    let pestanaActual = 'variantes';
    let datosVariantes = [];
    let datosInsumos = [];
    let timer = null;

    function crear(tag, clases, texto) {
        const el = document.createElement(tag);
        if (clases) el.className = clases;
        if (texto !== undefined && texto !== null) el.textContent = texto;
        return el;
    }

    function pesos(n) {
        return '$' + Number(n || 0).toLocaleString('es-AR', { minimumFractionDigits: 0, maximumFractionDigits: 2 });
    }

    function mostrarAviso(texto, esError) {
        avisoGlobal.textContent = texto;
        avisoGlobal.className = 'rounded-2xl px-5 py-3 text-sm mb-6 ' + (esError ? 'bg-[#f2a6a6]/40 text-[#4c3300]' : 'bg-[#e4f1df] text-[#2f4a26]');
    }

    function poblarSelectorItems(destinoSeleccionado, idSeleccionado, tipoSeleccionado) {
        const dest = destinoSeleccionado || movDestino.value;
        movDestino.value = dest;
        if (tipoSeleccionado) movTipo.value = tipoSeleccionado;

        movItem.replaceChildren();
        const lista = dest === 'variante' ? datosVariantes : datosInsumos;

        if (!lista.length) {
            const op = crear('option', null, 'No hay ítems disponibles');
            op.value = '';
            movItem.appendChild(op);
            return;
        }

        lista.forEach(function (item) {
            const texto = dest === 'variante'
                ? item.producto + ' · ' + [item.talle, item.color].filter(Boolean).join(' / ') + ' (Stock: ' + item.stock_actual + ')'
                : item.nombre + ' (' + item.unidad_medida + ' · Disp: ' + item.stock_disponible + ')';
            const op = crear('option', null, texto);
            op.value = String(item.id);
            movItem.appendChild(op);
        });

        if (idSeleccionado) {
            movItem.value = String(idSeleccionado);
        }
    }

    function abrirModal(destino, idItem, tipo) {
        errorModal.classList.add('hidden');
        errorModal.textContent = '';
        movCantidad.value = '';
        movMotivo.value = '';
        poblarSelectorItems(destino || 'variante', idItem || null, tipo || 'Entrada');
        modal.classList.remove('hidden');
    }

    function cerrarModal() {
        modal.classList.add('hidden');
    }

    function actualizarMetricas(m) {
        if (!m) return;
        document.getElementById('met-unidades').textContent = Number(m.unidades_variantes || 0).toLocaleString('es-AR');
        document.getElementById('met-variantes').textContent = (m.total_variantes || 0) + ' variantes';
        document.getElementById('met-var-bajo').textContent = m.variantes_bajo_stock || 0;
        document.getElementById('met-ins-bajo').textContent = m.insumos_bajo_stock || 0;
        document.getElementById('met-insumos').textContent = (m.total_insumos || 0) + ' insumos · ≤ 10';
        document.getElementById('met-movimientos').textContent = m.total_movimientos || 0;
    }

    function badgeStock(bajo) {
        return bajo
            ? crear('span', 'ml-2 inline-block rounded-full bg-[#f2a6a6] text-[#4c3300] text-[10px] font-bold px-2 py-0.5', 'Bajo')
            : null;
    }

    function renderVariantes(lista) {
        filasVariantes.replaceChildren();
        if (!lista.length) {
            secVariantes.classList.add('hidden');
            estado.style.display = 'block';
            estado.textContent = 'No hay variantes que coincidan con el filtro.';
            return;
        }
        estado.style.display = 'none';
        secVariantes.classList.remove('hidden');

        lista.forEach(function (v) {
            const tr = crear('tr', 'border-b border-[#f0dfc8] last:border-0 ' + (v.bajo_stock ? 'bg-[#fff4f4]' : ''));
            tr.appendChild(crear('td', 'px-4 py-3 text-xs font-mono text-[#7a5c3e]', v.sku || '—'));

            const tdProd = crear('td', 'px-4 py-3');
            tdProd.appendChild(crear('div', 'font-semibold text-[#4c3300]', v.producto));
            tdProd.appendChild(crear('div', 'text-xs text-[#7a5c3e]', v.categoria));
            tr.appendChild(tdProd);

            tr.appendChild(crear('td', 'px-4 py-3 text-xs', [v.talle, v.color].filter(Boolean).join(' · ') || '—'));
            tr.appendChild(crear('td', 'px-4 py-3 whitespace-nowrap', pesos(v.precio_venta)));

            const tdStock = crear('td', 'px-4 py-3 whitespace-nowrap font-bold');
            tdStock.appendChild(document.createTextNode(String(v.stock_actual)));
            const badge = badgeStock(v.bajo_stock);
            if (badge) tdStock.appendChild(badge);
            tr.appendChild(tdStock);

            const tdAcc = crear('td', 'px-4 py-3 text-right whitespace-nowrap space-x-2');
            const btnEntrada = crear('button', 'rounded-full bg-[#4c3300] text-[#faf0e6] text-xs font-semibold px-3 py-1.5 hover:opacity-90 cursor-pointer', '+ Entrada');
            btnEntrada.type = 'button';
            btnEntrada.addEventListener('click', function () { abrirModal('variante', v.id, 'Entrada'); });

            const btnSalida = crear('button', 'rounded-full bg-[#faf0e6] border border-[#f0dfc8] text-[#4c3300] text-xs font-semibold px-3 py-1.5 hover:bg-[#f2a6a6]/40 cursor-pointer', '- Salida');
            btnSalida.type = 'button';
            btnSalida.addEventListener('click', function () { abrirModal('variante', v.id, 'Salida'); });

            tdAcc.appendChild(btnEntrada);
            tdAcc.appendChild(btnSalida);
            tr.appendChild(tdAcc);
            filasVariantes.appendChild(tr);
        });
    }

    function renderInsumos(lista) {
        filasInsumos.replaceChildren();
        if (!lista.length) {
            secInsumos.classList.add('hidden');
            estado.style.display = 'block';
            estado.textContent = 'No hay insumos que coincidan con el filtro.';
            return;
        }
        estado.style.display = 'none';
        secInsumos.classList.remove('hidden');

        lista.forEach(function (i) {
            const tr = crear('tr', 'border-b border-[#f0dfc8] last:border-0 ' + (i.bajo_stock ? 'bg-[#fff4f4]' : ''));
            tr.appendChild(crear('td', 'px-4 py-3 font-semibold text-[#4c3300]', i.nombre));
            tr.appendChild(crear('td', 'px-4 py-3 text-xs text-[#7a5c3e]', i.proveedor));
            tr.appendChild(crear('td', 'px-4 py-3 text-xs', i.unidad_medida));
            tr.appendChild(crear('td', 'px-4 py-3 whitespace-nowrap', pesos(i.costo_unitario)));

            const tdStock = crear('td', 'px-4 py-3 whitespace-nowrap font-bold');
            tdStock.appendChild(document.createTextNode(String(i.stock_disponible)));
            const badge = badgeStock(i.bajo_stock);
            if (badge) tdStock.appendChild(badge);
            tr.appendChild(tdStock);

            const tdAcc = crear('td', 'px-4 py-3 text-right whitespace-nowrap space-x-2');
            const btnEntrada = crear('button', 'rounded-full bg-[#4c3300] text-[#faf0e6] text-xs font-semibold px-3 py-1.5 hover:opacity-90 cursor-pointer', '+ Entrada');
            btnEntrada.type = 'button';
            btnEntrada.addEventListener('click', function () { abrirModal('insumo', i.id, 'Entrada'); });

            const btnSalida = crear('button', 'rounded-full bg-[#faf0e6] border border-[#f0dfc8] text-[#4c3300] text-xs font-semibold px-3 py-1.5 hover:bg-[#f2a6a6]/40 cursor-pointer', '- Salida');
            btnSalida.type = 'button';
            btnSalida.addEventListener('click', function () { abrirModal('insumo', i.id, 'Salida'); });

            tdAcc.appendChild(btnEntrada);
            tdAcc.appendChild(btnSalida);
            tr.appendChild(tdAcc);
            filasInsumos.appendChild(tr);
        });
    }

    function renderMovimientos(lista) {
        filasMovimientos.replaceChildren();
        if (!lista.length) {
            document.getElementById('tablaMovimientos').classList.add('hidden');
            estado.style.display = 'block';
            estado.textContent = 'No hay movimientos para mostrar.';
            return;
        }
        estado.style.display = 'none';
        document.getElementById('tablaMovimientos').classList.remove('hidden');

        lista.forEach(function (m) {
            const esEntrada = m.tipo_movimiento === 'Entrada';
            const tr = crear('tr', 'border-b border-[#f0dfc8] last:border-0');
            tr.appendChild(crear('td', 'px-4 py-3 text-xs text-[#7a5c3e] whitespace-nowrap', m.fecha_movimiento || '—'));

            const tdItem = crear('td', 'px-4 py-3');
            tdItem.appendChild(crear('div', 'font-semibold text-[#4c3300]', m.item));
            tdItem.appendChild(crear('div', 'text-xs text-[#7a5c3e]', m.extra));
            tr.appendChild(tdItem);

            const chipClase = esEntrada ? 'bg-[#e4f1df] text-[#2f4a26]' : 'bg-[#f2a6a6]/50 text-[#4c3300]';
            tr.appendChild(crear('td', 'px-4 py-3 whitespace-nowrap', '')).appendChild(
                crear('span', 'inline-block rounded-full text-xs font-semibold px-3 py-1 ' + chipClase, m.tipo_movimiento)
            );

            tr.appendChild(crear('td', 'px-4 py-3 font-bold whitespace-nowrap', (esEntrada ? '+' : '-') + m.cantidad));
            tr.appendChild(crear('td', 'px-4 py-3 text-sm text-[#4c3300]', m.motivo));
            filasMovimientos.appendChild(tr);
        });
    }

    async function cargarResumen() {
        secVariantes.classList.add('hidden');
        secInsumos.classList.add('hidden');
        secMovimientos.classList.add('hidden');
        estado.style.display = 'block';
        estado.textContent = 'Cargando inventario...';

        const params = new URLSearchParams();
        if (buscador.value.trim()) params.set('q', buscador.value.trim());
        if (soloBajoStock.checked) params.set('bajo_stock', '1');

        try {
            const resp = await fetch(urlResumen + '?' + params.toString(), { headers: { 'Accept': 'application/json' } });
            if (!resp.ok) throw new Error('Error ' + resp.status);
            const data = await resp.json();

            actualizarMetricas(data.metricas);
            datosVariantes = data.variantes || [];
            datosInsumos = data.insumos || [];

            if (pestanaActual === 'variantes') {
                renderVariantes(datosVariantes);
            } else if (pestanaActual === 'insumos') {
                renderInsumos(datosInsumos);
            }
        } catch (e) {
            estado.style.display = 'block';
            estado.textContent = 'No se pudo cargar el inventario. (' + e.message + ')';
        }
    }

    async function cargarMovimientos() {
        secVariantes.classList.add('hidden');
        secInsumos.classList.add('hidden');
        estado.style.display = 'block';
        estado.textContent = 'Cargando movimientos...';

        const params = new URLSearchParams();
        if (buscador.value.trim()) params.set('q', buscador.value.trim());
        if (filtroTipo.value) params.set('tipo', filtroTipo.value);
        if (filtroOrigen.value) params.set('origen', filtroOrigen.value);

        try {
            const resp = await fetch(urlMovimientos + '?' + params.toString(), { headers: { 'Accept': 'application/json' } });
            if (!resp.ok) throw new Error('Error ' + resp.status);
            const lista = await resp.json();
            secMovimientos.classList.remove('hidden');
            renderMovimientos(lista);
        } catch (e) {
            secMovimientos.classList.add('hidden');
            estado.style.display = 'block';
            estado.textContent = 'No se pudieron cargar los movimientos. (' + e.message + ')';
        }
    }

    function cambiarPestana(nueva) {
        pestanaActual = nueva;
        document.querySelectorAll('.tab-btn').forEach(function (btn) {
            const activa = btn.dataset.tab === nueva;
            btn.className = 'tab-btn rounded-full px-5 py-2 text-xs font-bold tracking-widest uppercase cursor-pointer ' +
                (activa ? 'bg-[#4c3300] text-[#faf0e6]' : 'bg-[#faf0e6] border border-[#f0dfc8] text-[#4c3300] hover:bg-[#f2a6a6]/40');
        });

        cajaBajoStock.classList.toggle('hidden', nueva === 'movimientos');

        if (nueva === 'movimientos') {
            cargarMovimientos();
        } else {
            cargarResumen();
        }
    }

    document.querySelectorAll('.tab-btn').forEach(function (btn) {
        btn.addEventListener('click', function () { cambiarPestana(btn.dataset.tab); });
    });

    buscador.addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(function () {
            pestanaActual === 'movimientos' ? cargarMovimientos() : cargarResumen();
        }, 250);
    });

    soloBajoStock.addEventListener('change', cargarResumen);
    filtroTipo.addEventListener('change', cargarMovimientos);
    filtroOrigen.addEventListener('change', cargarMovimientos);

    document.getElementById('btnNuevoMovimiento').addEventListener('click', function () {
        abrirModal(pestanaActual === 'insumos' ? 'insumo' : 'variante', null, 'Entrada');
    });
    document.getElementById('cerrarModal').addEventListener('click', cerrarModal);
    document.getElementById('cancelarModal').addEventListener('click', cerrarModal);
    modal.addEventListener('click', function (e) {
        if (e.target === modal) cerrarModal();
    });
    movDestino.addEventListener('change', function () {
        poblarSelectorItems(movDestino.value, null, null);
    });

    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        errorModal.classList.add('hidden');
        guardarMovimiento.disabled = true;
        guardarMovimiento.textContent = 'Guardando...';

        try {
            const resp = await fetch(urlRegistrar, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({
                    destino: movDestino.value,
                    id_item: Number(movItem.value),
                    tipo_movimiento: movTipo.value,
                    cantidad: Number(movCantidad.value),
                    motivo: movMotivo.value.trim()
                })
            });

            const datos = await resp.json().catch(function () { return {}; });
            if (!resp.ok) {
                const msg = datos.errors ? Object.values(datos.errors)[0][0] : (datos.message || 'Error ' + resp.status);
                throw new Error(msg);
            }

            cerrarModal();
            mostrarAviso(datos.message || 'Movimiento registrado.', false);
            if (pestanaActual === 'movimientos') {
                await cargarMovimientos();
            } else {
                await cargarResumen();
            }
            if (window.actualizarCampanita) window.actualizarCampanita();
        } catch (err) {
            errorModal.textContent = err.message;
            errorModal.classList.remove('hidden');
        } finally {
            guardarMovimiento.disabled = false;
            guardarMovimiento.textContent = 'Guardar';
        }
    });

    cargarResumen();
})();
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Enlace Social\Desktop\tienda_virtual\resources\views/admin/inventario.blade.php ENDPATH**/ ?>