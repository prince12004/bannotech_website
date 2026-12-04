<?php
$hero_video = trim((string) setting('hero_video'));
$hero_poster = preg_replace('/\.mp4$/i', '-poster.jpg', $hero_video);
$hero_poster = $hero_poster !== $hero_video && is_file(FCPATH.$hero_poster) ? $hero_poster : '';
?>
<section class="banner-one banner-one--video<?= $hero_video === '' ? ' banner-one--photo' : '' ?>">
    <?php if ($hero_video !== ''): ?>
    <div class="hero-media" aria-hidden="true">
        <video class="hero-media__video is-active" autoplay muted loop playsinline preload="auto" disablepictureinpicture tabindex="-1"<?php if ($hero_poster !== ''): ?> poster="<?= media($hero_poster) ?>"<?php endif; ?>>
            <source src="<?= media($hero_video) ?>" type="video/mp4">
        </video>
    </div>
    <?php else: ?>
    <div class="hero-media hero-media--photo" aria-hidden="true">
        <img class="hero-media__photo" src="<?= media(setting('hero_image')) ?>" alt="">
    </div>
    <?php endif; ?>
    <div class="container">
        <div class="banner-one__inner">
            <div class="banner-one__content">
                <div class="banner-one__sub-title-box" data-aos="fade-right" data-aos-duration="1000"
                    data-aos-delay="0">
                    <p class="banner-one__sub-title">
                        <?= e(setting('hero_subtitle')) ?></p>
                </div>
                <h2 class="banner-one__title" data-aos="fade-left" data-aos-duration="1000" data-aos-delay="500"><?= e(setting('hero_title')) ?> <span><?= e(setting('hero_highlight')) ?></span>
                </h2>
                <p class="banner-one__text" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="800">
                    <?= e(setting('hero_text')) ?>
                </p>
                <div class="banner-one__btn-box" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="1000">
                    <div class="banner-one__btn">
                        <a href="<?= base_url('about') ?>" class="thm-btn">Discover More
                            <span class="fas fa-arrow-right"></span>
                        </a>
                    </div>
                    <div class="banner-one__btn">
                        <a href="<?= base_url('contact') ?>" class="thm-btn">Let's Talk
                            <span class="fas fa-arrow-right"></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php if ($hero_video !== ''): ?>
<script src="<?= base_url('assets/js/hero-video.js') ?>" defer></script>
<?php endif; ?>
