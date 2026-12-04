<div class="banno_header">
    <div class="banno_header_left"><h2><?= e($res['title']) ?></h2></div>
    <?php if (empty($res['no_create'])): ?>
        <a href="<?= base_url('admin/create/'.$res['key']) ?>" class="banno_add_btn">+ Add New <?= e($res['singular']) ?></a>
    <?php endif; ?>
</div>
<div class="banno_card">
    <div class="table_wrap">
        <table>
            <thead><tr><th>S.No</th><?php foreach ($res['columns'] as $label): ?><th><?= e($label) ?></th><?php endforeach; ?><th>Action</th></tr></thead>
            <tbody id="tableBody">
            <?php foreach ($rows as $i => $row): ?>
                <tr class="data_row">
                    <td><?= $i + 1 ?></td>
                    <?php foreach ($res['columns'] as $column => $label): $value = $row->$column; ?>
                        <td>
                        <?php if ($column === 'is_published'): ?>
                            <form method="post" action="<?= base_url('admin/toggle/'.$res['key'].'/'.$row->id) ?>">
                                <?= csrf_field() ?>
                                <button type="submit" class="pill <?= $value ? 'pill_resolved' : 'pill_closed' ?>" title="Click to <?= $value ? 'unpublish' : 'publish' ?>"><?= $value ? 'Published' : 'Unpublished' ?></button>
                            </form>
                        <?php elseif (isset($res['fields'][$column]) && $res['fields'][$column]['type'] === 'image'): ?>
                            <?php if ($value): ?><img src="<?= media($value) ?>" alt=""><?php else: ?>—<?php endif; ?>
                        <?php elseif (isset($lookups[$column])): ?>
                            <?= isset($lookups[$column][$value]) ? e($lookups[$column][$value]) : e(isset($res['fields'][$column]['empty']) ? $res['fields'][$column]['empty'] : '—') ?>
                        <?php elseif ($column === 'publish_date' || $column === 'updated_at'): ?>
                            <?= nice_date($value, 'd M Y h:i A') ?><?php if ($column === 'publish_date' && strtotime($value) > time()): ?> <span class="pill pill_in_progress">Scheduled</span><?php endif; ?>
                        <?php else: ?>
                            <?= $value === NULL || $value === '' ? '—' : summary(e($value), 80) ?>
                        <?php endif; ?>
                        </td>
                    <?php endforeach; ?>
                    <td class="actions">
                        <?php if ( ! empty($res['view_url']) && ! empty($row->is_published)): ?>
                            <a class="icon_btn" target="_blank" title="View on website" href="<?= base_url(str_replace(array('{id}', '{slug}'), array($row->id, isset($row->slug) ? $row->slug : ''), $res['view_url'])) ?>"><i class="fa-solid fa-eye"></i></a>
                        <?php endif; ?>
                        <a class="icon_btn edit" title="Edit" href="<?= base_url('admin/edit/'.$res['key'].'/'.$row->id) ?>"><i class="fa-solid fa-pen"></i></a>
                        <?php if (empty($res['no_delete']) && ! (isset($res['protected_slugs']) && in_array($row->slug, $res['protected_slugs'], TRUE))): ?>
                            <form method="post" action="<?= base_url('admin/delete/'.$res['key'].'/'.$row->id) ?>" data-confirm="Are you sure you want to delete this <?= e($res['singular']) ?>?">
                                <?= csrf_field() ?>
                                <button type="submit" class="icon_btn delete" title="Delete"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if ( ! $rows): ?><tr><td colspan="<?= count($res['columns']) + 2 ?>">Nothing here yet.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php include 'includes/pagination.php'; ?>
</div>
