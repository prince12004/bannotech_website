<?php if ($nav_services): ?>
<section class="service-one">
    <div class="services-one__shape-1"></div>
    <div class="services-one__shape-2 float-bob-x">
        <img src="<?= base_url('assets/images/shapes/services-one-shape-2.png') ?>" alt="services-one-shape-2">
    </div>
    <div class="container">
        <div class="section-title text-center sec-title-animation animation-style1">
            <div class="section-title__tagline-box">
                <span class="section-title__tagline">Our Services</span>
            </div>
            <h2 class="section-title__title title-animation">Innovative IT Services
                <br> Tailored <span>For Your Success.</span>
            </h2>
        </div>
        <div class="service-one__carousel owl-theme owl-carousel">
            <?php foreach ($nav_services as $service): ?>
<div class="item">
                <div class="service-one__single-inner">
                    <div class="service-one__single-wrap">
                        <div class="service-one__single">
                            <div class="service-one__single-shape-1"></div>
                            <div class="service-one__icon">
                                <span class="<?= e($service->icon) ?>"></span>
                            </div>
                            <h3 class="service-one__title"><a href="<?= service_url($service) ?>"><?= e($service->title) ?></a></h3>
                            <p class="service-one__text"><?= e($service->short_text) ?></p>
                        </div>
                    </div>
                    <div class="service-one__btn-box">
                        <a href="<?= service_url($service) ?>" class="thm-btn">Read More
                            <span class="fas fa-arrow-right"></span>
                        </a>
                    </div>
                </div>
            </div>
            <!--Services One Single End-->
<?php endforeach; ?>

        </div>
    </div>
</section>
<?php endif; ?>
