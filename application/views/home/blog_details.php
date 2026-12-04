<?php $this->load->view('home/partials/page_header', array('title' => 'Blog Details', 'parent' => array('Blog', 'blog'))); ?>
<?php $url = base_url('blog_details/'.$blog->id); $old = $this->session->flashdata('old'); $post_tags = split_list($blog->tags, '/,/'); ?>
<!--Blog Details Start -->
<section class="blog-details">
    <div class="container">
        <div class="row">
            <div class="col-xl-8 col-lg-7">
                <div class="blog-details__left">
                    <div class="blog-details__img">
                        <img src="<?= media($blog->image) ?>" alt="<?= e(trim($blog->blog_title)) ?>">
                        <div class="blog-details__date"><p><?= nice_date($blog->publish_date, 'd') ?><br><?= nice_date($blog->publish_date, 'F') ?></p></div>
                    </div>
                    <div class="blog-details__content">
                        <div class="blog-details__user-and-meta">
                            <div class="blog-details__user"><p><span class="fas fa-user"></span>By <?= e($blog->author ?: 'Admin') ?></p></div>
                            <ul class="blog-details__meta list-unstyled">
                                <li><a href="#comments"><span class="fas fa-comments"></span>Comments (<?= count($comments) ?>)</a></li>
                                <li><span class="fas fa-clock"></span> <?= reading_time($blog->Blog_content) ?> Min Read</li>
                            </ul>
                        </div>
                        <h3 class="blog-details__title"><?= e(trim($blog->blog_title)) ?></h3>
                        <div class="blog-details__text-1 rich-content"><?= clean_html($blog->Blog_content) ?></div>
                        <?php if (setting('author_quote') !== ''): ?>
                        <div class="blog-details__author-box">
                            <h4 class="blog-details__author-text">"<?= e(setting('author_quote')) ?>"</h4>
                            <p class="blog-details__author-name">— <?= e(setting('author_name')) ?></p>
                        </div>
                        <?php endif; ?>
                        <div class="blog-details__tag-and-share">
                            <div class="blog-details__tag">
                                <?php if ($post_tags): ?>
                                <h3 class="blog-details__tag-title">Tags :</h3>
                                <ul class="blog-details__tag-list list-unstyled">
                                    <?php foreach ($post_tags as $tag): ?><li><a href="<?= base_url('blog').'?tag='.rawurlencode($tag) ?>"><?= e($tag) ?></a></li><?php endforeach; ?>
                                </ul>
                                <?php endif; ?>
                            </div>
                            <div class="blog-details__share-box">
                                <h3 class="blog-details__share-title">Share :</h3>
                                <div class="blog-details__share">
                                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?= rawurlencode($url) ?>" target="_blank" rel="noopener" aria-label="Share on Facebook"><span class="icon-facebook-app-symbol"></span></a>
                                    <a href="https://twitter.com/intent/tweet?url=<?= rawurlencode($url) ?>&amp;text=<?= rawurlencode($blog->blog_title) ?>" target="_blank" rel="noopener" aria-label="Share on X"><span class="icon-twitter-1"></span></a>
                                    <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= rawurlencode($url) ?>" target="_blank" rel="noopener" aria-label="Share on LinkedIn"><span class="icon-linkedin"></span></a>
                                    <a href="https://pinterest.com/pin/create/button/?url=<?= rawurlencode($url) ?>" target="_blank" rel="noopener" aria-label="Share on Pinterest"><span class="icon-pinterest"></span></a>
                                </div>
                            </div>
                        </div>
                        <div class="comment-one" id="comments">
                            <?php foreach ($comments as $comment): ?>
                            <div class="comment-one__single">
                                <div class="comment-one__content">
                                    <h3><?= e($comment->name) ?></h3>
                                    <span><?= nice_date($comment->create_at, 'd F Y \a\t h:i a') ?></span>
                                    <p><?= nl2br(e($comment->message)) ?></p>
                                    <div class="comment-one__btn-box"><a href="#comment-form" class="thm-btn">Reply <span class="fas fa-arrow-right"></span></a></div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            <?php if (!$comments): ?>
                            <div class="comment-one__single"><div class="comment-one__content"><h3>No Comments Yet</h3><p>Be the first person to comment on this article.</p></div></div>
                            <?php endif; ?>
                        </div>
                        <div class="comment-form" id="comment-form">
                            <h3 class="comment-form__title">Leave A Reply</h3>
                            <p class="comment-form__text">By using this form you agree to the storage of your message as described in our <a href="<?= base_url('privacy-policy') ?>">Privacy Policy</a>.</p>
                            <?php if ($this->session->flashdata('success')): ?><div class="alert alert-success"><?= e($this->session->flashdata('success')) ?></div><?php endif; ?>
                            <?php if ($this->session->flashdata('error')): ?><div class="alert alert-danger"><?= e($this->session->flashdata('error')) ?></div><?php endif; ?>
                            <form action="<?= base_url('welcome/addBlogComment') ?>" class="comment-one__form" method="post">
                                <?= csrf_field() ?>
                                <input type="hidden" name="blog_id" value="<?= (int) $blog->id ?>">
                                <input type="text" name="website" value="" tabindex="-1" autocomplete="off" aria-hidden="true" class="hp-field">
                                <div class="row">
                                    <div class="col-xl-6"><div class="comment-form__input-box"><input type="text" placeholder="Your Name" name="name" maxlength="100" required value="<?= e($old['name'] ?? '') ?>"></div></div>
                                    <div class="col-xl-6"><div class="comment-form__input-box"><input type="email" placeholder="Your Email" name="email" maxlength="100" required value="<?= e($old['email'] ?? '') ?>"></div></div>
                                </div>
                                <div class="row">
                                    <div class="col-xl-12">
                                        <div class="comment-form__input-box text-message-box"><textarea name="message" placeholder="Write your message" maxlength="2000" required><?= e($old['message'] ?? '') ?></textarea></div>
                                        <div class="comment-form__btn-box"><button type="submit" class="thm-btn comment-form__btn">submit now <span class="fas fa-arrow-right"></span></button></div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!--Start Sidebar-->
            <div class="col-xl-4 col-lg-5">
                <div class="sidebar">
                    <?php if ($categories): ?>
                    <div class="sidebar__single sidebar__category wow fadeInUp" data-wow-delay=".1s">
                        <h3 class="sidebar__title">Categories</h3>
                        <ul class="sidebar__category-list list-unstyled">
                            <?php foreach ($categories as $c): ?>
                            <li class="<?= $c->slug === $blog->category_slug ? 'active' : '' ?>"><a href="<?= base_url('blog').'?category='.rawurlencode($c->slug) ?>"><?= e($c->name) ?> <span>(<?= (int) $c->total ?>)</span></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                    <div class="sidebar__single sidebar__post wow fadeInUp" data-wow-delay=".1s">
                        <h3 class="sidebar__title">Recent Post</h3>
                        <ul class="sidebar__post-list list-unstyled">
                            <?php foreach ($recentBlogs as $recent): ?>
                            <li>
                                <div class="sidebar__post-image"><img src="<?= media($recent->image) ?>" alt="<?= e($recent->blog_title) ?>"></div>
                                <div class="sidebar__post-content">
                                    <p class="sidebar__post-date"><span class="icon-calendar"></span> <?= nice_date($recent->publish_date) ?></p>
                                    <h3 class="sidebar__post-title"><a href="<?= base_url('blog_details/'.$recent->id) ?>"><?= e($recent->blog_title) ?></a></h3>
                                </div>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php if ($tags): ?>
                    <div class="sidebar__single sidebar__tags wow fadeInUp" data-wow-delay=".1s">
                        <h3 class="sidebar__title">Tags Cloud</h3>
                        <ul class="sidebar__tags-list clearfix list-unstyled">
                            <?php foreach ($tags as $tag): ?><li><a href="<?= base_url('blog').'?tag='.rawurlencode($tag) ?>"><?= e($tag) ?></a></li><?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <!--End Sidebar-->
        </div>
    </div>
</section>
<?php $this->load->view('home/partials/newsletter'); ?>
