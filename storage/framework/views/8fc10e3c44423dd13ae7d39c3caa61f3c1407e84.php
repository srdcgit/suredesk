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
                        <h4><?php echo e(__('Make an Article')); ?></h4>
                    </div>
                    <div class="card-body col-sm-12">
                        <div class="col-sm-12">
                            <ul class="nav nav-tabs" id="myTab" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link "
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
                                <li class="nav-item">
                                    <a class="nav-link"
                                        href="<?php echo e(route('ticket.note', [$ticket->uuid])); ?>"><?php echo e(__('Private Notes')); ?></a>
                                </li>
                                <?php if(Auth::check() && Auth::user()->role != 'user'): ?>

                                <li class="nav-item">
                                    <a class="nav-link "
                                    href="<?php echo e(route('ticket.internal_note', [$ticket->uuid])); ?>"><?php echo e(__('Internal Notes')); ?></a>
                                </li>
                                <?php endif; ?>
                                <?php if($article): ?>
                                <li class="nav-item">
                                    <a class="nav-link active"
                                        href="<?php echo e(route('ticket.make_article', [$ticket->uuid])); ?>"><?php echo e(__('View Article')); ?></a>
                                </li>
                                <?php else: ?>
                                <li class="nav-item">
                                    <a class="nav-link active"
                                        href="<?php echo e(route('ticket.make_article', [$ticket->uuid])); ?>"><?php echo e(__('Make an Article')); ?></a>
                                </li>
                                <?php endif; ?>
                            </ul>
                           
                                    

                        </div>
                        <br>
                     
                        
              <?php if(  !$article): ?>
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                                <form action="/<?php echo e($ticket->uuid); ?>/make_article " method="post"
                                    >
                                    <?php echo csrf_field(); ?>


                                    <div class="form-group row mb-4">
                                <label
                                    class="col-form-label text-md-right col-12 col-md-3 col-lg-3"><?php echo e(__('Article Category')); ?>:</label>
                                <div class="col-sm-12 col-md-7">
                                    <select class="form-control selectric" id="category_id" name="category_id">
                                   
                                        <?php $__currentLoopData = $kb_category; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                       
                                        <option value="<?php echo e($category->uuid); ?>"><?php echo e(__($category->name)); ?></option>
                                      
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    </div>
                                        </div>

                                    <div class="form-group row mb-4">
                                        <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3"><?php echo e(__('Ticket name ')); ?>:</label>
                                        <div class="col-sm-12 col-md-7">
                                            <input type="text" class="form-control" id="ticket_name" name="ticket_name">
                                        </div>
                                    </div>
                                        
                            <?php $__currentLoopData = $languages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $language): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="form-group row mb-4">
                                <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3"><?php echo e(__('Ticket Title ')); ?><?php echo e($language->language); ?>:</label>
                                <div class="col-sm-12 col-md-7">
                                    <input type="text" class="form-control" id="custom[<?php echo e($language->id); ?>]" value="<?php echo e($ticket->title); ?>"
                                  name="custom[<?php echo e($language->id); ?>][ticket_title]">
                                </div>
                            </div>

                            <div class="form-group row mb-4">
                                <label
                                    class="col-form-label text-md-right col-12 col-md-3 col-lg-3"> <?php echo e(__('Ticket Message ')); ?><?php echo e($language->language); ?>:</label>
                                <div class="col-sm-12 col-md-7">
                                <textarea class="summernote <?php $__errorArgs = ['body'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="custom[<?php echo e($language->id); ?>]"
                                        rows="3" name="custom[<?php echo e($language->id); ?>][description]" autocomplete="description" autofocus> </p><?php echo e($ticket->message); ?> </p>
                                    
                                    <?php $__currentLoopData = $ticket_reply; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reply): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <p> <?php echo e($reply); ?> </p><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></textarea>
                                    <?php $__errorArgs = ['custom[<?php echo e($language->id); ?>]'];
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
                                          
                                 <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    

                                    <!-- Display invalid file extension error -->
                                    <div class="form-group col-6" v-if="display_error">
                                        <div class="alert alert-danger alert-dismissible text-center" >
                                            <button type="button" class="close" data-dismiss="alert">×</button>
                                            <strong>{{ error_message }}</strong>
                                        </div>
                                    </div>

                                

                                    <div class="form-group row mb-4">
                                    <label
                                    class="col-form-label text-md-right col-12 col-md-3 col-lg-3"> </label>
                                        <button class="btn btn-custom"
                                            ><?php echo e(__('Add')); ?></button>
                                    </div>
                                </form>



                            </div>
                        </div>
                        <?php endif; ?>
                       
                       
                    </div>
                </div>
           
           <?php if($article): ?>
           <div class="row">
                <div class="col-12 col-md-11">
                 <div class="card">
                    <div class="card-body ">
                        <div class="row">
                            <div class="col-12">

                                <div class="card">
                                    <div class="card  cardcolor">
                                        <div class="card-header ">
                                            <h4   class=" d-flex float-left "> <a href="<?php echo e(route('showArticle', [$article->slug])); ?>"><?php echo e(__($article->title)); ?> </a></h4>
                                            <a  class="  d-flex  btn btn-custom float-right p-2"  href= "<?php echo e(route('ticket.make_article_edit', [ 'uuid'=>$ticket->uuid,'article_id'=>$article->uuid] )); ?>"><i class="far fa-edit text-white"
                                                aria-hidden="true" title="<?php echo e(__('Edit')); ?>"></i></a>
                                    
                                       
                                    </div>
                                    <div class="card-body ">
                                            <small class="float-left mr-1"><?php echo e(__('Posted')); ?>

                                                <?php echo e(\Carbon\Carbon::parse($article->created_at)->diffForHumans()); ?></small>|
                                            <small><?php echo e(__('Updated')); ?>

                                                <?php echo e(\Carbon\Carbon::parse($article->updated_at)->diffForHumans()); ?></small>
                                            <div class="card-body no-padding">
                                                <?php echo __($article->description); ?>

                                            </div>
                                        </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                       </div>
                    </div>
               </div>
               </div>

             

               </div>
               <?php endif; ?>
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
    , \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u850774115/domains/suredesk.in/public_html/resources/views/ticket/make_article.blade.php ENDPATH**/ ?>