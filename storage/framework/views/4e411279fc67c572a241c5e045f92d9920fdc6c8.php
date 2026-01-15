<?php $__env->startSection('content'); ?>

<div class="section-header">
    <h1><?php echo e(__('Tickets')); ?></h1>
    <div class="section-header-breadcrumb">
        <div class="breadcrumb-item active"><a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></div>
        <div class="breadcrumb-item"><a href="<?php echo e(route('get_tickets')); ?>"><?php echo e(__('Tickets')); ?></a>
        </div>
        <div class="breadcrumb-item"><?php echo e(__('Reply')); ?></div>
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
                        <h4><?php echo e(__('Reply')); ?></h4>
                    </div>
                    <div class="card-body col-sm-12">
                        <div class="col-sm-12">
                            <ul class="nav nav-tabs" id="myTab" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active"
                                        href="<?php echo e(route('ticket.reply', [$ticket->uuid])); ?>"><?php echo e(__('Reply')); ?></a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link"
                                        href="<?php echo e(route('ticket.modify', [$ticket->uuid])); ?>"><?php echo e(__('Modify')); ?></a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link"
                                        href="<?php echo e(route('ticket.note', [$ticket->uuid])); ?>"><?php echo e(__('Private Notes')); ?></a>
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
                           
                                    <form method="POST" action="<?php echo e(route('ticket.closed_status', [$ticket->uuid])); ?>">
                              <?php echo csrf_field(); ?>
                              <?php if($ticket->ticket_status_id==2): ?>
                                         
                                               
                                             <?php else: ?> 
                                    
                                             <button  type="submit" class=" float-right p-2 text-white border-0 rounded  hover col-1.5  mt-2  text-capitalize  d-flex  align-items-center bg-danger">
                                  
                                          
                                  <?php echo e(_('Close Ticket')); ?>

                                  </button>
                                             <?php endif; ?>
                                          
                                       
                                          
                                    
</form>

                        </div>
                        <br>
                        <h2 class="col-sm-10">#<?php echo e($ticket->tid); ?> - <?php echo e($ticket->title); ?></h2>
                        <?php if($product_name): ?>
                        <h5 class="col-sm-12  text-capitalize"><?php echo e(__('Product:')); ?> <span class="font-weight-bold text-success"><?php echo e($product_name[0]->product_name); ?> </span></h5>
                        <?php endif; ?>
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                                <form action="/<?php echo e($ticket->uuid); ?>/ticket_reply" method="post"
                                    enctype="multipart/form-data">
                                    <?php echo csrf_field(); ?>

                                    <div class="form-group">
                                        <div class="col-sm-12">
                                            <editor id="editor1" v-model="reply_message" theme="snow" rows="100"
                                                placeholder="<?php echo e(__('Enter ticket reply here')); ?>"></editor>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label class="col-12"><?php echo e(__('Add Attachments')); ?>:</label>
                                            <div class="col-12">
                                                <input id="files" ref="files" multiple v-on:change="handleFileUploads()"
                                                    name="attachments[]" type="file" class="form-control file" multiple
                                                    data-show-upload="true" data-show-caption="true">
                                                <?php $__errorArgs = ['attachments.*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <div class="text-danger pt-1"><?php echo e($message); ?></div>
                                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                                <small class="text-success"><i class="fa fa-exclamation-circle"
                                                        aria-hidden="true"></i>
                                                    <?php echo e(__('The attachments must be a file of type: ')); ?><?php echo e($extension); ?>.
                                                </small>
                                            </div>
                                        </div>

                                        <div class="form-group col-md-6" v-if="canned_responses">
                                            <label class="col-12"><?php echo e(__('Canned responses')); ?>:</label>
                                            <div class="col-12">
                                                <v-select :options="canned_responses" v-model="selected_canned_response"
                                                    :reduce="country => country.body" @input="chooseMe" label="name">
                                                </v-select>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Display invalid file extension error -->
                                    <div class="form-group col-6" v-if="display_error">
                                        <div class="alert alert-danger alert-dismissible text-center" >
                                            <button type="button" class="close" data-dismiss="alert">×</button>
                                            <strong>{{ error_message }}</strong>
                                        </div>
                                    </div>

                                

                                    <div class="form-group col-10">
                                        <button class="btn btn-custom" v-on:click="submitReply"
                                            :disabled='!reply_message'><?php echo e(__('Reply')); ?></button>
                                    </div>
                                </form>



                            </div>
                        </div>
                        <?php $__currentLoopData = $ticket_reply; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reply): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <br>
                        <div class="row col-12">
                            <div class="col-2 col-md-1">
                                <div class="row">
                                    <div class="ticket-sender-picture img-shadow">
                                        <?php if($reply->repliedUser->role == 'admin'): ?>
                                        <img src="/images/avatar-1.png" alt="image" height="55px"
                                            class="rounded-circle center">
                                        <?php elseif($reply->repliedUser->role == 'staff'): ?>
                                        <img src="/images/avatar-3.png" alt="image" height="55px"
                                            class="rounded-circle center">
                                        <?php else: ?>
                                        <img src="/images/avatar-5.png" alt="image" height="55px"
                                            class="rounded-circle center">
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-10 col-md-11">
                                <div class="ticket-content">
                                    <div class="ticket-header">
                                        <div class="ticket-title">
                                            <h5><?php echo e($reply->repliedUser->name); ?></h5>
                                        </div>
                                        <div class="ticket-info">
                                            <div class="font-weight-600 inline-block text-capitalize">
                                                <?php echo e($reply->repliedUser->display_role != null ? __($reply->repliedUser->display_role) : __($reply->repliedUser->role)); ?>

                                            </div>
                                            <div class="bullet inline-block"></div>
                                            <div class="text-primary font-weight-600 inline-block">
                                                <?php echo e($reply->created_at->diffForHumans()); ?></div>

                                            <?php if(env('APP_ENV') != 'demo'): ?>
                                            <div class="float-right inline-block">
                                                <form action="<?php echo e(route('delete_reply', [$reply->uuid])); ?>"
                                                    method="POST">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>
                                                    <button class="btn bg-transparent"
                                                        onclick="return confirm('Are you sure?')">
                                                        <i class="fa fa-trash text-danger" aria-hidden="true"
                                                            title="<?php echo e(__('Delete')); ?>"></i>
                                                    </button>
                                                </form>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="ticket-divider"></div>
                                    <div class="ticket-description">
                                        <p><?php echo $reply->message; ?>.</p>

                                        <?php $__currentLoopData = $reply->attachments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attachment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="gallery inline-block">
                                            <a class="text-primary" href="<?php echo e(route('download', $attachment->name)); ?>"
                                                download>
                                                <div class="gallery-item" data-image="/images/img.jpg"
                                                    data-title="<?php echo e($attachment->name); ?>"></div>
                                            </a>
                                        </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                        <div class="ticket-divider"></div>
                                    </div>
                                </div>
                                <div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        <br>
                        <div class="row col-12">
                            <div class="col-2 col-md-1">
                                <div class="row">
                                    <div class="ticket-sender-picture img-shadow">
                                        <?php if($ticket->openedUser->role == 'admin'): ?>
                                        <img src="/images/avatar-1.png" alt="image" height="55px"
                                            class="rounded-circle center">
                                        <?php elseif($ticket->openedUser->role == 'staff'): ?>
                                        <img src="/images/avatar-3.png" alt="image" height="55px"
                                            class="rounded-circle center">
                                        <?php else: ?>
                                        <img src="/images/avatar-5.png" alt="image" height="55px"
                                            class="rounded-circle center">
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-10 col-md-11">
                                <div class="ticket-content">
                                    <div class="ticket-header">
                                        <div class="ticket-title">
                                            <h5><?php echo e($ticket->openedUser->name); ?></h5>
                                        </div>
                                        <div class="ticket-info">
                                            <div class="font-weight-600 inline-block text-capitalize">
                                                <?php echo e($ticket->openedUser->display_role != null ? __($ticket->openedUser->display_role) : __($ticket->openedUser->role)); ?>

                                            </div>
                                            <div class="bullet inline-block"></div>
                                            <div class="text-primary font-weight-600 inline-block">
                                                <?php echo e($ticket->created_at->diffForHumans()); ?></div>
                                        </div>
                                    </div>
                                    <div class="ticket-divider"></div>
                                    <div class="ticket-description">
                                        <p>
                                            <h6>#<?php echo e($ticket->tid); ?> - <?php echo e($ticket->title); ?></h6>
                                            <?php echo $ticket->message; ?>.
                                        </p>

                                        <?php $__currentLoopData = $ticket->attachments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attachment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="gallery inline-block">
                                            <a class="text-primary" href="<?php echo e(route('download', $attachment->name)); ?>"
                                                download>
                                                <div class="gallery-item" data-image="/images/img.jpg"
                                                    data-title="<?php echo e($attachment->name); ?>"></div>
                                            </a>
                                        </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                        <div class="ticket-divider"></div>
                                    </div>
                                </div>
                                <?php echo e($ticket_reply->links("pagination::bootstrap-4")); ?>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    var api_url = '<?php echo url("/{$ticket->uuid}/ticket_reply"); ?>';
    var canned_api_url = '<?php echo url("/get_canned_responses_api"); ?>';
</script>
<script src="<?php echo e(asset('js/ticket-reply.js')); ?>"></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make( 
        ($theme =="white") ? 'layouts.white_theme':
     ( ($theme =="red") ? 'layouts.red_theme':
    (($theme =="green") ? 'layouts.green_theme':
    (($theme =="black") ? 'layouts.black_theme':
   ( ($theme =="blue") ?'layouts.blue_theme': 'layouts.yellow_theme' ))))
    , \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u850774115/domains/suredesk.in/public_html/resources/views/ticket/reply.blade.php ENDPATH**/ ?>