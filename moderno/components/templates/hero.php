<?php
// ==================================================
// 11. components/templates/hero.php
// ==================================================
?>
<section class="hero-<?= $type ?? 'default' ?>">
    <div class="container">
        <div class="hero-content">
            <div>
                <?php if (isset($badge)): ?>
                    <span class="badge badge-primary" style="margin-bottom: 1rem;">
                        <?= $badge ?>
                    </span>
                <?php endif; ?>
                
                <h1 style="margin-bottom: 1rem;">
                    <?= $title ?? '' ?>
                </h1>
                
                <?php if (isset($subtitle)): ?>
                    <p class="hero-subtitle" style="font-size: 1.125rem; margin-bottom: 2rem;">
                        <?= $subtitle ?>
                    </p>
                <?php endif; ?>
                
                <?php if (isset($actions)): ?>
                    <div class="hero-actions" style="display: flex; gap: 1rem; flex-wrap: wrap;">
                        <?= $actions ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <?php if (isset($image)): ?>
                <div class="hero-image-container">
                    <img src="<?= $image ?>" 
                         alt="<?= $imageAlt ?? '' ?>" 
                         class="hero-image">
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
