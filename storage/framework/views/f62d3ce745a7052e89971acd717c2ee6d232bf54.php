<?php $__env->startSection('content'); ?>

<div class="section-header">
  <h1><?php echo e(__('Tickets')); ?></h1>
  <div class="section-header-breadcrumb">
    <div class="breadcrumb-item active"><a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></div>
    <div class="breadcrumb-item"><a href="<?php echo e(route('get_tickets')); ?>"><?php echo e(__('Tickets')); ?></a>
    </div>
    <div class="breadcrumb-item"><?php echo e(__('Modify')); ?></div>
  </div>
</div>

<div class="section-body">

  <div id="app1">
    <div class="row">
      <div class="col-12">
        <?php echo $__env->make('common.demo', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('common.errors', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <div class="card">
          <div class="card-header">
            <h4><?php echo e(__('Modify Ticket')); ?></h4>
          </div>
          <div class="card-body">
            <ul class="nav nav-tabs" id="myTab" role="tablist">
              <li class="nav-item">
                <a class="nav-link" href="<?php echo e(route('ticket.reply', [$ticket->uuid])); ?>"><?php echo e(__('Reply')); ?></a>
              </li>
              <li class="nav-item">
                <a class="nav-link active" href="<?php echo e(route('ticket.modify', [$ticket->uuid])); ?>"><?php echo e(__('Modify')); ?></a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="<?php echo e(route('ticket.note', [$ticket->uuid])); ?>"><?php echo e(__('Private Notes')); ?></a>
              </li>
              <?php if(Auth::check() && Auth::user()->role != 'user'): ?>
              <li class="nav-item">
                <a class="nav-link"
                  href="<?php echo e(route('ticket.internal_note', [$ticket->uuid])); ?>"><?php echo e(__('Internal Notes')); ?></a>
              </li>
              <?php endif; ?>
              <?php if($show_make_article_link): ?>
              <?php if($article): ?>
                                <li class="nav-item">
                                    <a class="nav-link "
                                        href="<?php echo e(route('ticket.make_article', [$ticket->uuid])); ?>"><?php echo e(__('View Article')); ?></a>
                                </li>
                                <?php else: ?>
                                <li class="nav-item">
                                    <a class="nav-link "
                                        href="<?php echo e(route('ticket.make_article', [$ticket->uuid])); ?>"><?php echo e(__('Make an Article')); ?></a>
                                </li>
                                <?php endif; ?>
                                <?php endif; ?>
            </ul>
            <br>
            <div class="tab-content">
              <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                <form action="<?php echo e(route('ticket.modify', [$ticket->uuid])); ?>" method="post">
                  <?php echo csrf_field(); ?>
                  <input type="hidden" name="action" value="modify_ticket" />

                  <div>
                    <div class="row">
                      <div class="form-group col-md-6">
                        <label for="urgency"><?php echo e(__('Subject')); ?></label>
                        <input type="text" class="form-control" id="ticket_title" value="<?php echo e(__($ticket->title)); ?>"
                          name="title">
                      </div>

                      <div class="form-group col-md-6">
                        <label for="urgency"><?php echo e(__('Priority')); ?></label>
                        <select class="form-control selectric" id="urgency" name="ticket_urgency_id">
                          <?php $__currentLoopData = $ticket_urgency; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $urgency): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <?php if($urgency->id == $ticket->ticket_urgency_id): ?>
                          <option selected value="<?php echo e($urgency->id); ?>"><?php echo e(__($urgency->name)); ?></option>
                          <?php else: ?>
                          <option value="<?php echo e($urgency->id); ?>"><?php echo e(__($urgency->name)); ?></option>
                          <?php endif; ?>
                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                      </div>

                      <?php if(Auth::check() && Auth::user()->role != 'user'): ?>
                      <div class="form-group col-md-6">
                        <label for="ticket_status"><?php echo e(__('Status')); ?></label>
                        <select class="form-control selectric" id="ticket_status" name="ticket_status_id">
                          <?php $__currentLoopData = $ticket_statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ticket_status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <?php if($ticket_status->id == $ticket->ticket_status_id): ?>
                          <option selected value="<?php echo e($ticket_status->id); ?>"><?php echo e(__($ticket_status->title)); ?></option>
                          <?php else: ?>
                          <option value="<?php echo e($ticket_status->id); ?>"><?php echo e(__($ticket_status->title)); ?></option>
                          <?php endif; ?>
                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                      </div>

                      <div class="form-group col-md-6">
                        <label for="assigned_to"><?php echo e(__('Assigned to')); ?></label>
                        <select class="form-control selectric" id="assigned_to" name="assigned_to">
                          <option value=""><?php echo e(__('None')); ?></option>
                          <?php $__currentLoopData = $staffs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $staff): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <?php if($staff->id == $ticket->assigned_to): ?>
                          <option selected value="<?php echo e($staff->id); ?>"><?php echo e(__($staff->name)); ?></option>
                          <?php else: ?>
                          <option value="<?php echo e($staff->id); ?>"><?php echo e(__($staff->name)); ?></option>
                          <?php endif; ?>
                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                      </div>
                      <?php endif; ?>

                      <div class="form-group col-md-6">
                        <label for="department"><?php echo e(__('Department')); ?></label>
                        <select class="form-control selectric" id="department" name="department_id">
                          <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <?php if($department->id == $ticket->department_id): ?>
                          <option selected value="<?php echo e($department->id); ?>"><?php echo e(__($department->name)); ?></option>
                          <?php else: ?>
                          <option value="<?php echo e($department->id); ?>"><?php echo e(__($department->name)); ?></option>
                          <?php endif; ?>
                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                      </div>

                      <div class="form-group col-md-6" v-if="tags">
                        <label for="department"><?php echo e(__('Tags')); ?></label>
                        <input type="hidden" ref="tag_ref" id="tag_ref_id" value="" name="tag_ids" />
                        <ticket-tags multiple :options="tags" taggable push-tags v-model="selected_tags"
                          :reduce="tags => tags.uuid" label="name" @input="chooseMe">
                        </ticket-tags>
                      </div>
                    </div>
                  </div>

                  <?php if(env('APP_ENV') != 'demo'): ?>
                  <div class="form-group m-2 row float-left">
                    <div>
                      <button type="submit" class="btn btn-custom"><?php echo e(__('Save changes')); ?></button>
                    </div>
                  </div>
                  <?php endif; ?>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
  var uuid = '<?php echo $ticket->uuid; ?>';
  var current_tags = '<?php echo json_encode($selected_tags); ?>';
</script>
<script src="<?php echo e(asset('js/ticket.js')); ?>"></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make( 
        ($theme =="white") ? 'layouts.white_theme':
     ( ($theme =="red") ? 'layouts.red_theme':
    (($theme =="green") ? 'layouts.green_theme':
    (($theme =="black") ? 'layouts.black_theme':
   ( ($theme =="blue") ?'layouts.blue_theme': 'layouts.yellow_theme' ))))
    , \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u850774115/domains/suredesk.in/public_html/resources/views/ticket/modify.blade.php ENDPATH**/ ?>