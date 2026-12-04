<?php $testimonials = $this->Data_model->published('testimonials'); if ($testimonials): ?>
<section class="testimonial-two">
    <div class="testimonial-two-bg-shape"
        style="background-image: url(<?= base_url('assets/images/shapes/testimonial-two-bg-shape.png') ?>);"></div>
    <div class="container">
        <div class="section-title text-center sec-title-animation animation-style1">
            <div class="section-title__tagline-box">
                <span class="section-title__tagline">Testimonials</span>
            </div>
            <h2 class="section-title__title title-animation">What Our Customer <span>Says?</span>
            </h2>
        </div>
        <div class="testimonial-two__carousel owl-theme owl-carousel">
            <?php foreach ($testimonials as $t): ?>
<div class="item">
                <div class="testimonial-two__single">
                    <div class="testimonial-two__single-bdr"></div>
                    <div class="testimonial-two__quote">
                        <span class="fas fa-quote-right"></span>
                    </div>
                    <div class="testimonial-two__client-info-box">
                        <div class="testimonial-two__client-info">
                            <div class="testimonial-two__client-img-box">
                                <div class="testimonial-two__client-img">
                                    <img src="<?= media($t->image) ?>" alt="<?= e($t->name) ?>">
                                </div>
                            </div>
                            <div class="testimonial-two__client-content">
                                <h3 class="testimonial-two__client-name"><a href="<?= base_url('about') ?>"><?= e($t->name) ?></a></h3>
                                <p class="testimonial-two__client-sub-title"><?= e($t->designation) ?></p>
                            </div>
                        </div>
                        <div class="testimonial-two__client-ratting">
<?php for ($star = 0; $star < $t->rating; $star++): ?><span class="icon-star-1"></span><?php endfor; ?>
</div>
                    </div>
                    <p class="testimonial-two__text">"<?= e($t->message) ?>"</p>
                </div>
            </div>
            <!--Testimonial Two Single End-->
<?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
