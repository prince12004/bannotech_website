<?php $steps = $this->Data_model->published('process_steps'); if ($steps): ?>
<section class="process-one">
    <div class="process-one__shape-1"></div>
    <div class="container">
        <div class="section-title text-center sec-title-animation animation-style1">
            <div class="section-title__tagline-box">
                <span class="section-title__tagline">Working Process</span>
            </div>
            <h2 class="section-title__title title-animation">How we <span>works</span>
            </h2>
        </div>
        <div class="row">
            <?php foreach ($steps as $i => $step): ?>
<div class="col-xl-3 col-lg-6 col-md-6 wow fadeInLeft" data-wow-delay="<?= ($i % 4 + 1) * 100 ?>ms">
                <div class="process-one__single-inner">
                    <div class="process-one__single">
                        <div class="process-one__icon">
                            <span class="<?= e($step->icon) ?>"></span>
                        </div>
                        <h3 class="process-one__title"><?= e($step->title) ?></h3>
                        <p class="process-one__text"><?= e($step->description) ?></p>
                    </div>
                    <div class="process-one__count"></div>
                </div>
            </div>
            <!--Process One Single End-->
<?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
