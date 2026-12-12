<?php if (!empty($bloglist)): ?>
<section class="blog-one">
    <div class="blog-one__shape-1"></div>
    <div class="blog-one__shape-2"></div>
    <div class="blog-one__shape-3 float-bob">
        <img src="<?= base_url('assets/images/shapes/blog-one-shape-3.png') ?>" alt="blog-one-shape-3">
    </div>
    <div class="container">
        <div class="section-title text-center sec-title-animation animation-style1">
            <div class="section-title__tagline-box">
                <span class="section-title__tagline">Our Blogs</span>
            </div>
            <h2 class="section-title__title title-animation">Latest News & Articles From
                <br> The <span>Blog Posts</span>
            </h2>
        </div>
        <div class="row">
            <?php foreach ($bloglist as $key => $blog): ?>
            <?php if ($key === 0): ?>
            <div class="col-xl-6 wow fadeInLeft" data-wow-delay="100ms">
                <?php $this->load->view('home/partials/blog_card', array('blog' => $blog, 'show_text' => TRUE)); ?>
            </div>
            <div class="col-xl-6">
            <?php else: ?>
                <div class="blog-one__single-two wow fadeInUp" data-wow-delay="200ms">
                    <div class="blog-one__img-two">
                        <img src="<?= media($blog->image) ?>" alt="<?= e(trim($blog->blog_title)) ?>">
                        <?php if ($blog->category_name): ?><div class="blog-one__tags-two"><span><?= e($blog->category_name) ?></span></div><?php endif; ?>
                    </div>
                    <div class="blog-one__content-two">
                        <ul class="blog-one__meta-two list-unstyled">
                            <li><a href="<?= base_url('blog_details/'.$blog->id) ?>"><span class="far fa-calendar-alt"></span> <?= nice_date($blog->publish_date) ?></a></li>
                            <li><a href="<?= base_url('blog_details/'.$blog->id) ?>"><span class="fas fa-comments"></span> <?= (int) $blog->comment_count ?> Comments</a></li>
                        </ul>
                        <h3 class="blog-one__title-two"><a href="<?= base_url('blog_details/'.$blog->id) ?>"><?= e(trim($blog->blog_title)) ?></a></h3>
                        <p class="blog-one__text-two"><?= summary($blog->excerpt ? e($blog->excerpt) : $blog->Blog_content, 135) ?></p>
                        <div class="blog-one__btn-box-two"><a href="<?= base_url('blog_details/'.$blog->id) ?>" class="thm-btn">Read More <span class="fas fa-arrow-right"></span></a></div>
                    </div>
                </div>
            <?php endif; ?>
            <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>
