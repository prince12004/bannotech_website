
<!--Site Footer Start-->
        <footer class="site-footer">
            <div class="site-footer__bg" style="background-image: url('<?= base_url('assets/images/backgrounds/site-footer-bg.jpg') ?>');">
            </div>
            <div class="site-footer__shape-1 img-bounce-two"></div>
            <div class="site-footer__shape-2 float-bob-y"></div>
            <div class="site-footer__top">
                <div class="container">
                    <div class="site-footer__top-inner">
                        <div class="row">
                            <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="100ms">
                                <div class="footer-widget__about">
                                    <div class="footer-widget__about-logo">
                                        <a href="<?= base_url() ?>"><img src="<?= media(setting('logo')) ?>" width="220px" alt=""></a>
                                    </div>
                                    <p class="footer-widget__about-text"><?= e(setting('footer_about')) ?></p>
                                    <div class="footer-widget__social">
<?php $this->load->view('home/partials/social'); ?>
</div>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="200ms">
                                <div class="footer-widget__links">
                                    <h4 class="footer-widget__title">Quick links</h4>
                                    <ul class="footer-widget__links-list list-unstyled">
                                        <li><a href="<?= base_url('about') ?>">About Us</a></li>
                                        <li><a href="<?= base_url('team') ?>">Meet Our Team</a></li>
                                        <li><a href="<?= base_url('projects') ?>">Our Projects</a></li>
                                        <li><a href="<?= base_url('faq') ?>">Help & FAQs</a></li>
                                        <li><a href="<?= base_url('contact') ?>">Contact Us</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="400ms">
                                <div class="footer-widget__services">
                                    <h4 class="footer-widget__title">Services</h4>
                                    <ul class="footer-widget__links-list list-unstyled">
                                        <?php foreach ($nav_services as $item): ?>
                                        <li><a href="<?= service_url($item) ?>"><?= e($item->title) ?></a></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="300ms">
                                <div class="footer-widget__contact">
                                    <h3 class="footer-widget__title">Contact Us</h3>
                                    <ul class="footer-widget__contact-list list-unstyled">
                                        <li>
                                            <div class="icon">
                                                <span class="icon-pin"></span>
                                            </div>
                                            <p><?= e(setting('address')) ?></p>
                                        </li>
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
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="site-footer__bottom">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="site-footer__bottom-inner">
                                <div class="site-footer__copyright">
                                    <p class="site-footer__copyright-text"><?= e(setting('copyright')) ?></p>
                                </div>
                                <div class="site-footer__bottom-menu-box">
                                    <ul class="list-unstyled site-footer__bottom-menu">
                                        <li><a href="<?= base_url('terms-of-service') ?>">Terms of Service</a></li>
                                        <li><a href="<?= base_url('privacy-policy') ?>">Privacy Policy</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <!--Site Footer End-->


    </div><!-- /.page-wrapper -->


    <div class="mobile-nav__wrapper">
        <div class="mobile-nav__overlay mobile-nav__toggler"></div>
        <!-- /.mobile-nav__overlay -->
        <div class="mobile-nav__content">
            <span class="mobile-nav__close mobile-nav__toggler"><i class="fa fa-times"></i></span>

            <div class="logo-box">
                <a href="<?= base_url() ?>" aria-label="logo image"><img src="<?= media(setting('logo')) ?>" width="150"
                        alt="" /></a>
            </div>
            <!-- /.logo-box -->
            <div class="mobile-nav__container"></div>
            <!-- /.mobile-nav__container -->

            <ul class="mobile-nav__contact list-unstyled">
                <li><i class="fa fa-envelope"></i><a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a></li>
                <li><i class="fas fa-phone"></i><a href="<?= e(tel_href(setting('phone'))) ?>"><?= e(setting('phone')) ?></a></li>
            </ul><!-- /.mobile-nav__contact -->
            <div class="mobile-nav__top">
                <div class="mobile-nav__social">
<?php $this->load->view('home/partials/social'); ?>
</div><!-- /.mobile-nav__social -->
            </div><!-- /.mobile-nav__top -->

        </div>
        <!-- /.mobile-nav__content -->
    </div>
    <!-- /.mobile-nav__wrapper -->

    <a href="#" data-target="html" class="scroll-to-target scroll-to-top">
        <span class="scroll-to-top__wrapper"><span class="scroll-to-top__inner"></span></span>
        <span class="scroll-to-top__text"> Go Back Top</span>
    </a>

    <?php if (whatsapp_url() !== ''): ?>
    <a href="<?= e(whatsapp_url()) ?>" class="wa-float" target="_blank" rel="noopener noreferrer" aria-label="Chat with us on WhatsApp" title="Chat on WhatsApp">
        <span class="fab fa-whatsapp"></span>
    </a>
    <?php endif; ?>

    <!-- Form result dialog -->
    <div class="lead-modal" id="leadModal" role="dialog" aria-modal="true" aria-labelledby="leadModalTitle" hidden
        data-success="<?= e($this->session->flashdata('lead_success')) ?>" data-error="<?= e($this->session->flashdata('lead_error')) ?>">
        <div class="lead-modal__overlay" data-close></div>
        <div class="lead-modal__box">
            <button type="button" class="lead-modal__x" data-close aria-label="Close">&times;</button>
            <div class="lead-modal__icon"><span class="fas fa-check"></span></div>
            <h3 id="leadModalTitle">Message Sent!</h3>
            <p></p>
            <button type="button" class="thm-btn lead-modal__ok" data-close>Okay</button>
        </div>
    </div>

    <script src="<?= base_url('assets/js/jquery-latest.js') ?>"></script>
    <script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/jarallax.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/jquery.ajaxchimp.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/jquery.appear.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/swiper.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/jquery.circle-progress.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/knob.js') ?>"></script>
    <script src="<?= base_url('assets/js/jquery.magnific-popup.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/jquery.validate.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/odometer.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/wNumb.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/wow.js') ?>"></script>
    <script src="<?= base_url('assets/js/isotope.js') ?>"></script>
    <script src="<?= base_url('assets/js/owl.carousel.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/jquery-ui.js') ?>"></script>
    <script src="<?= base_url('assets/js/jquery.circleType.js') ?>"></script>
    <script src="<?= base_url('assets/js/jquery.lettering.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/jquery.fittext.js') ?>"></script>
    <script src="<?= base_url('assets/js/jquery.nice-select.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/marquee.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/countdown.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/jquery-sidebar-content.js') ?>"></script>
    <script src="<?= base_url('assets/js/twentytwenty.js') ?>"></script>
    <script src="<?= base_url('assets/js/jquery.event.move.js') ?>"></script>
    <script src="<?= base_url('assets/js/aos.js') ?>"></script>
    <script src="<?= base_url('assets/js/gsap/gsap.js') ?>"></script>
    <script src="<?= base_url('assets/js/gsap/ScrollTrigger.js') ?>"></script>
    <script src="<?= base_url('assets/js/gsap/SplitText.js') ?>"></script>
    <script src="<?= base_url('assets/js/particles.js') ?>"></script>
    <?php if ($page === 'index'): ?><script src="<?= base_url('assets/js/app.js') ?>"></script><?php endif; ?>




    <!-- template js -->
    <script src="<?= base_url('assets/js/script.js') ?>"></script>
    <script src="<?= base_url('assets/js/forms.js') ?>"></script>
</body>

</html>