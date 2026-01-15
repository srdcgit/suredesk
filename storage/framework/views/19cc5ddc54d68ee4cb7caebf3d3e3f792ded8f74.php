<?php $__env->startSection('content'); ?>

<div class="section-header shadow-none">
    <h1><?php echo e(__('Imap Setting')); ?></h1>
    <div class="section-header-breadcrumb">
        <div class="breadcrumb-item active"><a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></div>
        <div class="breadcrumb-item"><a href="<?php echo e(route('get_settings')); ?>"><?php echo e(__('Settings')); ?></a>
        </div>
        <div class="breadcrumb-item text-capitalize"><?php echo e(str_replace("_", " ", __("$name"))); ?> <?php echo e(__('Settings')); ?></div>
    </div>
</div>

<div class="section-body">

    <div class="row">
        <div class="col-12">
            <?php echo $__env->make('common.demo', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php echo $__env->make('common.errors', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <div class="card">
                
                <div class="card-body">
                    <form method="POST" action="<?php echo e(route('settings.update', $id)); ?>">
                        <?php echo csrf_field(); ?>
                        <input name="_method" type="hidden" value="PUT">

                        <div class="form-group row mb-4">
                            <label
                                class="col-form-label text-md-right col-12 col-md-3 col-lg-3"><?php echo e(str_replace("_", " ", __("$name"))); ?>:</label>
                            <div class="col-sm-12 col-md-7">
                                <div class="custom-radio custom-control">
                                    <input class="custom-control-input" type="radio" name="Enable" id="Enable"
                                        value="enable" <?php echo e(($value == 1)? "checked" : ""); ?>>
                                    <label class="custom-control-label" for="Enable">
                                        <?php echo e(__('Enable')); ?>

                                    </label>
                                </div>
                                <div class="custom-radio custom-control">
                                    <input class="custom-control-input" type="radio" name="Enable" id="Disable"
                                        value="disble" <?php echo e(($value == 0)? "checked" : ""); ?>>
                                    <label class="custom-control-label" for="Disable">
                                        <?php echo e(__('Disable')); ?>

                                    </label>
                                </div>
                                <small class="form-text text-muted"><i class="fa fa-exclamation-circle"
                                        aria-hidden="true"></i>
                                    <?php echo e(__($description)); ?>.
                                    <br>
                                </small>
                            </div>
                        </div>

                        <?php if(env('APP_ENV') != 'demo'): ?>
                        <div class="form-group row mb-4">
                            <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3"></label>
                            <div class="col-sm-12 col-md-7">
                                <button type="submit" class="btn btn-custom"><?php echo e(__('Save')); ?></button>
                            </div>
                        </div>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make( 
        ($theme =="white") ? 'layouts.white_theme':
     ( ($theme =="red") ? 'layouts.red_theme':
    (($theme =="green") ? 'layouts.green_theme':
    (($theme =="black") ? 'layouts.black_theme':
   ( ($theme =="blue") ?'layouts.blue_theme': 'layouts.yellow_theme' ))))
    , \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u850774115/domains/suredesk.in/public_html/resources/views/settings/radio.blade.php ENDPATH**/ ?>