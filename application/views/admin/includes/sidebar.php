<?php
$segment = $this->uri->segment(2);
$current = $this->uri->segment(3);
if (in_array($segment, array('manage', 'create', 'edit'), TRUE)) {
    $active = $segment === 'create' ? 'create/'.$current : 'manage/'.$current;
} else {
    $aliases = array('inquiry' => 'inquiries', 'bloglist' => 'manage/blog', 'faqlist' => 'manage/faq', 'teamlist' => 'manage/team', 'project' => 'manage/projects',
        'addBlog' => 'create/blog', 'addFaq' => 'create/faq', 'addTeam' => 'create/team', 'addProject' => 'create/projects', 'contactus' => 'inquiries', 'blog_comments' => 'comments', 'meta' => 'manage/seo');
    $active = isset($aliases[$segment]) ? $aliases[$segment] : ($segment === 'settings' ? 'settings/'.($current ?: 'general') : (string) $segment);
}
if ($active === '') { $active = 'dashboard'; }
if (strpos($active, 'subadmin') === 0) { $active = 'subadmins'; }

$menu = array(
    array('Dashboard', 'ri-home-4-line', 'dashboard'),
    array('Contact Inquiries', 'ri-mail-line', 'inquiries'),
    array('Blog', 'ri-article-line', array('create/blog' => 'Add Blog', 'manage/blog' => 'Blog List', 'manage/blog_categories' => 'Categories', 'comments' => 'Comments')),
    array('Project', 'ri-global-line', array('create/projects' => 'Add Project', 'manage/projects' => 'Project List', 'manage/project_categories' => 'Categories')),
    array('Team', 'ri-team-line', array('create/team' => 'Add Team', 'manage/team' => 'Team List')),
    array('FAQ', 'ri-question-line', array('create/faq' => 'Add FAQ', 'manage/faq' => 'FAQ List')),
    array('Services', 'ri-service-line', array('create/services' => 'Add Service', 'manage/services' => 'Service List')),
    array('Pages', 'ri-pages-line', array('policy/privacy-policy' => 'Privacy Policy', 'policy/terms-of-service' => 'Terms of Service', 'manage/pages' => 'All Pages', 'manage/seo' => 'Meta Tags')),
    array('Website Content', 'ri-layout-masonry-line', array('settings/home' => 'Home Banner', 'settings/about' => 'About Section', 'settings/why' => 'Why Choose Us',
        'settings/sections' => 'Other Sections', 'manage/testimonials' => 'Testimonials', 'manage/counters' => 'Counters', 'manage/process' => 'Working Process',
        'manage/marquee' => 'Sliding Text', 'manage/tech' => 'Tech Stack')),
    array('Subscribers', 'ri-notification-line', 'subscribers'),
    array('Sub Admins', 'ri-admin-line', 'subadmins'),
    array('General Settings', 'ri-settings-3-line', 'settings/general'),
    array('Manage Profile', 'ri-user-settings-line', 'edit_profile'),
);

// show only what this account may open
foreach ($menu as $index => $item) {
    if (is_array($item[2])) {
        foreach (array_keys($item[2]) as $path) {
            if ( ! admin_url_allowed($admin, $path)) { unset($menu[$index][2][$path]); }
        }
        if ( ! $menu[$index][2]) { unset($menu[$index]); }
    } elseif ( ! admin_url_allowed($admin, $item[2])) {
        unset($menu[$index]);
    }
}
?>
<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
    <div class="close-btn" id="closeBtn"><i class="ri-close-line"></i></div>
    <div class="logo"><a class="logo_link" href="<?= base_url('admin/dashboard') ?>" title="Go to dashboard"><img src="<?= base_url('assets/admin/images/logo.png') ?>" width="190" alt="Banno Technologies - Dashboard"></a></div>
    <ul class="menu">
        <?php foreach ($menu as $item): list($label, $icon, $target) = $item; ?>
            <?php if (is_array($target)): $open = isset($target[$active]) || ($segment === 'edit' && $current === 'pages' && $label === 'Pages'); ?>
                <li class="menu-item dropdown <?= $open ? 'active open' : '' ?>">
                    <div class="menu-title">
                        <div class="menu-left"><i class="<?= $icon ?>"></i><span><?= e($label) ?></span></div>
                        <i class="ri-arrow-down-s-line arrow"></i>
                    </div>
                    <ul class="submenu">
                        <?php foreach ($target as $url => $text): ?>
                            <li><a class="<?= $url === $active ? 'active-link' : '' ?>" href="<?= base_url('admin/'.$url) ?>"><?= e($text) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </li>
            <?php else: ?>
                <li class="menu-item <?= $target === $active ? 'active' : '' ?>">
                    <a href="<?= base_url('admin/'.$target) ?>">
                        <div class="menu-left"><i class="<?= $icon ?>"></i><span><?= e($label) ?></span>
                            <?php if ($target === 'inquiries' && $new_inquiries): ?><em class="menu_badge"><?= (int) $new_inquiries ?></em><?php endif; ?>
                        </div>
                    </a>
                </li>
            <?php endif; ?>
        <?php endforeach; ?>
        <li class="menu-item">
            <form action="<?= base_url('admin_login/logout') ?>" method="post">
                <?= csrf_field() ?>
                <button type="submit" class="logout_btn"><span class="menu-left"><i class="ri-logout-box-r-line"></i><span>Logout</span></span></button>
            </form>
        </li>
    </ul>
</div>
