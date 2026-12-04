<div class="banno_header">
    <div class="banno_header_left"><h2>Sub Admins</h2></div>
    <a class="banno_add_btn" href="<?= base_url('admin/subadmin_form') ?>">+ Add New Sub Admin</a>
</div>
<div class="banno_card">
    <div class="table_wrap">
        <table>
            <thead><tr><th>S.No</th><th>Name</th><th>Email</th><th>Access</th><th>Last Login</th><th>Status</th><th>Action</th></tr></thead>
            <tbody id="tableBody">
            <?php $all = admin_permissions(); ?>
            <?php foreach ($rows as $i => $row): ?>
                <tr class="data_row">
                    <td><?= $i + 1 ?></td>
                    <td><?= e($row->name) ?></td>
                    <td><?= e($row->email) ?></td>
                    <td class="access_list">
                        <?php $mine = array_intersect_key($all, array_flip(explode(',', (string) $row->permissions))); ?>
                        <?php foreach ($mine as $permission): ?><span class="pill pill_new"><?= e($permission[0]) ?></span> <?php endforeach; ?>
                        <?php if ( ! $mine): ?>Dashboard and profile only<?php endif; ?>
                    </td>
                    <td><?= $row->last_login ? nice_date($row->last_login, 'd M Y h:i A') : 'Never' ?></td>
                    <td>
                        <form method="post" action="<?= base_url('admin/subadmin_toggle/'.$row->id) ?>">
                            <?= csrf_field() ?>
                            <button type="submit" class="pill <?= $row->status ? 'pill_resolved' : 'pill_closed' ?>" title="Click to <?= $row->status ? 'disable' : 'enable' ?>"><?= $row->status ? 'Active' : 'Disabled' ?></button>
                        </form>
                    </td>
                    <td class="actions">
                        <a class="icon_btn edit" title="Edit" href="<?= base_url('admin/subadmin_form/'.$row->id) ?>"><i class="fa-solid fa-pen"></i></a>
                        <form method="post" action="<?= base_url('admin/subadmin_delete/'.$row->id) ?>" data-confirm="Are you sure you want to delete this sub admin?">
                            <?= csrf_field() ?><button type="submit" class="icon_btn delete" title="Delete"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if ( ! $rows): ?><tr><td colspan="7">No sub admins yet.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php include 'includes/pagination.php'; ?>
</div>
