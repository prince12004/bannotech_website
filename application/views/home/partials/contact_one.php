<section class="contact-one">
    <div class="contact-one__shape-1 float-bob-x">
        <img src="<?= base_url('assets/images/shapes/contact-one-shape-1.png') ?>" alt="contact-one-shape-1">
    </div>
    <div class="contact-one__shape-2"></div>
    <div class="container">
        <div class="row">
            <!--Contact One Left Start-->
            <div class="col-xl-6 col-lg-6">
                <div class="contact-one__left">
                    <div class="section-title text-left sec-title-animation animation-style2">
                        <div class="section-title__tagline-box">
                            <span class="section-title__tagline">Get In Touch</span>
                        </div>
                        <h2 class="section-title__title title-animation"><?= e(setting('cta_title')) ?>
                            <span><?= e(setting('cta_highlight')) ?></span>
                        </h2>
                    </div>
                    <div class="contact-one__img-and-content">
                        <div class="contact-one__img">
                            <img src="<?= media(setting('cta_image')) ?>"
                                alt="contact-one-img-1">
                        </div>
                        <div class="contact-one__content">
                            <p class="contact-one__text"><?= e(setting('cta_text')) ?></p>
                            <div class="contact-one__call-box">
                                <div class="icon">
                                    <span class="icon-call"></span>
                                </div>
                                <div class="content">
                                    <p>Call Us Any Time</p>
                                    <h3><a href="<?= e(tel_href(setting('phone'))) ?>"><?= e(setting('phone')) ?></a></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--Contact One Left End-->
            <!--Contact One Right Start-->

            

            <div class="col-xl-6 col-lg-6">
                <div class="contact-one__right">
                    <form class="contact-one__form js-lead-form" action="<?= base_url('contact') ?>" method="post" novalidate>
                        <?= lead_hidden('home') ?>
                        <input type="hidden" name="redirect_page" value="index">
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <h4 class="contact-one__input-title">Full Name</h4>
                                <div class="contact-one__input-box">
                                    <div class="contact-one__input-icon">
                                        <span class="icon-user"></span>
                                    </div>
                                    <input type="text" name="name" placeholder="Your full name" required="">
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <h4 class="contact-one__input-title">Email Address</h4>
                                <div class="contact-one__input-box">
                                    <div class="contact-one__input-icon">
                                        <span class="icon-mail"></span>
                                    </div>
                                    <input type="email" name="email" placeholder="you@example.com" required="">
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <h4 class="contact-one__input-title">Phone Number</h4>
                                <div class="contact-one__input-box">
                                    <div class="contact-one__input-icon">
                                        <span class="icon-phone-call"></span>
                                    </div>
                                    <input type="text" name="phone" placeholder="+91 98765 43210" required="">
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <h4 class="contact-one__input-title">Subject</h4>
                                <div class="contact-one__input-box">
                                    <div class="contact-one__input-icon">
                                        <span class="icon-edit"></span>
                                    </div>
                                    <input type="text" name="subject" placeholder="Subject" required="">
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-12">
                            <h4 class="contact-one__input-title">Inquiry about </h4>
                            <div class="contact-one__input-box text-message-box">
                                <div class="contact-one__input-icon">
                                    <span class="icon-edit"></span>
                                </div>
                                <textarea name="message" placeholder="Write your message" required=""></textarea>
                            </div>
                            <div class="contact-one__btn-box">
                                <button type="submit" class="thm-btn">Submit
                                    Now
                                    <span class="fas fa-arrow-right"></span></button>
                            </div>
                        </div>
                        <div class="result"></div>
                    </form>
                </div>
            </div>
            <!--Contact One Right End-->
        </div>
    </div>
</section>
