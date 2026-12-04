<?php $this->load->view('home/partials/page_header', array('title' => 'Contact')); ?>
<section class="contact-info">
            <div class="container">
                <div class="row">
                    <!--Contact Two Single Start-->
                    <div class="col-xl-4 col-lg-4 wow fadeInLeft" data-wow-delay="100ms">
                        <div class="contact-info__single">
                            <div class="contact-info__icon">
                                <span class="icon-call"></span>
                            </div>
                            <p>Contact Us</p>
                            <h3><a href="<?= e(tel_href(setting('phone'))) ?>"><?= e(setting('phone')) ?></a></h3>
                        </div>
                    </div>
                    <!--Contact Two Single End-->
                    <!--Contact Two Single Start-->
                    <div class="col-xl-4 col-lg-4 wow fadeInUp" data-wow-delay="200ms">
                        <div class="contact-info__single">
                            <div class="contact-info__icon">
                                <span class="icon-email"></span>
                            </div>
                            <p>Email Us</p>
                            <h3><a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a></h3>
                        </div>
                    </div>
                    <!--Contact Two Single End-->
                    <!--Contact Two Single Start-->
                    <div class="col-xl-4 col-lg-4 wow fadeInRight" data-wow-delay="300ms">
                        <div class="contact-info__single">
                            <div class="contact-info__icon">
                                <span class="icon-pin"></span>
                            </div>
                            <p>Our Office Location</p>
                            <h3><?= e(setting('address')) ?></h3>
                        </div>
                    </div>
                    <!--Contact Two Single End-->
                </div>
            </div>
        </section>
<section class="contact-page">
            <div class="container">
                <div class="contact-page__inner">
                    <div class="contact-page__bg-shape"
                        style="background-image: url('<?= base_url('assets/images/shapes/contact-page-bg-shape.png') ?>');"></div>
                    <div class="row">
                        <div class="col-xl-6">
                            <div class="contact-page__left">
                                <iframe src="<?= safe_url(setting('map_embed_url')) ?>" title="Office location map"
                                 class="google-map__one" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>    
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="contact-page__right">
                                <h3 class="contact-page__form-title">Get A Free Quote</h3>
                                <form id="contact-form" class="contact-page__form js-lead-form" action="<?= base_url('contact') ?>" method="post" novalidate>
                                    <?= lead_hidden('contact') ?>
                                    <?php if (!empty($form_error_message)): ?><div class="alert alert-danger"><?= e($form_error_message) ?></div><?php endif; ?>
                                    <div class="row">
                                        <input type="hidden" name="redirect_page" value="contact">
                                        <div class="col-xl-6 col-lg-6 col-md-6">
                                            <div class="contact-page__input-box">
                                                <input type="text" name="name" value="<?= e($this->input->post('name')) ?>" placeholder="Your name" required="">
                                                <small class="error_message"><?= isset($errors['name']) ? e($errors['name']) : '' ?></small>
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-lg-6 col-md-6">
                                            <div class="contact-page__input-box">
                                                <input type="email" name="email" value="<?= e($this->input->post('email')) ?>" placeholder="Your Email" required="">
                                                 <small class="error_message"><?= isset($errors['email']) ? e($errors['email']) : '' ?></small>
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-lg-6 col-md-6">
                                            <div class="contact-page__input-box">
                                                <input type="text" placeholder="Mobile" name="phone" value="<?= e($this->input->post('phone')) ?>" required="">
                                                 <small class="error_message"><?= isset($errors['phone']) ? e($errors['phone']) : '' ?></small>
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-lg-6 col-md-6">
                                            <div class="contact-page__input-box">
                                                <input type="text" placeholder="Subject" name="subject" value="<?= e($this->input->post('subject')) ?>" required="">
                                                <small class="error_message"><?= isset($errors['subject']) ? e($errors['subject']) : '' ?></small>
                                            </div>
                                        </div>
                                        <div class="col-xl-12">
                                            <div class="contact-page__input-box text-message-box">
                                                <textarea name="message" placeholder="Message" required="" maxlength="3000"><?= e($this->input->post('message')) ?></textarea>
                                                <small class="error_message"><?= isset($errors['message']) ? e($errors['message']) : '' ?></small>
                                            </div>
                                            <div class="contact-page__btn-box">
                                                <button type="submit" class="thm-btn contact-page__btn"
                                                    >Send A Message
                                                    <span class="fas fa-arrow-right"></span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="result"></div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
<?php $this->load->view('home/partials/newsletter'); ?>
