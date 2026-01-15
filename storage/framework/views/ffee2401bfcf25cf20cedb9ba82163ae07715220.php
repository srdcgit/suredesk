<?php $__env->startSection('content'); ?>

<div class="section-header  shadow-none">
    <h1><?php echo e(__('Feedback')); ?></h1>
    <div class="section-header-breadcrumb">
        <div class="breadcrumb-item active"><a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></div>
        <div class="breadcrumb-item"><?php echo e(__('Feedback')); ?></div>
    </div>
</div>

<div class="section-body">

    <?php echo $__env->make('common.demo', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('common.errors', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <div class="row">
        

        <div class="col-12">
            <div class="card">
              
                <div class="card-body">
                    <div class="table-responsive">
                        <?php if(!count($tickets)): ?>
                        <div class="empty-state pt-3" data-height="400">
                            <div class="empty-state-icon bg-danger">
                                <i class="fas fa-question"></i>
                            </div>
                            <h2><?php echo e(__("No Feedback's found")); ?> !!</h2>
                            
                        </div>
                        <?php else: ?>
                        <table class="table table-striped" id="table-1">
                            <thead>
                                <tr class="text-center text-capitalize">
                                <th class="col-lg-8"><?php echo e(__('Feedback')); ?> </th>
                                <th><?php echo e(__('Rating')); ?> </th>
                               
                                        
                                    <?php if(env('APP_ENV') != 'demo'): ?>
                                   
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $tickets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ticket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo $ticket->feedback_text; ?></td>
                                    <td> <?php if($ticket->rating): ?>
                        <?php echo e($ticket->rating); ?> Star 
                        <?php for($i =1 ; $i <= $ticket->rating; $i++): ?>
                    
                        ⭐
      <?php endfor; ?>  
      <?php endif; ?>
                                       <p> <a href="<?php echo e(route('ticket.reply', [$ticket->uuid])); ?>">
                                            
                                           
                                                <span class="text-primary"
                                                    ><?php echo e(Str::limit($ticket->title, 30)); ?></span>
                                          
                                        </a>
                                        </p>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                        <?php echo e($tickets->appends($request->all())->links("pagination::bootstrap-4")); ?>

                        <?php endif; ?>
                        <br>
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
    , \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u850774115/domains/suredesk.in/public_html/resources/views/feedback/index.blade.php ENDPATH**/ ?>