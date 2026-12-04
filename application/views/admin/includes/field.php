<?php
/* Renders one form field. Expects: $name, $field, $value, $error, $choices, $suggest */
$type = $field['type'];
$required = (isset($field['rules']) && strpos($field['rules'], 'required') !== FALSE) || ! empty($field['required']);
?>
<?php if ( ! empty($field['section'])): ?><div class="banno_col_12"><h3 class="form_section"><?= e($field['section']) ?></h3></div><?php endif; ?>
<div class="banno_col_<?= isset($field['col']) ? (int) $field['col'] : 12 ?> banno_group">
    <?php if ($type === 'checkbox'): ?>
        <label class="check_line"><input type="checkbox" name="<?= $name ?>" value="1" <?= $value ? 'checked' : '' ?>> <?= e($field['label']) ?></label>
    <?php else: ?>
        <label for="f_<?= $name ?>"><?= e($field['label']) ?> <?php if ($required): ?><small>*</small><?php endif; ?></label>
        <?php if ($type === 'textarea' || $type === 'editor'): ?>
            <textarea id="f_<?= $name ?>" name="<?= $name ?>" class="banno_textarea <?= $type === 'editor' ? 'rich_editor' : '' ?>"><?= e($value) ?></textarea>
        <?php elseif ($type === 'select'): ?>
            <select id="f_<?= $name ?>" name="<?= $name ?>" class="banno_input">
                <option value=""><?= e(isset($field['empty']) ? $field['empty'] : 'Select '.$field['label']) ?></option>
                <?php foreach ($choices as $key => $text): ?><option value="<?= e($key) ?>" <?= (string) $value === (string) $key ? 'selected' : '' ?>><?= e($text) ?></option><?php endforeach; ?>
            </select>
        <?php elseif ($type === 'image'): ?>
            <input id="f_<?= $name ?>" type="file" name="<?= $name ?>" class="banno_input image_input" accept=".jpg,.jpeg,.png,.webp,.gif">
            <div class="image_preview">
                <img <?= $value ? 'src="'.media($value).'"' : 'hidden' ?> alt="Preview">
                <?php if ($value && empty($field['required']) && empty($field['no_remove'])): ?><label class="check_line"><input type="checkbox" name="remove_<?= $name ?>" value="1"> Remove image</label><?php endif; ?>
            </div>
            <small class="help_text">JPG, PNG, WEBP or GIF, up to 5 MB.</small>
        <?php else: ?>
            <?php $input = array('number' => 'number', 'email' => 'email', 'url' => 'url', 'datetime' => 'datetime-local'); ?>
            <?php if ($type === 'datetime' && $value) { $value = date('Y-m-d\TH:i', strtotime($value)); } ?>
            <input id="f_<?= $name ?>" type="<?= isset($input[$type]) ? $input[$type] : 'text' ?>" name="<?= $name ?>" class="banno_input" value="<?= e($value) ?>"
                <?= ! empty($suggest) ? 'list="list_'.$name.'"' : '' ?> <?= $type === 'slug' ? 'placeholder="Leave empty to create automatically"' : '' ?>>
            <?php if ( ! empty($suggest)): ?><datalist id="list_<?= $name ?>"><?php foreach ($suggest as $s): ?><option value="<?= e($s) ?>"><?php endforeach; ?></datalist><?php endif; ?>
        <?php endif; ?>
    <?php endif; ?>
    <?php if ( ! empty($field['help'])): ?><small class="help_text"><?= e($field['help']) ?></small><?php endif; ?>
    <?php if ($error): ?><small class="errorText"><?= e($error) ?></small><?php endif; ?>
</div>
