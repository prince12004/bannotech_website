<section class="newsletter-two">
    <div class="container">
        <div class="newsletter-two__inner">
            <div class="newsletter-two__shape-1"
                style="background-image: url('<?= base_url('assets/images/shapes/newsletter-two-shape-1.png') ?>');"></div>
            <div class="newsletter-two__img-1">
                <img src="<?= base_url('assets/images/resources/newsletter-two-img-1.png') ?>" alt="newsletter">
            </div>
            <div class="newsletter-two__left">
                <h2 class="newsletter-two__title"><?= e(setting('newsletter_title')) ?></h2>
                <p class="newsletter-two__text"><?= e(setting('newsletter_text')) ?></p>
            </div>
            <div class="newsletter-two__right">
                <form class="newsletter-two__form js-subscribe-form" action="<?= base_url('subscribe') ?>" method="post" novalidate>
                    <?= csrf_field() ?>
                    <input type="text" name="website" value="" tabindex="-1" autocomplete="off" aria-hidden="true" class="hp-field">
                    <div class="newsletter-two__input">
                        <input type="email" placeholder="Enter email address" name="email" required>
                    </div>
                    <button type="submit" class="thm-btn">Subscribe Now <span class="fas fa-arrow-right"></span>
                    </button>
                    <div class="result"></div>
                </form>
                <p class="newsletter-two__note">By subscribing, you agree to our <a href="<?= base_url('privacy-policy') ?>">Privacy Policy</a>.</p>
            </div>
        </div>
    </div>
</section>
