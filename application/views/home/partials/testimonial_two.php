<?php $testimonials = $this->Data_model->published('testimonials'); if ($testimonials): ?>
<section class="testimonial-two testimonial-cards">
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
        <div class="tcards">
            <?php foreach ($testimonials as $i => $t): ?>
            <article class="tcard">
                <span class="tcard__quote fas fa-quote-right" aria-hidden="true"></span>
                <header class="tcard__head">
                    <span class="tcard__avatar" style="background-color: <?= e(avatar_color($i)) ?>" aria-hidden="true"><?= e(initials($t->name)) ?></span>
                    <div class="tcard__who">
                        <h3 class="tcard__name"><?= e($t->name) ?></h3>
                        <?php if (trim((string) $t->designation) !== ''): ?><p class="tcard__role"><?= e($t->designation) ?></p><?php endif; ?>
                    </div>
                </header>
                <div class="tcard__stars" role="img" aria-label="Rated <?= (int) $t->rating ?> out of 5">
                    <?php for ($star = 0; $star < 5; $star++): ?><span class="icon-star-1<?= $star < (int) $t->rating ? '' : ' is-off' ?>"></span><?php endfor; ?>
                </div>
                <p class="tcard__text"><?= e($t->message) ?></p>
            </article>
            <?php endforeach; ?>
        </div>
        <?php if (trim((string) setting('testimonials_note')) !== ''): ?>
        <p class="tcards__note"><?= e(setting('testimonials_note')) ?></p>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>
