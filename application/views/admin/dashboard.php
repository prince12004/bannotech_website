<div class="welcome">
    <div>
        <h1>Welcome <?= e($admin->name) ?></h1>
        <?php if ($show_inquiries): ?><p>You have <span><?= (int) $new_inquiries ?> unread <?= $new_inquiries == 1 ? 'inquiry' : 'inquiries' ?></span>.</p>
        <?php else: ?><p>Use the menu to manage your sections.</p><?php endif; ?>
    </div>
    <div class="date-box"><i class="ri-calendar-line"></i> Today (<?= date('d M Y') ?>)</div>
</div>

<div class="stat_grid">
    <?php foreach ($stats as $stat): ?>
        <a class="stat_card" href="<?= base_url($stat[3]) ?>"><i class="<?= $stat[2] ?>"></i><div><h3><?= (int) $stat[1] ?></h3><p><?= e($stat[0]) ?></p></div></a>
    <?php endforeach; ?>
</div>

<?php if ($show_inquiries): ?>
<div class="status_tabs">
    <?php foreach ($statuses as $key => $label): ?>
        <a class="pill pill_<?= $key ?>" href="<?= base_url('admin/inquiries?status='.$key) ?>"><?= e($label) ?>: <?= (int) $counts[$key] ?></a>
    <?php endforeach; ?>
</div>

<div class="banno_header"><div class="banno_header_left"><h2>Recent Inquiries</h2></div><a class="banno_add_btn" href="<?= base_url('admin/inquiries') ?>">View all</a></div>
<div class="banno_card">
    <div class="table_wrap">
        <table>
            <thead><tr><th>Name</th><th>Email</th><th>Subject</th><th>Status</th><th>Date</th><th>Action</th></tr></thead>
            <tbody>
            <?php foreach ($recent as $row): ?>
                <tr class="<?= $row->is_read ? '' : 'unread' ?>">
                    <td class="col_name"><?= e($row->name) ?></td><td><?= e($row->email) ?></td><td><?= e($row->subject) ?></td>
                    <td><span class="pill pill_<?= e($row->inquiry_status) ?>"><?= e($statuses[$row->inquiry_status]) ?></span></td>
                    <td><?= nice_date($row->created_at, 'd M Y h:i A') ?></td>
                    <td><a class="btn_small" href="<?= base_url('admin/inquiry/'.$row->id) ?>">View</a></td>
                </tr>
            <?php endforeach; ?>
            <?php if ( ! $recent): ?><tr><td colspan="6">No inquiries yet.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>
