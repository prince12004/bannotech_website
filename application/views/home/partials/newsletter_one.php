<section class="newsletter-one">
    <div class="container">
        <div class="newsletter-one__inner">
            <div class="newsletter-one__left">
                <h2 class="newsletter-one__title"><?= e(setting('newsletter_title')) ?></h2>
                <p class="newsletter-one__text"><?= e(setting('newsletter_text')) ?></p>
            </div>
            <div class="newsletter-one__right">
                <form class="newsletter-one__form js-subscribe-form" action="<?= base_url('subscribe') ?>" method="post" novalidate>
                    <?= csrf_field() ?>
                    <input type="text" name="website" value="" tabindex="-1" autocomplete="off" aria-hidden="true" class="hp-field">
                    <div class="newsletter-one__input">
                        <input type="email" name="email" placeholder="Enter email address" aria-label="Email address" required>
                    </div>
                    <button type="submit" class="thm-btn">Subscribe Now <span class="fas fa-arrow-right"></span>
                    </button>
                    <div class="checked-box">
                        <input type="checkbox" name="agree" id="skipper" checked required>
                        <label for="skipper"><span></span>By subscribing, you agree to our <a href="<?= base_url('privacy-policy') ?>">Privacy Policy</a>.</label>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div id="particles-js-two"></div>
</section>
