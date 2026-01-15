<?php $__env->startSection('content'); ?>

<div class="section-header shadow-none">
    <h1><?php echo e(__('View Staff')); ?></h1>
    <div class="section-header-breadcrumb">
        <div class="breadcrumb-item active"><a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></div>
        <div class="breadcrumb-item"><a href="<?php echo e(route('get_staffs')); ?>"><?php echo e(__('Staffs')); ?></a>
        </div>
        <div class="breadcrumb-item"><?php echo e(__('Life Time Statistics')); ?></div>
    </div>
</div>

<div class="section-body">

    <div class="row">
        <div class="col-12">
            <?php echo $__env->make('common.demo', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php echo $__env->make('common.errors', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <div class="card col-12">
                <div class="row">
                    <div class="card col-md-6">
                        <div class="col-11 mt-5">
                            <div class="card card-statistic-1">
                                <a href="<?php echo e(route('get_tickets')); ?>">
                                    <div>
                                        <div class="card-wrap">
                                            <div class="card-body">
                                                <h4><?php echo e(__($staff->name)); ?></h4>
                                                <h5 class="text-secondary"><?php echo e(__($staff->email)); ?></h5> <br>
                                                <?php echo e(__("Departments")); ?>: <br>
                                                <?php $__currentLoopData = $staff->departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                &emsp;&emsp;<small><?php echo e($department->name); ?></small><br>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card col-md-6">
                        <div class="mt-5">
                            <div class="col-11">
                                <div class="card card-statistic-1 box-shadow-all">
                                    <div>
                                        <div class="custom-card-icon bg-custom">
                                            <i class="fas fa-bolt"></i>
                                        </div>
                                        <div class="card-wrap">
                                            <div class="card-header">
                                                <h4><?php echo e(__('Avg. Response Time')); ?></h4>
                                            </div>
                                            <div class="card-body">
                                                <?php echo e(($avg_response_time != 0) ? "$avg_response_time Min" : "NA"); ?>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-11">
                                <div class="card card-statistic-1 box-shadow-all">
                                    <div>
                                        <div class="custom-card-icon bg-custom">
                                            <i class="far fa-building"></i>
                                        </div>
                                        <div class="card-wrap">
                                            <div class="card-header">
                                                <h4><?php echo e(__('Departments')); ?></h4>
                                            </div>
                                            <div class="card-body">
                                                <?php echo e(count($staff->departments)); ?>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">

                <div class="card-header">
                    <h4 class="inline-block"><?php echo e(__('Life Time Statistics')); ?></h4>
                </div>
                <div class="card-body">
                    
                    
                    </a>
                    <div class="table-responsive pt-1">
                        <table class="table table-striped pt-3" id="table-1">
                            <thead>
                                <tr class="text-center text-capitalize">
                                    <th><?php echo e(__('#')); ?></th>
                                    <th><?php echo e(__('Ticket Status')); ?></th>
                                    <th><?php echo e(__('Avg. Life Time')); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($key + 1); ?></td>
                                    <td><?php echo e($status->title); ?></td>
                                    <td><?php echo e(isset($lifeTime[$status->id]) ? round($lifeTime[$status->id] / 60, 2) : "NA"); ?>

                                        <?php echo e(isset($statusLife[$status->id]) ? "Min" : ""); ?></td>
                                </tr>

                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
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
    , \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u850774115/domains/suredesk.in/public_html/resources/views/staff/show.blade.php ENDPATH**/ ?>