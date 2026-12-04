<section class="about-one">
    <div class="about-one__shape-2 float-bob">
        <img src="<?= base_url('assets/images/shapes/about-one-shape-2.png') ?>" alt="about-one-shape-2">
    </div>
    <div class="about-one__shape-3 float-bob-y">
        <img src="<?= base_url('assets/images/shapes/about-one-shape-3.png') ?>" alt="about-one-shape-3">
    </div>
    <div class="container">
        <div class="row">
            <div class="col-xl-6">
                <div class="about-one__left">
                    <div class="section-title text-left sec-title-animation animation-style2">
                        <div class="section-title__tagline-box">
                            <span class="section-title__tagline">About Us</span>
                        </div>
                        <h2 class="section-title__title title-animation"><?= e(setting('about_title')) ?>
                            <span><?= e(setting('about_highlight')) ?></span>
                        </h2>
                    </div>
                    <p class="about-one__text"><?= e(setting('about_text')) ?></p>
                    <ul class="about-one__points list-unstyled">
                        <li>
                            <div class="icon">
                                <span class="icon-award"></span>
                            </div>
                            <div class="content">
                                <h4><?= e(setting('about_point1_title')) ?></h4>
                                <p><?= e(setting('about_point1_text')) ?></p>
                            </div>
                        </li>
                        <li>
                            <div class="icon">
                                <span class="icon-certified"></span>
                            </div>
                            <div class="content">
                                <h4><?= e(setting('about_point2_title')) ?></h4>
                                <p><?= e(setting('about_point2_text')) ?></p>
                            </div>
                        </li>
                    </ul>
                    <div class="about-one__btn-and-client-info">
                        <div class="about-one__btn-box">
                            <a href="<?= base_url('about') ?>" class="thm-btn">Learn More
                                <span class="fas fa-arrow-right"></span>
                            </a>
                        </div>
                        <div class="about-one__client-info-inner">
                            <div class="about-one__client-info">
                                <div class="about-one__client-img-inner">
                                    <div class="about-one__client-img">
                                        <img src="<?= media(setting('founder_image')) ?>" alt="founder">
                                    </div>
                                </div>
                                <div class="about-one__client-details">
                                    <h5><?= e(setting('founder_name')) ?></h5>
                                    <p><?= e(setting('founder_title')) ?></p>
                                </div>
                            </div>
                            <?php if (trim((string) setting('founder_signature')) !== ''): ?>
                            <div class="about-one__client-sign">
                                <img src="<?= media(setting('founder_signature')) ?>" alt="founder-sign">
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="about-one__right wow slideInRight" data-wow-delay="100ms" data-wow-duration="2500ms">
                    <div class="about-one__img-box">
                        <div class="about-one__shape-1 float-bob-x">
                            <img src="<?= base_url('assets/images/shapes/about-one-shape-1.png') ?>"
                                alt="about-one-shape-1">
                        </div>
                        <div class="about-one__img">
                            <img src="<?= media(setting('about_image1')) ?>" alt="about-one-shape-2">
                        </div>
                        <div class="about-one__img-2">
                            <img src="<?= media(setting('about_image2')) ?>" alt="about-one-shape-3">
                        </div>
                        <?php if (trim((string) setting('video_url')) !== ''): ?>
                        <div class="about-one__video-link">
                            <a href="<?= safe_url(setting('video_url')) ?>" class="video-popup">
                                <div class="about-one__video-icon">
                                    <span class="fa fa-play"></span>
                                    <i class="ripple"></i>
                                </div>
                            </a>
                        </div>
                        <?php endif; ?>
                        <div class="about-one__client-box">
                            <ul class="about-one__client-box-img-list list-unstyled">
                                <li>
                                    <div class="about-one__client-box-img">
                                        <img src="<?= base_url('assets/images/resources/about-one-client-img-1-1.jpg') ?>"
                                            alt="about-one-client-img-1-1">
                                    </div>
                                </li>
                                <li>
                                    <div class="about-one__client-box-img">
                                        <img src="<?= base_url('assets/images/resources/about-one-client-img-1-2.jpg') ?>"
                                            alt="about-one-client-img-1-2">
                                    </div>
                                </li>
                                <li>
                                    <div class="about-one__client-box-img">
                                        <img src="<?= base_url('assets/images/resources/about-one-client-img-1-3.jpg') ?>"
                                            alt="about-one-client-img-1-3">
                                    </div>
                                </li>
                                <li>
                                    <a href="<?= base_url('team') ?>" aria-label="Our team"><span
                                            class="fas fa-plus"></span></a>
                                </li>
                            </ul>
                            <p class="about-one__client-text"><span class="odometer"
                                    data-count="<?= (int) setting('clients_count') ?>">00</span><span
                                    class="about-one__client-text-letter"><?= e(setting('clients_suffix')) ?></span>
                                <?= e(setting('clients_label')) ?></p>
                        </div>
                        <div class="about-one__experience-box">
                            <div class="about-one__experience-count-box">
                                <h3 class="odometer" data-count="<?= (int) setting('experience_years') ?>">00</h3>
                                <span>+</span>
                            </div>
                            <p class="about-one__experience-text"><?= e(setting('experience_label')) ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>