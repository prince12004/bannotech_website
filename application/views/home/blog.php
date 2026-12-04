<?php $this->load->view('home/partials/page_header', array('title' => 'Blog')); ?>
<!--Blog Page Start-->
<section class="blog-page">
    <div class="container">
        <?php if ($filter['category'] !== '' || $filter['tag'] !== '' || $filter['q'] !== ''): ?>
            <p class="filter-note">Showing filtered posts<?= $filter['tag'] !== '' ? ' tagged “'.e($filter['tag']).'”' : '' ?><?= $filter['category'] !== '' ? ' in this category' : '' ?>. <a href="<?= base_url('blog') ?>">Show all posts</a></p>
        <?php endif; ?>
        <div class="row">
            <?php foreach ($bloglist as $blog): ?>
            <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInLeft" data-wow-delay="100ms">
                <?php $this->load->view('home/partials/blog_card', array('blog' => $blog, 'show_text' => FALSE)); ?>
            </div>
            <?php endforeach; ?>
            <?php if (!$bloglist): ?><div class="col-12"><p class="text-center">No blog posts found.</p></div><?php endif; ?>
        </div>
        <?php if ($pages > 1): ?>
        <nav class="site-pagination" aria-label="Blog pages">
            <?php for ($i = 1; $i <= $pages; $i++): ?>
                <a class="<?= $i === $current ? 'current' : '' ?>" href="<?= e(base_url('blog').'?'.http_build_query(array_filter($filter) + array('p' => $i))) ?>"><?= $i ?></a>
            <?php endfor; ?>
        </nav>
        <?php endif; ?>
    </div>
</section>
<!--Blog Page End-->
<?php $this->load->view('home/partials/newsletter'); ?>
