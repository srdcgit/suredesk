<?php $__env->startSection('content'); ?>

<div class="section-header">
  <h1><?php echo e(__('Tickets')); ?></h1>
  <div class="section-header-breadcrumb">
    <div class="breadcrumb-item active"><a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></div>
    <div class="breadcrumb-item"><a href="<?php echo e(route('get_tickets')); ?>"><?php echo e(__('Tickets')); ?></a>
    </div>
    <div class="breadcrumb-item"><?php echo e(__('Internal Notes')); ?></div>
  </div>
</div>

<div class="section-body">

  <div>
    <div class="row">
      <div class="col-12">
        <?php echo $__env->make('common.demo', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('common.errors', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <div class="card">
          <div class="card-header">
            <h4><?php echo e(__('Internal Notes')); ?></h4>
          </div>
          <div class="card-body">
            <ul class="nav nav-tabs" id="myTab" role="tablist">
              <li class="nav-item">
                <a class="nav-link" href="<?php echo e(route('ticket.reply', [$ticket->uuid])); ?>"><?php echo e(__('Reply')); ?></a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="<?php echo e(route('ticket.modify', [$ticket->uuid])); ?>"><?php echo e(__('Modify')); ?></a>
              </li>
              <li class="nav-item">
                <a class="nav-link"
                  href="<?php echo e(route('ticket.note', [$ticket->uuid])); ?>"><?php echo e(__('Private Notes')); ?></a>
              </li>
            
              <?php if(Auth::check() && Auth::user()->role != 'user'): ?>
              <li class="nav-item">
                <a class="nav-link active"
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
            <h2>#<?php echo e($ticket->tid); ?> - <?php echo e($ticket->title); ?></h2>
            <div class="tab-content">
              <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                <form action="/<?php echo e($ticket->uuid); ?>/internal_ticket_note" method="post">
                  <?php echo csrf_field(); ?>

                  <div class="form-group row">
                    <div class="col-sm-12">
                      <textarea placeholder="<?php echo e(__('Enter your note here')); ?>" id="internal_note"
                        class="summernote" name="internal_note"></textarea>
                      <?php $__errorArgs = ['internal_note'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                      <div class="text-danger pt-1"><?php echo e($message); ?></div>
                      <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                  </div>

                  <div class="form-group">
                    <button type="submit" class="btn btn-custom"><?php echo e(__('Add note')); ?></button>
                  </div>
                </form>

              </div>
            </div>
            <?php $__currentLoopData = $ticket_notes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $note): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <br>
            <div class="row col-12">
              <div class="col-2 col-md-1">
                <div class="row">
                  <div class="ticket-sender-picture img-shadow">
                    <img src="/images/avatar-1.png" alt="image" height="55px" class="rounded-circle center">
                  </div>
                </div>
              </div>
              <div class="col-10 col-md-11">
                <div class="ticket-content">
                  <div class="ticket-header">
                    <div class="ticket-title">
                      <h5><?php echo e($note->noteUser->name); ?></h5>
                    </div>
                    <div class="ticket-info">
                      <div class="font-weight-600 inline-block text-capitalize">
                        <?php echo e($note->noteUser->role); ?></div>
                      <div class="bullet inline-block"></div>
                      <div class="text-primary font-weight-600 inline-block">
                        <?php echo e($note->created_at->diffForHumans()); ?></div>

                      <div class="float-right inline-block">
                        <form action="<?php echo e(route('delete_note', [$note->uuid])); ?>" method="POST">

                          <?php echo csrf_field(); ?>
                          <?php echo method_field('DELETE'); ?>
                          <button class="btn bg-transparent" onclick="return confirm('Are you sure?')">
                            <i class="fa fa-trash text-danger" aria-hidden="true" title="<?php echo e(__('Delete')); ?>"></i>
                          </button>
                        </form>
                      </div>
                    </div>
                  </div>
                  <div class="ticket-divider"></div>
                  <div class="ticket-description">
                    <p><?php echo $note->message; ?>.</p>

                    <div class="ticket-divider"></div>
                  </div>
                </div>
              </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php echo e($ticket_notes->links("pagination::bootstrap-4")); ?>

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
    , \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u850774115/domains/suredesk.in/public_html/resources/views/ticket/internal_note.blade.php ENDPATH**/ ?>