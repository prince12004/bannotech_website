<!--Page Header Start-->
<section class="page-header">
    <div class="page-header__bg"
        style="background-image: url('<?= base_url('assets/images/backgrounds/page-header-bg.jpg') ?>');">
    </div>
    <div class="container">
        <div class="page-header__inner">
            <h3><?= e($title) ?></h3>
            <div class="thm-breadcrumb__inner">
                <ul class="thm-breadcrumb list-unstyled">
                    <li><a href="<?= base_url('index') ?>">Home</a></li>
                    <li><span class="icon-arrow-angle-pointing-to-right"></span></li>
                    <?php if (!empty($parent)): ?>
                    <li><a href="<?= base_url($parent[1]) ?>"><?= e($parent[0]) ?></a></li>
                    <li><span class="icon-arrow-angle-pointing-to-right"></span></li>
                    <?php endif; ?>
                    <li><?= e($title) ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>
