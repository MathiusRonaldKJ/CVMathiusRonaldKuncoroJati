@props(['name', 'level', 'levelNumber'])

<div class="language-item">
    <div class="d-flex justify-content-between align-items-center">
        <span class="language-name"><?php echo e($name); ?></span>
        <span class="language-level"><?php echo e($level); ?></span>
    </div>
    <div class="language-track">
        <div class="language-progress" style="width: <?php echo e($levelNumber); ?>%"></div>
    </div>
</div>