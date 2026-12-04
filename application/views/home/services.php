<?php $this->load->view('home/partials/page_header', array('title' => 'Services')); ?>
<section class="services-page">
            <div class="container">
                <div class="row">
                    <?php foreach ($nav_services as $i => $service): ?>
<div class="col-xl-4 col-lg-6 col-md-6 wow fadeInRight" data-wow-delay="<?= ($i % 3 + 1) * 100 ?>ms">
                        <div class="services-two__single">
                            <div class="services-two__img-box">
                                <div class="services-two__img">
                                    <img src="<?= media($service->card_image) ?>" alt="<?= e($service->title) ?>">
                                </div>
                                <div class="services-two__icon">
<span class="<?= e($service->card_icon) ?>"></span>
</div>
                            </div>
                            <div class="services-two__content">
                                <h3 class="services-two__title"><a href="<?= service_url($service) ?>"><?= e($service->title) ?></a></h3>
                                <p class="services-two__text"><?= e($service->short_text) ?></p>
                                <div class="services-two__plus"><a href="<?= service_url($service) ?>" aria-label="<?= e($service->title) ?>"><span class="fas fa-plus"></span></a></div>
                            </div>
                        </div>
                    </div>
                    <!--Services Two Single End-->
<?php endforeach; ?>
<?php if (!$nav_services): ?><div class="col-12"><p>No services available.</p></div><?php endif; ?>
                    
                </div>
            </div>
        </section>
<?php $this->load->view('home/partials/contact_three'); ?>
<?php $this->load->view('home/partials/process_one'); ?>
<?php $this->load->view('home/partials/newsletter'); ?>
