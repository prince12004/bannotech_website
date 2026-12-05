<?php $this->load->view('home/partials/page_header', array('title' => $service->title, 'parent' => array('Services', 'services'))); ?>
<!--Service Details Start-->
<section class="service-details">
    <div class="container">
        <div class="row">
            <div class="col-xl-4 col-lg-5">
                <div class="service-details__sidebar">
                    <div class="service-details__services-box">
                        <h3 class="service-details__services-title">Our Services</h3>
                        <ul class="service-details__services-list list-unstyled">
                            <?php foreach ($nav_services as $item): ?>
                            <li class="<?= $item->id === $service->id ? 'active' : '' ?>"><a
                                    href="<?= service_url($item) ?>"><?= e($item->title) ?><span
                                        class="icon-arrow-right"></span></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="service-details__get-started">
                        <h3 class="service-details__get-started-title">Get Started Today</h3>
                        <p class="service-details__get-started-text"><?= e(setting('getstarted_text')) ?></p>
                        <ul class="service-details__get-started-points list-unstyled">
                            <li>
                                <div class="icon">
                                    <span class="icon-call"></span>
                                </div>
                                <p><a href="<?= e(tel_href(setting('phone'))) ?>"><?= e(setting('phone')) ?></a></p>
                            </li>
                            <li>
                                <div class="icon">
                                    <span class="icon-email"></span>
                                </div>
                                <p><a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a></p>
                            </li>
                            <li>
                                <div class="icon">
                                    <span class="icon-pin"></span>
                                </div>
                                <p><?= e(setting('address')) ?></p>
                            </li>
                        </ul>
                        <div class="service-details__get-started-btn-box">
                            <a href="<?= base_url('contact') ?>" class="thm-btn">get in
                                touch<span class="fas fa-arrow-right"></span></a>
                        </div>
                    </div>

                </div>
            </div>
            <div class="col-xl-8 col-lg-7">
                <div class="service-details__left">
                    <div class="service-details__img"><img
                            src="<?= media($service->detail_image ?: $service->card_image) ?>"
                            alt="<?= e($service->title) ?>"></div>
                    <h3 class="service-details__title-1"><?= e($service->title) ?></h3>
                    <?php if ($service->intro): ?><p class="service-details__text-1"><?= e($service->intro) ?></p>
                    <?php else: ?><p class="service-details__text-1"><?= e($service->short_text) ?></p><?php endif; ?>
                    <?php foreach (split_list($service->body, '/\R\s*\R/') as $para): ?><p
                        class="service-details__text-2"><?= nl2br(e($para)) ?></p><?php endforeach; ?>
                    <?php $points = split_list($service->points); if ($points): ?>
                    <ul class="service-details__points-list list-unstyled">
                        <?php foreach ($points as $point): ?>
                        <li>
                            <div class="icon"><span class="icon-check"></span></div>
                            <p><?= e($point) ?></p>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <?php endif; ?>
                    <?php if ($service->box1_title || $service->box2_title): ?>
                    <?php if (!empty($service->image_section_title)): ?><h3 class="service-details__title-1">
                        <?= e($service->image_section_title) ?></h3><?php endif; ?>
                    <div class="service-details__img-box">
                        <div class="row">
                            <div class="col-xl-6">
                                <div class="service-details__img-box-single">
                                    <div class="service-details__img-box-img">
                                        <img src="<?= base_url('assets/images/services/service-details-img-box-img-1.jpg')?>"
                                            alt="service-details-img-box-img-1">
                                    </div>
                                    <div class="service-details__img-box-content">
                                        <div class="service-details__img-box-content-icon-and-title">
                                            <div class="service-details__img-box-content-icon">
                                                <span class="icon-financial"></span>
                                            </div>
                                            <h3 class="service-details__img-box-content-title">
                                                <?= e($service->box1_title) ?></h3>
                                        </div>
                                        <p class="service-details__img-box-content-text"><?= e($service->box1_text) ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="service-details__img-box-single">
                                    <div class="service-details__img-box-img">
                                        <img src="<?= base_url('assets/images/services/service-details-img-box-img-2.jpg') ?>"
                                            alt="service-details-img-box-img-2">
                                    </div>
                                    <div class="service-details__img-box-content">
                                        <div class="service-details__img-box-content-icon-and-title">
                                            <div class="service-details__img-box-content-icon">
                                                <span class="icon-certified"></span>
                                            </div>
                                            <h3 class="service-details__img-box-content-title">
                                                <?= e($service->box2_title) ?></h3>
                                        </div>
                                        <p class="service-details__img-box-content-text"><?= e($service->box2_text) ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php if ($service_faqs): ?>
                    <div class="service-details__faq-box">
                        <div class="accrodion-grp" data-grp-name="faq-one-accrodion">
                            <?php foreach ($service_faqs as $n => $faq): ?>
                            <div class="accrodion <?= $n === 0 ? 'active' : '' ?>">
                                <div class="accrodion-title">
                                    <h4><?= e($faq->question) ?></h4>
                                </div>
                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p><?= nl2br(e($faq->answer)) ?></p>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php $this->load->view('home/partials/newsletter'); ?>
