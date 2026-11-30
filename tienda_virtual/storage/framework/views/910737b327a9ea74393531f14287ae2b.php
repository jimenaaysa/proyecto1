

<?php $__env->startSection('content'); ?>
<div class="min-h-[80vh] flex items-center justify-center p-6 relative">
    <div class="relative w-full max-w-md bg-white/90 backdrop-blur-sm border border-[#f0dfc8] rounded-[2.5rem] p-8 sm:p-10 shadow-[0_20px_50px_rgba(0,0,0,0.05)]">
        
        <div class="text-center mb-8">
            <h2 class="font-serif text-3xl tracking-wide text-[#4c3300]">Creá tu cuenta</h2>
            <p class="text-[10px] font-bold tracking-widest text-[#d98c8c] uppercase mt-2">Sumate a Kiddy Shop</p>
        </div>

        <form method="POST" action="<?php echo e(route('register.post')); ?>" class="flex flex-col gap-4">
            <?php echo csrf_field(); ?>

            <div class="flex flex-col gap-1.5">
                <label for="name" class="text-[10px] font-bold tracking-widest text-[#7a5c3e] uppercase pl-2">Nombre completo</label>
                <input id="name" type="text" name="name" value="<?php echo e(old('name')); ?>" required autofocus
                    class="w-full border border-[#f0dfc8] bg-[#faf0e6] rounded-full px-5 py-3 text-sm text-[#4c3300] focus:outline-none focus:border-[#d98c8c] focus:ring-2 focus:ring-[#d98c8c]/20 transition-all">
                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500 pl-2"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="email" class="text-[10px] font-bold tracking-widest text-[#7a5c3e] uppercase pl-2">Correo electrónico</label>
                <input id="email" type="email" name="email" value="<?php echo e(old('email')); ?>" required
                    class="w-full border border-[#f0dfc8] bg-[#faf0e6] rounded-full px-5 py-3 text-sm text-[#4c3300] focus:outline-none focus:border-[#d98c8c] focus:ring-2 focus:ring-[#d98c8c]/20 transition-all">
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500 pl-2"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="password" class="text-[10px] font-bold tracking-widest text-[#7a5c3e] uppercase pl-2">Contraseña</label>
                <input id="password" type="password" name="password" required
                    class="w-full border border-[#f0dfc8] bg-[#faf0e6] rounded-full px-5 py-3 text-sm text-[#4c3300] focus:outline-none focus:border-[#d98c8c] focus:ring-2 focus:ring-[#d98c8c]/20 transition-all">
                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-500 pl-2"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="password_confirmation" class="text-[10px] font-bold tracking-widest text-[#7a5c3e] uppercase pl-2">Confirmar contraseña</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                    class="w-full border border-[#f0dfc8] bg-[#faf0e6] rounded-full px-5 py-3 text-sm text-[#4c3300] focus:outline-none focus:border-[#d98c8c] focus:ring-2 focus:ring-[#d98c8c]/20 transition-all">
            </div>

            <button type="submit" class="w-full bg-[#4c3300] hover:bg-[#3a2600] text-[#faf0e6] text-xs font-bold tracking-widest uppercase px-8 py-4 rounded-full transition-all duration-300 mt-4 active:scale-95 shadow-lg hover:shadow-xl">
                Crear mi cuenta
            </button>

            <div class="text-center mt-2">
                <a href="<?php echo e(route('login')); ?>" class="text-xs text-[#7a5c3e] hover:text-[#d98c8c] transition-colors">
                    ¿Ya tenés cuenta? <span class="font-bold underline underline-offset-4">Iniciá sesión</span>
                </a>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Enlace Social\Desktop\tienda_virtual\resources\views/auth/register.blade.php ENDPATH**/ ?>