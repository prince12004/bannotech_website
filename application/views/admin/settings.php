<?php $posted = $this->input->method() === 'post'; ?>
<div class="banno_header"><div class="banno_header_left"><h2>Website Settings — <?= e($groups[$group]['title']) ?></h2></div></div>
<div class="status_tabs">
    <?php foreach ($groups as $key => $g): ?><a class="tab_link <?= $key === $group ? 'current' : '' ?>" href="<?= base_url('admin/settings/'.$key) ?>"><?= e($g['title']) ?></a><?php endforeach; ?>
</div>
<div class="banno_card">
    <div class="banno_body">
        <?php if ($errors): ?><div class="form_alert">Please correct the errors below.</div><?php endif; ?>
        <form action="<?= base_url('admin/settings/'.$group) ?>" method="post" enctype="multipart/form-data" novalidate>
            <?= csrf_field() ?>
            <div class="banno_row">
                <?php foreach ($groups[$group]['fields'] as $name => $field):
                    $stored = isset($values[$name]) ? $values[$name] : '';
                    if ($field['type'] === 'image') { $value = $stored; $field['no_remove'] = TRUE; }
                    elseif ($field['type'] === 'checkbox') { $value = $posted ? (bool) $this->input->post($name) : $stored === '1'; }
                    else { $value = $posted ? (string) $this->input->post($name) : $stored; }
                    $error = isset($errors[$name]) ? $errors[$name] : '';
                    $choices = $suggest = array();
                    include 'includes/field.php';
                endforeach; ?>
            </div>
            <button type="submit" class="banno_btn">Save Settings</button>
        </form>
    </div>
</div>
