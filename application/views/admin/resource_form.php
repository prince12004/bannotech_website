<?php $posted = $this->input->method() === 'post'; ?>
<div class="banno_header">
    <div class="banno_header_left"><h2><?= $row ? 'Edit' : 'Add New' ?> <?= e($res['singular']) ?><?= $res['key'] === 'seo' ? ' — '.e($row->page_name) : ($res['key'] === 'pages' && $row ? ' — '.e($row->title) : '') ?></h2></div>
    <a href="<?= base_url('admin/manage/'.$res['key']) ?>" class="banno_add_btn">View <?= e($res['title']) ?></a>
</div>
<div class="banno_card">
    <div class="banno_body">
        <?php if ($errors): ?><div class="form_alert">Please correct the errors below.</div><?php endif; ?>
        <form action="<?= base_url('admin/save/'.$res['key'].($row ? '/'.$row->id : '')) ?>" method="post" enctype="multipart/form-data" novalidate>
            <?= csrf_field() ?>
            <div class="banno_row">
                <?php foreach ($res['fields'] as $name => $field):
                    $stored = $row && isset($row->$name) ? $row->$name : (isset($field['default']) && ! $row ? $field['default'] : '');
                    if ($field['type'] === 'image') { $value = $row ? $row->$name : ''; }
                    elseif ($field['type'] === 'checkbox') { $value = $posted ? (bool) $this->input->post($name) : $stored; }
                    else { $value = $posted ? (string) $this->input->post($name) : $stored; }
                    $error = isset($errors[$name]) ? $errors[$name] : '';
                    $choices = isset($options[$name]) ? $options[$name] : array();
                    $suggest = isset($suggestions[$name]) ? $suggestions[$name] : array();
                    include 'includes/field.php';
                endforeach; ?>
            </div>
            <button type="submit" class="banno_btn"><?= $row ? 'Update' : 'Add' ?> <?= e($res['singular']) ?></button>
        </form>
    </div>
</div>
