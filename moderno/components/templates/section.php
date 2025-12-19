<?php
// ==================================================
// 13. components/templates/section.php
// ==================================================
?>
<section class="<?= $class ?? '' ?>" <?php if (isset($id)): ?>id="<?= $id ?>"<?php endif; ?>>
    <div class="container">
        <?php if (isset($title) || isset($subtitle)): ?>
            <div class="section-header" style="text-align: center; margin-bottom: 3rem;">
                <?php if (isset($title)): ?>
                    <h2 style="margin-bottom: 1rem;"><?= $title ?></h2>
                <?php endif; ?>
                
                <?php if (isset($subtitle)): ?>
                    <p class="section-subtitle" style="color: var(--muted); max-width: 600px; margin: 0 auto;">
                        <?= $subtitle ?>
                    </p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <?= $content ?? '' ?>
    </div>
</section>