<?php
$posted = $this->input->method() === 'post';
$value = function ($name) use ($posted, $row) { return $posted ? (string) $this->input->post($name) : ($row ? (string) $row->$name : ''); };
$chosen = $posted ? (array) $this->input->post('permissions') : explode(',', $row ? (string) $row->permissions : '');
$active = $posted ? (bool) $this->input->post('status') : ( ! $row || $row->status);
$error = function ($name) use ($errors) { return isset($errors[$name]) ? '<small class="errorText">'.e($errors[$name]).'</small>' : ''; };
?>
<div class="banno_header">
    <div class="banno_header_left"><h2><?= $row ? 'Edit' : 'Add New' ?> Sub Admin</h2></div>
    <a class="banno_add_btn" href="<?= base_url('admin/subadmins') ?>">View Sub Admins</a>
</div>
<div class="banno_card">
    <div class="banno_body">
        <?php if ($errors): ?><div class="form_alert">Please correct the errors below.</div><?php endif; ?>
        <form action="<?= base_url('admin/subadmin_save'.($row ? '/'.$row->id : '')) ?>" method="post" enctype="multipart/form-data" novalidate>
            <?= csrf_field() ?>
            <div class="banno_row">
                <div class="banno_col_6 banno_group">
                    <label for="sa_name">Name <small>*</small></label>
                    <input id="sa_name" type="text" name="name" class="banno_input" maxlength="100" value="<?= e($value('name')) ?>">
                    <?= $error('name') ?>
                </div>
                <div class="banno_col_6 banno_group">
                    <label for="sa_email">Email <small>*</small></label>
                    <input id="sa_email" type="email" name="email" class="banno_input" maxlength="255" autocomplete="off" value="<?= e($value('email')) ?>">
                    <?= $error('email') ?>
                </div>
                <div class="banno_col_6 banno_group">
                    <label for="sa_password"><?= $row ? 'New Password' : 'Password <small>*</small>' ?></label>
                    <input id="sa_password" type="password" name="password" class="banno_input" maxlength="72" autocomplete="new-password">
                    <small class="help_text"><?= $row ? 'Leave empty to keep the current password.' : 'At least 8 characters, with letters and numbers.' ?></small>
                    <?= $error('password') ?>
                </div>
                <div class="banno_col_6 banno_group">
                    <label for="sa_confirm">Confirm Password</label>
                    <input id="sa_confirm" type="password" name="confirm_password" class="banno_input" maxlength="72" autocomplete="new-password">
                    <?= $error('confirm_password') ?>
                </div>
                <div class="banno_col_12 banno_group">
                    <label for="sa_image">Photo</label>
                    <input id="sa_image" type="file" name="image" class="banno_input image_input" accept=".jpg,.jpeg,.png,.webp,.gif">
                    <div class="image_preview"><img <?= $row && $row->image ? 'src="'.media($row->image).'"' : 'hidden' ?> alt="Preview"></div>
                    <?= $error('image') ?>
                </div>
                <div class="banno_col_12"><h3 class="form_section">Sections this person can open</h3></div>
                <div class="banno_col_12 permission_grid">
                    <?php foreach (admin_permissions() as $key => $permission): ?>
                        <label class="permission_card">
                            <input type="checkbox" name="permissions[]" value="<?= $key ?>" <?= in_array($key, $chosen, TRUE) ? 'checked' : '' ?>>
                            <span><strong><?= e($permission[0]) ?></strong><small><?= e($permission[1]) ?></small></span>
                        </label>
                    <?php endforeach; ?>
                </div>
                <div class="banno_col_12 banno_group">
                    <label class="check_line"><input type="checkbox" name="status" value="1" <?= $active ? 'checked' : '' ?>> Account is active (can sign in)</label>
                </div>
            </div>
            <button type="submit" class="banno_btn"><?= $row ? 'Update' : 'Add' ?> Sub Admin</button>
        </form>
    </div>
</div>
