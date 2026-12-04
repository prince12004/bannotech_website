<section class="contact-three">
            <div class="contact-three__bg-color">
                <div class="contact-three__bg-shape"
                    style="background-image: url('<?= base_url('assets/images/shapes/contact-three-bg-shape.png') ?>');"></div>
            </div>
            <ul class="contact-three__sliding-text-list list-unstyled marquee_mode-3">
                <li>
                    <h2 data-hover="Branding" class="contact-three__sliding-text-title">GET IN TOUCH *</h2>
                </li>
                <li>
                    <h2 data-hover="Branding" class="contact-three__sliding-text-title">GET IN TOUCH *</h2>
                </li>
                <li>
                    <h2 data-hover="Branding" class="contact-three__sliding-text-title">GET IN TOUCH *</h2>
                </li>
            </ul>
            <div class="container">
                <div class="row">
                    <div class="col-xl-6">
                        <div class="contact-three__left">
                            <div class="section-title text-left sec-title-animation animation-style2">
                                <div class="section-title__tagline-box">
                                    <span class="section-title__tagline">Get In Touch</span>
                                </div>
                                <h2 class="section-title__title title-animation">Conversation
                                    <span>– Reach</span><br><span>Out Anytime</span>
                                </h2>
                            </div>
                            <p class="contact-three__text"><?= e(setting('conversation_text')) ?></p>
                            <ul class="contact-three__contact-list list-unstyled">
                                <li>
                                    <div class="icon">
                                        <span class="icon-email"></span>
                                    </div>
                                    <div class="content">
                                        <span>Email Us</span>
                                        <p><a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a></p>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon">
                                        <span class="icon-call"></span>
                                    </div>
                                    <div class="content">
                                        <span>Contact US</span>
                                        <p><a href="<?= e(tel_href(setting('phone'))) ?>"><?= e(setting('phone')) ?></a></p>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon">
                                        <span class="icon-pin"></span>
                                    </div>
                                    <div class="content">
                                        <span>Our Address</span>
                                        <p><?= e(setting('address')) ?></p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="contact-three__right">
                            <div class="contact-three__img-1">
                                <img src="<?= base_url('assets/images/resources/contact-three-img-1.png') ?>" alt="contact">
                            </div>
                            <div class="contact-one__right">
                                <form class="contact-one__form js-lead-form" action="<?= base_url('contact') ?>" method="post" novalidate>
                                    <?= lead_hidden('services') ?>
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
                                                <input type="email" name="email" placeholder="you@example.com"
                                                    required="">
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-lg-6 col-md-6">
                                            <h4 class="contact-one__input-title">Phone Number</h4>
                                            <div class="contact-one__input-box">
                                                <div class="contact-one__input-icon">
                                                    <span class="icon-phone-call"></span>
                                                </div>
                                                <input type="text" name="phone" placeholder="+91 98765 43210"
                                                    required="">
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
                                            <textarea name="message" placeholder="Write your message"
                                                required=""></textarea>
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
                    </div>
                </div>
            </div>
        </section>
