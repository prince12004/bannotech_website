<div class="banno_header">
    <div class="banno_header_left"><h2>Contact Inquiries</h2></div>
    <a class="banno_add_btn" href="<?= base_url('admin/inquiries_export') ?>">Export CSV</a>
</div>
<div class="status_tabs">
    <a class="tab_link <?= $status === '' ? 'current' : '' ?>" href="<?= base_url('admin/inquiries') ?>">All (<?= array_sum($counts) ?>)</a>
    <?php foreach ($statuses as $key => $label): ?>
        <a class="tab_link <?= $status === $key ? 'current' : '' ?>" href="<?= base_url('admin/inquiries?status='.$key) ?>"><?= e($label) ?> (<?= (int) $counts[$key] ?>)</a>
    <?php endforeach; ?>
</div>
<div class="banno_card">
    <div class="table_wrap">
        <table>
            <thead><tr><th>S.No</th><th>Name</th><th>Email</th><th>Phone</th><th>Subject</th><th>Message</th><th>Form</th><th>Status</th><th>Date</th><th>Action</th></tr></thead>
            <tbody id="tableBody">
            <?php foreach ($enquiries as $i => $row): ?>
                <tr class="data_row <?= $row->is_read ? '' : 'unread' ?>">
                    <td><?= $i + 1 ?></td>
                    <td class="col_name"><?= e($row->name) ?></td>
                    <td><a href="mailto:<?= e($row->email) ?>"><?= e($row->email) ?></a></td>
                    <td><?= $row->phone !== '' ? '<a href="'.e(tel_href($row->phone)).'">'.e($row->phone).'</a>' : '—' ?></td>
                    <td><?= e($row->subject) ?></td>
                    <td><?= summary(e($row->message), 60) ?></td>
                    <td><?= e(ucfirst($row->source)) ?></td>
                    <td><span class="pill pill_<?= e($row->inquiry_status) ?>"><?= e($statuses[$row->inquiry_status]) ?></span></td>
                    <td><?= nice_date($row->created_at, 'd M Y h:i A') ?></td>
                    <td class="actions">
                        <a class="icon_btn edit" title="View details" href="<?= base_url('admin/inquiry/'.$row->id) ?>"><i class="fa-solid fa-eye"></i></a>
                        <form method="post" action="<?= base_url('admin/inquiry_delete/'.$row->id) ?>" data-confirm="Are you sure you want to delete this inquiry?">
                            <?= csrf_field() ?><button type="submit" class="icon_btn delete" title="Delete"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if ( ! $enquiries): ?><tr><td colspan="10">No inquiries found.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php include 'includes/pagination.php'; ?>
</div>
