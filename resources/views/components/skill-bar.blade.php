@props(['name', 'level'])

<div class="skill-item">
    <div class="skill-header">
        <span class="skill-name"><?php echo e($name); ?></span>
        <span class="skill-percentage"><?php echo e($level); ?>%</span>
    </div>
    <div class="skill-track">
        <div class="skill-progress" style="width: <?php echo e($level); ?>%"></div>
    </div>
</div>