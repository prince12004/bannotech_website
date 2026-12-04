<!-- TOPBAR -->
<div class="topbar">
    <div class="top-left">
        <div class="menu-btn" id="menuBtn"><i class="ri-menu-line"></i></div>
        <div class="search-box">
            <i class="ri-search-line"></i>
            <input type="search" id="searchData" placeholder="Search this list..." aria-label="Search this list">
        </div>
    </div>
    <div class="top-right">
        <a class="top-link" href="<?= base_url() ?>" target="_blank" title="View website"><i class="ri-external-link-line"></i></a>
        <?php if (admin_can($admin, 'inquiries')): ?>
        <a class="notification" href="<?= base_url('admin/inquiries?status=new') ?>" title="<?= (int) $new_inquiries ?> unread inquiries">
            <i class="ri-notification-3-line"></i>
            <?php if ($new_inquiries): ?><span class="badge_count"><?= (int) $new_inquiries ?></span><?php endif; ?>
        </a>
        <?php endif; ?>
        <a class="profile" href="<?= base_url('admin/edit_profile') ?>">
            <?php if ( ! empty($admin->image)): ?><img src="<?= media($admin->image) ?>" alt="<?= e($admin->name) ?>"><?php else: ?><i class="ri-user-3-line"></i><?php endif; ?>
        </a>
    </div>
</div>
