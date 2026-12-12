<section class="why-choose-one">
    <div class="why-choose-one__bg-shape-1"
        style="background-image: url(<?= base_url('assets/images/shapes/why-choose-one-bg-shape-1.png') ?>);"></div>
    <div class="container">
        <div class="row">
            <div class="col-xl-6">
                <div class="why-choose-one__left">
                    <div class="section-title text-left sec-title-animation animation-style2">
                        <div class="section-title__tagline-box">
                            <span class="section-title__tagline">WHY CHOOSE US</span>
                        </div>
                        <h2 class="section-title__title title-animation"><?= e(setting('why_title')) ?>
                            <span><?= e(setting('why_highlight')) ?></span>
                        </h2>
                    </div>
                    <p class="why-choose-one__text"><?= e(setting('why_text')) ?></p>
                    <div class="why-choose-one__progress-box">
                        <ul class="why-choose-one__progress-list list-unstyled">
<?php foreach ($this->Data_model->published('counters', array('section' => 'progress')) as $bar): $pc = max(0, min(100, (int) $bar->value)); ?>
                            <li>
                                <div class="why-choose-one__progress">
                                    <h4 class="why-choose-one__progress-title"><?= e($bar->label) ?></h4>
                                    <div class="bar">
                                        <div class="bar-inner count-bar" data-percent="<?= $pc ?>%">
                                            <div class="count-text"><?= $pc ?>%</div>
                                        </div>
                                    </div>
                                </div>
                            </li>
<?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="why-choose-one__btn-and-call-box">
                        <div class="why-choose-one__btn-box">
                            <a href="<?= base_url('about') ?>" class="thm-btn">Learn More
                                <span class="fas fa-arrow-right"></span>
                            </a>
                        </div>
                        <div class="why-choose-one__call-box">
                            <div class="why-choose-one__call-icon">
                                <span class="icon-call"></span>
                            </div>
                            <div class="why-choose-one__call-content">
                                <p>Call Us Any Time</p>
                                <h5><a href="<?= e(tel_href(setting('phone'))) ?>"><?= e(setting('phone')) ?></a></h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="why-choose-one__right wow slideInRight" data-wow-delay="100ms" data-wow-duration="2500ms">
                    <div class="why-choose-one__img-box">
                        <div class="why-choose-one__img">
                            <img src="<?= media(setting('why_image1')) ?>"
                                alt="why-choose-one-img-1">
                        </div>
                        <div class="why-choose-one__img-2">
                            <img src="<?= media(setting('why_image2')) ?>"
                                alt="why-choose-one-img-2">
                        </div>
                        <div class="why-choose-one__shape-1 rotate-me"></div>
                        <?php if (trim((string) setting('why_badge')) !== ''): ?>
                        <div class="why-choose-one__cstomer-services">
                            <div class="why-choose-one__cstomer-services-bg float-bob-x"
                                style="background-image: url(<?= base_url('assets/images/shapes/why-choose-one-cstomer-services-bg-shape.png') ?>);">
                            </div>
                            <h4><?= e(setting('why_badge')) ?></h4>
                        </div>
                        <?php endif; ?>
                        <div class="why-choose-one__client-active">
                            <div class="why-choose-one__client-count-box">
                                <h3 class="odometer" data-count="<?= (int) setting('active_clients') ?>">00</h3>
                                <span><?= e(setting('active_clients_suffix', '+')) ?></span>
                            </div>
                            <p class="why-choose-one__client-text"><?= e(setting('active_clients_label')) ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
