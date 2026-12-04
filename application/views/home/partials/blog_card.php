<div class="blog-one__single">
    <div class="blog-one__img">
        <img src="<?= media($blog->image) ?>" alt="<?= e(trim($blog->blog_title)) ?>">
        <?php $labels = array_slice(array_filter(array_merge(array($blog->category_name), split_list($blog->tags, '/,/'))), 0, 2); ?>
        <?php if ($labels): ?><div class="blog-one__tags"><?php foreach ($labels as $l): ?><span><?= e($l) ?></span><?php endforeach; ?></div><?php endif; ?>
    </div>
    <div class="blog-one__content">
        <ul class="blog-one__meta list-unstyled">
            <li><a href="<?= base_url('blog_details/'.$blog->id) ?>"><span class="far fa-calendar-alt"></span> <?= nice_date($blog->publish_date) ?></a></li>
            <li><a href="<?= base_url('blog_details/'.$blog->id) ?>"><span class="fas fa-comments"></span> <?= (int) $blog->comment_count ?> Comments</a></li>
        </ul>
        <h3 class="blog-one__title"><a href="<?= base_url('blog_details/'.$blog->id) ?>"><?= e(trim($blog->blog_title)) ?></a></h3>
        <?php if (!empty($show_text)): ?><p class="blog-one__text"><?= summary($blog->excerpt ? e($blog->excerpt) : $blog->Blog_content, 135) ?></p><?php endif; ?>
        <div class="blog-one__btn-box"><a href="<?= base_url('blog_details/'.$blog->id) ?>" class="thm-btn">Read More <span class="fas fa-arrow-right"></span></a></div>
    </div>
</div>
