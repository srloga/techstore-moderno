<?php
// ==================================================
// 15. components/templates/card.php
// ==================================================
?>
<div class="card <?= $class ?? '' ?>">
    <?php if (isset($header)): ?>
        <div class="card-header">
            <?= $header ?>
        </div>
    <?php endif; ?>
    
    <div class="card-content">
        <?= $content ?? '' ?>
    </div>
    
    <?php if (isset($footer)): ?>
        <div class="card-footer">
            <?= $footer ?>
        </div>
    <?php endif; ?>
</div>