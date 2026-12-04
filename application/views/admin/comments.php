<div class="banno_header"><div class="banno_header_left"><h2>Blog Comments</h2></div></div>
<div class="banno_card">
    <div class="table_wrap">
        <table>
            <thead><tr><th>S.No</th><th>Blog</th><th>Name</th><th>Email</th><th>Comment</th><th>Date</th><th>Status</th><th>Action</th></tr></thead>
            <tbody id="tableBody">
            <?php foreach ($comments as $i => $row): ?>
                <tr class="data_row">
                    <td><?= $i + 1 ?></td><td><?= e($row->title) ?></td><td><?= e($row->name) ?></td><td><?= e($row->email) ?></td><td><?= nl2br(e($row->message)) ?></td>
                    <td><?= nice_date($row->create_at, 'd M Y h:i A') ?></td>
                    <td><form method="post" action="<?= base_url('admin/comment_toggle/'.$row->id) ?>"><?= csrf_field() ?>
                        <button type="submit" class="pill <?= $row->is_approved ? 'pill_resolved' : 'pill_in_progress' ?>" title="Click to <?= $row->is_approved ? 'hide' : 'approve' ?>"><?= $row->is_approved ? 'Visible' : 'Hidden' ?></button></form></td>
                    <td class="actions"><form method="post" action="<?= base_url('admin/comment_delete/'.$row->id) ?>" data-confirm="Are you sure you want to delete this comment?"><?= csrf_field() ?>
                        <button type="submit" class="icon_btn delete" title="Delete"><i class="fa-solid fa-trash"></i></button></form></td>
                </tr>
            <?php endforeach; ?>
            <?php if ( ! $comments): ?><tr><td colspan="8">No comments found.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php include 'includes/pagination.php'; ?>
</div>
