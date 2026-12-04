<?php $this->load->view('home/partials/page_header', array('title' => $content->title)); ?>
<section class="cms-page">
    <div class="container">
        <div class="rich-content"><?= clean_html($content->content) ?></div>
        <p class="cms-page__updated">Last updated: <?= nice_date($content->updated_at) ?></p>
    </div>
</section>
