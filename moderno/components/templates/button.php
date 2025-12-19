<?php
// ==================================================
// 16. components/templates/button.php
// ==================================================
?>
<button 
    type="<?= $type ?? 'button' ?>"
    class="btn btn-<?= $variant ?? 'primary' ?> <?= $size ?? '' ?> <?= $class ?? '' ?>"
    <?php if (isset($onclick)): ?>onclick="<?= $onclick ?>"<?php endif; ?>
    <?php if (isset($disabled) && $disabled): ?>disabled<?php endif; ?>
>
    <?php if (isset($icon)): ?>
        <i class="fas fa-<?= $icon ?>"></i>
    <?php endif; ?>
    <?= $text ?? '' ?>
</button>