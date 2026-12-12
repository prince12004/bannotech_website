<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= e($meta['title']) ?></title>
    <!-- favicons Icons -->
    <link rel="apple-touch-icon" sizes="180x180" href="<?= media(setting('favicon')) ?>" />
    <link rel="icon" href="<?= media(setting('favicon')) ?>" />
    <link rel="manifest" href="<?= base_url('assets/images/favicons/site.webmanifest') ?>" />
    <meta name="description" content="<?= e($meta['description']) ?>" />
    <?php if (!empty($meta['keywords'])): ?>
    <meta name="keywords" content="<?= e($meta['keywords']) ?>" /><?php endif; ?>
    <meta property="og:title" content="<?= e($meta['title']) ?>" />
    <meta property="og:description" content="<?= e($meta['description']) ?>" />

    <!-- fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&amp;display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />

    <link
        href="https://fonts.googleapis.com/css2?family=Barlow:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap"
        rel="stylesheet">


    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/animate.min.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/custom-animate.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/swiper.min.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/font-awesome-all.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/jarallax.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/jquery.magnific-popup.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/odometer.min.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/flaticon.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/owl.carousel.min.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/owl.theme.default.min.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/nice-select.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/jquery-ui.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/twentytwenty.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/aos.css') ?>" />


    <link rel="stylesheet" href="<?= base_url('assets/css/module-css/slider.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/module-css/footer.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/module-css/banner.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/module-css/about.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/module-css/services.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/module-css/why-choose.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/module-css/process.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/module-css/sliding-text.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/module-css/project.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/module-css/counter.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/module-css/team.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/module-css/testimonial.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/module-css/contact.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/module-css/faq.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/module-css/blog.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/module-css/newsletter.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/module-css/page-header.css') ?>" />

    <!-- template styles -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/responsive.css') ?>" />
    <link rel="stylesheet"
        href="<?= base_url('assets/css/site.css').'?v='.filemtime(FCPATH.'assets/css/site.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/mobile.css').'?v='.filemtime(FCPATH.'assets/css/mobile.css') ?>" />
</head>

<body class="custom-cursor">

    <div class="custom-cursor__cursor"></div>
    <div class="custom-cursor__cursor-two"></div>

    <!--Start Preloader-->
    <div class="loader js-preloader">
        <div></div>
        <div></div>
        <div></div>
    </div>
    <!--End Preloader-->

    <div class="chat-icon"><button type="button" class="chat-toggler"><i class="fa fa-comment"></i></button></div>
    <!--Chat Popup-->
    <div id="chat-popup" class="chat-popup">
        <div class="popup-inner">
            <div class="close-chat"><i class="fa fa-times"></i></div>
            <div class="chat-form">
                <p>Please fill out the form below and we will get back to you as soon as possible.</p>
                <form action="<?= base_url('contact') ?>" method="post" class="js-lead-form" novalidate>
                    <?= lead_hidden('chat') ?>
                    <div class="form-group">
                        <input type="text" name="name" placeholder="Your Name" required>
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Your Email" required>
                    </div>
                    <div class="form-group">
                        <input type="tel" name="phone" placeholder="Phone Number *" required>
                    </div>
                    <div class="form-group">
                        <textarea name="message" placeholder="Your Text" required></textarea>
                    </div>
                    <div class="form-group message-btn">
                        <button type="submit" class="thm-btn"> Submit Now
                            <span class="fas fa-arrow-right"></span>
                        </button>
                    </div>
                    <div class="result"></div>
                </form>
            </div>
        </div>
    </div>



    <!-- Start sidebar widget content -->
    <div class="xs-sidebar-group info-group info-sidebar">
        <div class="xs-overlay xs-bg-black"></div>
        <div class="xs-sidebar-widget">
            <div class="sidebar-widget-container">
                <div class="widget-heading">
                    <a href="#" class="close-side-widget">X</a>
                </div>
                <div class="sidebar-textwidget">
                    <div class="sidebar-info-contents">
                        <div class="content-inner">
                            <div class="logo">
                                <a href="<?= base_url() ?>"><img src="<?= media(setting('logo')) ?>" width="220px"
                                        alt="<?= e(setting('site_name')) ?>" /></a>
                            </div>
                            <div class="content-box">
                                <h4>About Us</h4>
                                <div class="inner-text">
                                    <p><?= e(setting('sidebar_about')) ?></p>
                                </div>
                            </div>

                            <div class="form-inner">
                                <h4>Get a free quote</h4>
                                <form action="<?= base_url('contact') ?>" method="post" class="js-lead-form" novalidate>
                                    <?= lead_hidden('sidebar') ?>
                                    <div class="form-group">
                                        <input type="text" name="name" placeholder="Name" required="">
                                    </div>
                                    <div class="form-group">
                                        <input type="email" name="email" placeholder="Email" required="">
                                    </div>
                                    <div class="form-group">
                                        <input type="tel" name="phone" placeholder="Phone Number *" required>
                                    </div>
                                    <div class="form-group">
                                        <textarea name="message" placeholder="Message..." required=""></textarea>
                                    </div>
                                    <div class="form-group message-btn">
                                        <button class="thm-btn" data-text="Submit Now +" type="submit"
                                            data-loading-text="Please wait...">Submit Now
                                            <span class="fas fa-arrow-right"></span>
                                        </button>
                                    </div>
                                    <div class="result"></div>
                                </form>
                            </div>

                            <div class="sidebar-contact-info">
                                <h4>Contact Info</h4>
                                <ul class="list-unstyled">
                                    <li>
                                        <span class="icon-pin"></span><?= e(setting('address')) ?>
                                    </li>
                                    <li>
                                        <span class="icon-call"></span>
                                        <a href="<?= e(tel_href(setting('phone'))) ?>"><?= e(setting('phone')) ?></a>
                                    </li>
                                    <li>
                                        <span class="icon-email"></span>
                                        <a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a>
                                    </li>
                                </ul>
                            </div>
                            <div class="thm-social-link1">
                                <ul class="social-box list-unstyled">
                                    <?php foreach (array('social_facebook' => 'icon-facebook-app-symbol', 'social_twitter' => 'icon-twitter', 'social_linkedin' => 'icon-linkedin', 'social_instagram' => 'fab fa-instagram') as $key => $icon): if (setting($key) !== ''): ?>
                                    <li><a href="<?= safe_url(setting($key)) ?>" target="_blank" rel="noopener"><i
                                                class="<?= $icon ?>" aria-hidden="true"></i></a></li>
                                    <?php endif; endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End sidebar widget content -->


    <div class="page-wrapper">
        <header class="main-header">
            <div class="main-menu__top">
                <div class="main-menu__top-inner">
                    <ul class="list-unstyled main-menu__contact-list">
                        <li>
                            <div class="icon">
                                <i class="icon-email"></i>
                            </div>
                            <div class="text">
                                <p><a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a>
                                </p>
                            </div>
                        </li>
                        <li>
                            <div class="icon">
                                <i class="icon-pin"></i>
                            </div>
                            <div class="text">
                                <p><?= e(setting('address')) ?></p>
                            </div>
                        </li>
                    </ul>
                    <?php if (trim((string) setting('welcome_text')) !== ''): ?><p class="main-menu__top-welcome-text">
                        <?= e(setting('welcome_text')) ?></p><?php endif; ?>
                    <div class="main-menu__top-right">
                        <p class="main-menu__social-title">Follow Us On:</p>
                        <div class="main-menu__social">
                            <?php $this->load->view('home/partials/social'); ?>
                        </div>
                    </div>
                </div>
            </div>


            <nav class="main-menu">
                <div class="main-menu__wrapper">
                    <div class="main-menu__wrapper-inner">
                        <div class="main-menu__left">
                            <div class="main-menu__logo">
                                <a href="<?= base_url() ?>"><img src="<?= media(setting('logo')) ?>" width="220px"
                                        alt="<?= e(setting('site_name')) ?>"></a>
                            </div>
                        </div>
                        <div class="main-menu__main-menu-box">
                            <a href="#" class="mobile-nav__toggler"><i class="fa fa-bars"></i></a>
                            <ul class="main-menu__list">
                                <li class="<?= $page === 'index' ? 'current' : '' ?>"><a
                                        href="<?= base_url() ?>">Home</a></li>
                                <li class="<?= $page === 'about' ? 'current' : '' ?>"><a
                                        href="<?= base_url('about') ?>">About</a></li>
                                <li
                                    class="dropdown <?= in_array($page, array('services', 'service_details'), TRUE) ? 'current' : '' ?>">
                                    <a href="<?= base_url('services') ?>">Services</a>
                                    <ul class="shadow-box">
                                        <li><a href="<?= base_url('services') ?>">Services</a></li>
                                        <?php foreach ($nav_services as $item): ?>
                                        <li><a href="<?= service_url($item) ?>"><?= e($item->title) ?></a></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </li>
                                <li
                                    class="<?= in_array($page, array('projects', 'project_details'), TRUE) ? 'current' : '' ?>">
                                    <a href="<?= base_url('projects') ?>">Portfolio</a></li>
                                <li
                                    class="<?= in_array($page, array('blog', 'blog_details'), TRUE) ? 'current' : '' ?>">
                                    <a href="<?= base_url('blog') ?>">Blog</a></li>
                                <li class="<?= $page === 'contact' ? 'current' : '' ?>"><a
                                        href="<?= base_url('contact') ?>">Contact</a></li>
                            </ul>

                        </div>
                        <div class="main-menu__right">
                            <div class="main-menu__nav-sidebar-icon">
                                <a class="navSidebar-button" href="#">
                                    <span class="icon-dots-menu-one"></span>
                                    <span class="icon-dots-menu-two"></span>
                                    <span class="icon-dots-menu-three"></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
        </header>

        <div class="stricky-header stricked-menu main-menu">
            <div class="sticky-header__content"></div><!-- /.sticky-header__content -->
        </div><!-- /.stricky-header -->
