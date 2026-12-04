<div class="banno_header"><div class="banno_header_left"><h2>Newsletter Subscribers</h2></div><a class="banno_add_btn" href="<?= base_url('admin/subscribers_export') ?>">Export CSV</a></div>
<div class="banno_card">
    <div class="table_wrap">
        <table>
            <thead><tr><th>S.No</th><th>Email</th><th>Subscribed On</th><th>Action</th></tr></thead>
            <tbody id="tableBody">
            <?php foreach ($subscribers as $i => $row): ?>
                <tr class="data_row"><td><?= $i + 1 ?></td><td><?= e($row->email) ?></td><td><?= nice_date($row->created_at, 'd M Y h:i A') ?></td>
                    <td class="actions"><form method="post" action="<?= base_url('admin/subscriber_delete/'.$row->id) ?>" data-confirm="Remove this subscriber?"><?= csrf_field() ?>
                        <button type="submit" class="icon_btn delete" title="Remove"><i class="fa-solid fa-trash"></i></button></form></td></tr>
            <?php endforeach; ?>
            <?php if ( ! $subscribers): ?><tr><td colspan="4">No subscribers yet.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php include 'includes/pagination.php'; ?>
</div>
