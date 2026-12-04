<?php $counters = $this->Data_model->published('counters', array('section' => 'about')); if ($counters): ?>
<section class="counter-two">
    <div class="counter-two__bg-shape float-bob-y"
        style="background-image: url('<?= base_url('assets/images/shapes/counter-two-bg-shape.png') ?>');"></div>
    <div class="container">
        <div class="row">
            <?php foreach ($counters as $counter): ?>
<div class="col-xl-3 col-lg-6 col-md-6 wow fadeInLeft" data-wow-delay="100ms">
                <div class="counter-two__single">
                    <div class="counter-two__icon">
                        <span class="<?= e($counter->icon) ?>"></span>
                    </div>
                    <div class="counter-two__content">
                        <div class="counter-two__count-box">
<h3 class="odometer" data-count="<?= (int) $counter->value ?>">00</h3>
<span><?= e($counter->suffix) ?></span>
</div>
                        <p class="counter-two__text"><?= e($counter->label) ?></p>
                    </div>
                </div>
            </div>
            <!--Counter Two Single End-->
<?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
