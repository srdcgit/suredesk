<?php $__env->startSection('content'); ?>

<div class="section-header">
    <h1><?php echo e(__('Tickets')); ?></h1>
    <div class="section-header-breadcrumb">
        <div class="breadcrumb-item active"><a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></div>
        <div class="breadcrumb-item"><?php echo e(__('Tickets Opened By Me')); ?></div>
    </div>
</div>

<div class="section-body" id="app1">

    <div class="row">
        <div class="col-12">
            <?php echo $__env->make('common.demo', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php echo $__env->make('common.errors', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <div class="card">

                <div class="card-header">
                    <h4 class="inline-block"><?php echo e(__('Tickets Opened By Me')); ?></h4>
                </div>
                <div class="card-body">
                    <a  href="<?php echo e(route('my_ticket',['filter_search' => 'filter_search' ])); ?>" class="form-group m-2 row float-left">
                            <div>
                                <button type="submit" class="btn btn-custom"><i class="fas fa-search"></i>
                                    <?php echo e(__(' Apply Filter')); ?></button>
                            </div>
                        </a>

                    <div class="table-responsive pt-1">
                        <div class="user-ticket-divider"></div>
                        <?php if(!count($tickets)): ?>
                        <div class="empty-state pt-3" data-height="400">
                            <div class="empty-state-icon bg-danger">
                                <i class="fas fa-question"></i>
                            </div>
                            <h2><?php echo e(__('No tickets found')); ?> !!</h2>
                            <p class="lead">
                                <?php echo e(__('Sorry we cant find any data, to get rid of this message, make at least 1 entry')); ?>.
                            </p>
                            <a href="<?php echo e(route('ticket.create')); ?>"
                                class="btn btn-custom mt-4"><?php echo e(__('Create new One')); ?></a>
                        </div>
                        <?php else: ?>
                        <table class="table table-striped pt-3" id="table-1">
                            <thead>
                                <tr class="text-center text-capitalize">
                                <th><a  class ="text-secondary text-decoration-none font-weight-bold" href="<?php echo e(route('my_ticket',['name' => 'tid' ,'order'=>$sort_order])); ?>"><?php echo e(__('Ticket ID')); ?> 
                                        <span> <?php if($sort_order =='asc'): ?> 
                                                <i  class=" fa fa-sort-alpha-up mt-1 float-right  "></i>
                                                    <?php else: ?>
                                                    <i  class=" mt-1 float-right   fa fa-sort-alpha-down  "></i>
                                                    <?php endif; ?>
                                        </span></a></th>
                                    
                                    <th><a  class ="text-secondary text-decoration-none font-weight-bold" href="<?php echo e(route('my_ticket',['name' => 'opened_user_id' ,'order'=>$sort_order])); ?>"><?php echo e(__('customer')); ?> 
                                        <span> <?php if($sort_order =='asc'): ?> 
                                                <i  class=" fa fa-sort-alpha-up mt-1 float-right  "></i>
                                                    <?php else: ?>
                                                    <i  class=" mt-1 float-right   fa fa-sort-alpha-down  "></i>
                                                    <?php endif; ?>
                                        </span></a></th>
                                   
                                
                                    
                                    <th><a  class ="text-secondary text-decoration-none font-weight-bold" href="<?php echo e(route('my_ticket',['name' => 'title' ,'order'=>$sort_order])); ?>"><?php echo e(__('Subject')); ?> 
                                        <span> <?php if($sort_order =='asc'): ?> 
                                                <i  class=" fa fa-sort-alpha-up mt-1 float-right  "></i>
                                                    <?php else: ?>
                                                    <i  class=" mt-1 float-right   fa fa-sort-alpha-down  "></i>
                                                    <?php endif; ?>
                                        </span></a></th>
                                    
                                    <th><a  class ="text-secondary text-decoration-none font-weight-bold" href="<?php echo e(route('my_ticket',['name' => 'ticket_status_id' ,'order'=>$sort_order])); ?>"><?php echo e(__('Status')); ?> 
                                        <span> <?php if($sort_order =='asc'): ?> 
                                                <i  class=" fa fa-sort-alpha-up mt-1 float-right  "></i>
                                                    <?php else: ?>
                                                    <i  class=" mt-1 float-right   fa fa-sort-alpha-down  "></i>
                                                    <?php endif; ?>
                                        </span></a></th>
                                 
                                    <th><a  class ="text-secondary text-decoration-none font-weight-bold" href="<?php echo e(route('my_ticket',['name' => 'ticket_urgency_id' ,'order'=>$sort_order])); ?>"><?php echo e(__('Priority')); ?> 
                                        <span> <?php if($sort_order =='asc'): ?> 
                                                <i  class=" fa fa-sort-alpha-up mt-1 float-right  "></i>
                                                    <?php else: ?>
                                                    <i  class=" mt-1 float-right   fa fa-sort-alpha-down  "></i>
                                                    <?php endif; ?>
                                        </span></a></th>
                             
                                    <th><a  class ="text-secondary text-decoration-none font-weight-bold" href="<?php echo e(route('my_ticket',['name' => 'department_id' ,'order'=>$sort_order])); ?>"><?php echo e(__('Department')); ?> 
                                        <span> <?php if($sort_order =='asc'): ?> 
                                                <i  class=" fa fa-sort-alpha-up mt-1 float-right  "></i>
                                                    <?php else: ?>
                                                    <i  class=" mt-1 float-right   fa fa-sort-alpha-down  "></i>
                                                    <?php endif; ?>
                                        </span></a></th>
                                 
                                    <th><a  class ="text-secondary text-decoration-none font-weight-bold" href="<?php echo e(route('my_ticket',['name' => 'last_touched_at' ,'order'=>$sort_order])); ?>"><?php echo e(__('Last action')); ?> 
                                        <span> <?php if($sort_order =='asc'): ?> 
                                                <i  class=" fa fa-sort-alpha-up mt-1 float-right  "></i>
                                                    <?php else: ?>
                                                    <i  class=" mt-1 float-right   fa fa-sort-alpha-down  "></i>
                                                    <?php endif; ?>
                                        </span></a></th>
                                    
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $tickets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ticket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                <?php if($ticket->ticketUnread ): ?>
                                <tr class="bg-table-custom font-weight-bold-custom">
                                    <td>#<?php echo e(($ticket->tid)); ?></td>
                                    <td><?php echo e(($ticket->openedUser->name)); ?></td>
                                    <td><a class="font-weight-bold-custom"
                                            href="<?php echo e(route('ticket.reply', [$ticket->uuid])); ?>"><?php echo e(Str::limit($ticket->title, 30)); ?></a>
                                        <?php if(count($ticket->tags)): ?>
                                        <br>
                                        <?php $__currentLoopData = $ticket->tags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <span class="tag-badge badgesize text-white"
                                            style="color: <?php echo e($tag->text_color); ?> !important;background-color: <?php echo e($tag->tag_color); ?> !important;">
                                            <?php echo e($tag->name); ?></span>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php endif; ?>
                                    </td>
                                    <td><span class="badge text-white"
                                            style="color: <?php echo e($ticket->ticketStatus->text_color); ?> !important;background-color: <?php echo e($ticket->ticketStatus->color); ?> !important;"><?php echo e(__($ticket->ticketStatus->title)); ?></span>
                                    </td>
                                    <td><?php echo e(__($ticket->ticketUrgency->name)); ?>

                                    </td>
                                    <td><?php echo e(__($ticket->department->name)); ?>

                                    </td>
                                    <td><?php echo e($ticket->last_touched_at->diffForHumans()); ?>

                                    </td>
                                    <?php if(env('APP_ENV') != 'demo'): ?>
                                    <td>
                                        <form action="<?php echo e(route('ticket.destroy', [$ticket->uuid])); ?>" method="POST">
                                            <?php echo method_field('DELETE'); ?>
                                            <?php echo csrf_field(); ?>
                                            <button class="btn bg-transparent"
                                                onclick="return confirm('Are you sure?')">
                                                <i class="fa fa-trash text-danger" aria-hidden="true"
                                                    title="<?php echo e(__('Delete')); ?>"></i>
                                            </button>
                                        </form>
                                    </td>
                                    <?php endif; ?>
                                </tr>
                                <?php else: ?>
                                <tr>
                                    <td>#<?php echo e(($ticket->tid)); ?></td>
                                    <td><?php echo e(($ticket->openedUser->name)); ?></td>
                                    <td><a
                                            href="<?php echo e(route('ticket.reply', [$ticket->uuid])); ?>"><?php echo e(Str::limit($ticket->title, 30)); ?></a>
                                        <?php if(count($ticket->tags)): ?>
                                        <br>
                                        <?php $__currentLoopData = $ticket->tags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <span class="tag-badge badgesize text-white"
                                            style="color: <?php echo e($tag->text_color); ?> !important;background-color: <?php echo e($tag->tag_color); ?> !important;">
                                            <?php echo e($tag->name); ?></span>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php endif; ?>
                                    </td>
                                    <td><span class="badge text-white"
                                            style="color: <?php echo e($ticket->ticketStatus->text_color); ?> !important;background-color: <?php echo e($ticket->ticketStatus->color); ?> !important;"><?php echo e(__($ticket->ticketStatus->title)); ?></span>
                                    </td>
                                    <td><?php echo e(__($ticket->ticketUrgency->name)); ?>

                                    </td>
                                    <td><?php echo e(__($ticket->department->name)); ?>

                                    </td>
                                    <td><?php echo e($ticket->last_touched_at->diffForHumans()); ?>

                                    </td>
                                    <?php if(env('APP_ENV') != 'demo'): ?>
                                    <td>
                                        <form action="<?php echo e(route('ticket.destroy', [$ticket->uuid])); ?>" method="POST">
                                            <?php echo method_field('DELETE'); ?>
                                            <?php echo csrf_field(); ?>
                                            <button class="btn bg-transparent"
                                                onclick="return confirm('Are you sure?')">
                                                <i class="fa fa-trash text-danger" aria-hidden="true"
                                                    title="<?php echo e(__('Delete')); ?>"></i>
                                            </button>
                                        </form>
                                    </td>
                                    <?php endif; ?>
                                </tr>
                                <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                        <br>
                        <?php echo e($tickets->appends($request->all())->links("pagination::bootstrap-4")); ?>


                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
  var uuid = '';
  var current_tags = '';
</script>
<script src="<?php echo e(asset('js/ticket.js')); ?>"></script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make( 
        ($theme =="white") ? 'layouts.white_theme':
     ( ($theme =="red") ? 'layouts.red_theme':
    (($theme =="green") ? 'layouts.green_theme':
    (($theme =="black") ? 'layouts.black_theme':
   ( ($theme =="blue") ?'layouts.blue_theme': 'layouts.yellow_theme' ))))
    , \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u850774115/domains/suredesk.in/public_html/resources/views/ticket/my_ticket.blade.php ENDPATH**/ ?>