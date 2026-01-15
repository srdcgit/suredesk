<?php $__env->startSection('content'); ?>
    <div class="row px-3">
        <div class="col-12 col-sm-8 offset-sm-2 col-md-6 offset-md-3 col-lg-6 offset-lg-3 col-xl-6 offset-xl-3">
            

            <div class="card card-custom">
                <div class="card-header">
                    <h2 class="text-center">Sign in</h2>
                    <!-- <h4 class="inline-block"><?php echo e(isset($url) ? ucwords($url) : ''); ?> <?php echo e(__('Login')); ?></h4>
                    <a href="<?php echo e(route('register')); ?>"
                        class="btn btn-icon btn-outline-custom bg-transparent float-right inline-block"><?php echo e(__('Register')); ?>

                        <i class="fas fa-arrow-circle-right"></i></a> -->
                </div>

                <div class="card-body">
                    <form method="POST" action="<?php echo e(route('login')); ?>">
                        <?php echo csrf_field(); ?>
                        <div class="form-group">
                            <label for="email"><?php echo e(__('E-Mail Address')); ?></label>
                            <input id="email" type="email" class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                name="email" value="<?php echo e(old('email')); ?>" required autocomplete="email" autofocus>
                            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <span class="invalid-feedback" role="alert">
                                <strong><?php echo e($message); ?></strong>
                            </span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="form-group">
                            <div class="d-block">
                                <label for="password" class="control-label"><?php echo e(__('Password')); ?></label>
                                <?php if(Route::has('password.request')): ?>
                                <div class="float-right">
                                    <a href="<?php echo e(route('password.request')); ?>" class="fs-5">
                                        <?php echo e(__('Forgot Your Password?')); ?>

                                    </a>
                                </div>
                                <?php endif; ?>
                            </div>
                            <input id="password" type="password"
                                class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="password" required
                                autocomplete="current-password">

                            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <span class="invalid-feedback" role="alert">
                                <strong><?php echo e($message); ?></strong>
                            </span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input class="custom-control-input" type="checkbox" name="remember" id="remember"
                                    <?php echo e(old('remember') ? 'checked' : ''); ?>>
                                <label class="custom-control-label" for="remember"><?php echo e(__('Remember Me')); ?></label>

                                <?php if(Route::has('password.request')): ?>
                                <div class="float-right">
                                    <a href="<?php echo e(route('password.request')); ?>" class="text-small">
                                        <?php echo e(__('Forgot Your Password?')); ?>

                                    </a>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div> -->

                        <div class="form-group">
                            <button type="submit" class="btn btn-custom btn-lg btn-block font-weight-bold" tabindex="4">
                                <?php echo e(__('Sign in')); ?>

                            </button>
                        </div>
                        <div class="text-dark text-right font-weight-bold mt-n2">
                <?php echo e(__('Dont have an account')); ?>? <a href="<?php echo e(route('register')); ?>"><?php echo e(__('Create One')); ?></a>
            </div>
                        
                    </form>

                </div>
                
            </div>
            <!-- <div class="mt-5 text-dark text-center">
                <?php echo e(__('Dont have an account')); ?>? <a href="<?php echo e(route('register')); ?>"><?php echo e(__('Create One')); ?></a>
            </div> -->
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make( 
        ($theme =="white") ? 'layouts.public_white':
     ( ($theme =="red") ? 'layouts.public_red':
    (($theme =="green") ? 'layouts.public_green':
    (($theme =="black") ? 'layouts.public_black':
    (($theme =="blue") ?'layouts.public_blue':'layouts.public_yellow' ))))
    , \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u850774115/domains/suredesk.in/public_html/resources/views/auth/login.blade.php ENDPATH**/ ?>