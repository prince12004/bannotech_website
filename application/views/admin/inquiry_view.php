<div class="banno_header">
    <div class="banno_header_left"><h2>Inquiry #<?= (int) $enquiry->id ?></h2></div>
    <a class="banno_add_btn" href="<?= base_url('admin/inquiries') ?>">Back to list</a>
</div>
<div class="detail_grid">
    <div class="banno_card">
        <dl class="detail_list">
            <dt>Name</dt><dd><?= e($enquiry->name) ?></dd>
            <dt>Email</dt><dd><a href="mailto:<?= e($enquiry->email) ?>?subject=<?= rawurlencode('Re: '.$enquiry->subject) ?>"><?= e($enquiry->email) ?></a></dd>
            <dt>Phone</dt><dd><?= $enquiry->phone !== '' ? '<a href="'.e(tel_href($enquiry->phone)).'">'.e($enquiry->phone).'</a>' : '—' ?></dd>
            <dt>Subject</dt><dd><?= e($enquiry->subject) ?></dd>
            <dt>Message</dt><dd><?= nl2br(e($enquiry->message)) ?></dd>
            <dt>Submitted</dt><dd><?= nice_date($enquiry->created_at, 'd M Y h:i A') ?></dd>
            <dt>Form</dt><dd><?= e(ucfirst($enquiry->source)) ?></dd>
            <dt>IP Address</dt><dd><?= e($enquiry->ip_address ?: '—') ?></dd>
            <dt>Status</dt><dd><span class="pill pill_<?= e($enquiry->inquiry_status) ?>"><?= e($statuses[$enquiry->inquiry_status]) ?></span></dd>
        </dl>
    </div>
    <div class="banno_card">
        <form method="post" action="<?= base_url('admin/inquiry_update/'.$enquiry->id) ?>">
            <?= csrf_field() ?>
            <div class="banno_group"><label for="inquiry_status">Update Status</label>
                <select class="banno_input" id="inquiry_status" name="inquiry_status">
                    <?php foreach ($statuses as $key => $label): ?><option value="<?= $key ?>" <?= $enquiry->inquiry_status === $key ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="banno_group"><label for="note">Follow-up Note</label><textarea class="banno_textarea" id="note" name="note" maxlength="2000" placeholder="e.g. Called the client, sending a quotation"></textarea></div>
            <button type="submit" class="banno_btn">Save</button>
        </form>
        <div class="inline_actions">
            <form method="post" action="<?= base_url('admin/inquiry_unread/'.$enquiry->id) ?>"><?= csrf_field() ?><button type="submit" class="btn_small">Mark as unread</button></form>
            <form method="post" action="<?= base_url('admin/inquiry_delete/'.$enquiry->id) ?>" data-confirm="Are you sure you want to delete this inquiry?"><?= csrf_field() ?><button type="submit" class="btn_small danger">Delete inquiry</button></form>
        </div>
        <h3 class="form_section">History</h3>
        <ul class="history">
            <?php foreach ($history as $h): ?>
                <li><strong><?= e($statuses[$h->new_status]) ?></strong> · <?= e($h->admin_name ?: 'Admin') ?> · <?= nice_date($h->created_at, 'd M Y h:i A') ?>
                    <?php if ($h->note !== ''): ?><p><?= nl2br(e($h->note)) ?></p><?php endif; ?></li>
            <?php endforeach; ?>
            <?php if ( ! $history): ?><li>No updates yet.</li><?php endif; ?>
        </ul>
    </div>
</div>
