<?php $counters = $this->Data_model->published('counters', array('section' => 'home')); if ($counters): ?>
<section class="counter-one">
    <div class="counter-one__bg-shape float-bob-y"
        style="background-image: url(<?= base_url('assets/images/shapes/counter-one-bg-shape.png') ?>);"></div>
    <div class="container">
        <div class="row">
            <?php foreach ($counters as $counter): ?>
<div class="col-xl-3 col-lg-6 col-md-6 wow fadeInLeft" data-wow-delay="100ms">
                <div class="counter-one__single">
                    <div class="counter-one__icon">
                        <span class="<?= e($counter->icon) ?>"></span>
                    </div>
                    <div class="counter-one__content count-box">
                        <h3 class="counter-one__count"><span class="count-text" data-stop="<?= (int) $counter->value ?>" data-speed="1500"></span><?= e($counter->suffix) ?></h3>
                        <p class="counter-one__text"><?= e($counter->label) ?></p>
                    </div>
                </div>
            </div>
            <!--Counter One Single End-->
<?php endforeach; ?>
        </div>
    </div>
    <div id="particles-js"></div>
</section>
<?php endif; ?>
