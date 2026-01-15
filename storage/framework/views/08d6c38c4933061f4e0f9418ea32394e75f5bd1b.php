<?php $__env->startSection('content'); ?>

<div class="section-header Feedback">
    <h1><?php echo e(__(' Update Permissions')); ?></h1>
    <div class="section-header-breadcrumb">
        <div class="breadcrumb-item active"><a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></div>
        <div class="breadcrumb-item"><?php echo e(__('Update Permissions')); ?></div>
    </div>
</div>

<div class="section-body">

    <div class="row">
        <div class=" col-12">
            <?php echo $__env->make('common.demo', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php echo $__env->make('common.errors', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          
      

                <div class=" form-check form-switch  float-left">
    <input class="form-check-input"  role="switch" data-ix="toggle-switch" data-name="Toggle Switch" id="Toggle-Switch" name="Toggle-Switch" type="checkbox" onclick="toggle(this)">
    <label class="toggle-label w-form-label" for="Toggle-Switch"> <?php echo e(__(' Select All')); ?></label>
  
  </div>

 
            <form method="get" action="<?php echo e(route('role_permission.detail',['role_id' => $role_id])); ?>">
                        <?php echo csrf_field(); ?>
            <div class="card">
                <div class="card-header">
                
                    <small id='main'>
                   
                    <button type="submit" 
                            class="btn btn-custom  float-right add_button"><?php echo e(__('Update')); ?></button>
                    </small>
                </div>
                <div class="card-body">
                <form method="get" action="<?php echo e(route('role_permission.detail',['role_id' => $role_id])); ?>">
                        <?php echo csrf_field(); ?>
                        <div class=" row ">
                        <?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                     
                          <div class=" form-group col-lg-6 col-12">
                            <label
                                class="  col-form-label text-md-left col-4 col-md-3 col-lg-3 text-capitalize"><?php echo e(str_replace("_", " ", __("$permission->model"))); ?>:</label>
                                <label  class=" col-form-label text-md-left col-3 col-md-3 col-lg-3 text-capitalize"> <?php echo e(str_replace("_", " ", __("$permission->action"))); ?></label>
                            <label class="col-sm-12  flex flex-row  col-lg-4 col-5 col-md-6">
                            <div class="row flex flex-row">
                                    <div class="custom-radio custom-control ml-3">
                                        <input class="custom-control-input enable " type="radio"
                                            name="is_allow[<?php echo e($permission->id); ?>]" id="enable[<?php echo e($permission->id); ?>]"
                                            value=1 <?php echo e(($roles_permissions[$permission->id] == 1)? "checked" : ""); ?>>
                                        <label class="custom-control-label" for="enable[<?php echo e($permission->id); ?>]">
                                            <?php echo e(__('Enable')); ?> 
                                        </label>
                                    </div>
                                    <div class="custom-radio custom-control ml-3">
                                        <input class="custom-control-input disable" type="radio"
                                            name="is_allow[<?php echo e($permission->id); ?>]" id="disable[<?php echo e($permission->id); ?>]"
                                            value=0 <?php echo e(($roles_permissions[$permission->id]== 0)? "checked" : ""); ?>>
                                        <label class="custom-control-label" for="disable[<?php echo e($permission->id); ?>]">
                                            <?php echo e(__('Disable')); ?>

                                        </label>
                                    </div>
                                </div>
                            </label>
                            </div>
                   
                        <br>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <?php if(env('APP_ENV') != 'demo'): ?>

                        <div class="form-group row mb-4">
                            <!-- <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3"></label> -->
                            <div class="col-sm-12 col-lg-11 col-md-7 d-flex justify-content-center">
                                <button type="submit" class="btn btn-custom"> <?php echo e(__('Update')); ?></button>
                            </div>
                        </div>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
            </fo>
        </div>
    </div>
</div>

<script>

document.getElementById("Toggle-Switch").addEventListener("click", toggle);

function toggle(source) {
    console.log(document.getElementById("Toggle-Switch").checked);
    if ( document.getElementById("Toggle-Switch").checked==true){
   
        checkboxes = document.getElementsByClassName('enable');

  for (var i = 0, n = checkboxes.length; i < n; i++) {
    checkboxes[i].checked = document.getElementById("Toggle-Switch").checked;
  }
}else{
   
        checkboxes = document.getElementsByClassName('disable');

  for (var i = 0, n = checkboxes.length; i < n; i++) {
    checkboxes[i].checked = document.getElementById("Toggle-Switch");
  }

  }

 
 
}

</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make( 
        ($theme =="white") ? 'layouts.white_theme':
     ( ($theme =="red") ? 'layouts.red_theme':
    (($theme =="green") ? 'layouts.green_theme':
    (($theme =="black") ? 'layouts.black_theme':
   ( ($theme =="blue") ?'layouts.blue_theme': 'layouts.yellow_theme' ))))
    , \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u850774115/domains/suredesk.in/public_html/resources/views/roles/permissions.blade.php ENDPATH**/ ?>