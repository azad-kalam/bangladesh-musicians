<?php if(session()->has('msg')): ?>
    <div class="alert alert-<?php echo e(session('type')); ?>">
        <?php echo purify_html(session('msg')); ?>

    </div>
<?php endif; ?>
<?php /**PATH D:\XAMPP\htdocs\backend\bangladesh-musicians\resources\views/backend/partials/message.blade.php ENDPATH**/ ?>