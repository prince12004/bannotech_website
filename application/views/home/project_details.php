<?php $this->load->view('home/partials/page_header', array('title' => $project->title, 'parent' => array('Portfolio', 'projects'))); ?>
<?php $is_app = $project->project_type === 'App'; ?>
<section class="pdetail">
    <div class="container">
        <div class="pdetail__grid">
            <div class="pdetail__main">
                <div class="pdetail__image"><img src="<?= media($project->image) ?>" alt="<?= e($project->title) ?>"></div>
                <div class="pdetail__content">
                    <h2 class="pdetail__title"><?= e($project->title) ?></h2>
                    <p class="pdetail__lead"><?= nl2br(e($project->description)) ?></p>
                    <?php if ($project->details): ?><div class="rich-content"><?= clean_html($project->details) ?></div><?php endif; ?>
                </div>
            </div>
            <aside class="pdetail__side">
                <div class="pdetail__facts">
                    <h3>Project Details</h3>
                    <dl>
                        <div><dt>Type</dt><dd><?= $is_app ? 'Mobile App' : 'Website' ?></dd></div>
                        <?php if ($project->category_name): ?><div><dt>Category</dt><dd><?= e($project->category_name) ?></dd></div><?php endif; ?>
                        <?php if ($project->client_name): ?><div><dt>Client</dt><dd><?= e($project->client_name) ?></dd></div><?php endif; ?>
                        <?php if ($project->website_url): ?><div><dt>Website</dt><dd><a href="<?= safe_url($project->website_url) ?>" target="_blank" rel="noopener"><?= e(preg_replace('#^www\.#', '', (string) parse_url($project->website_url, PHP_URL_HOST))) ?></a></dd></div><?php endif; ?>
                    </dl>
                    <?php if ($project->technologies): ?><h4>Technologies</h4><ul class="tech-chips"><?php foreach (split_list($project->technologies, '/,/') as $chip): ?><li><?= e($chip) ?></li><?php endforeach; ?></ul><?php endif; ?>
                    <?php if ($is_app && $project->app_url): ?><a class="thm-btn" href="<?= safe_url($project->app_url) ?>" target="_blank" rel="noopener">Get it on Play Store <span class="fas fa-arrow-right"></span></a><?php endif; ?>
                    <?php if ($project->website_url): ?><a class="thm-btn" href="<?= safe_url($project->website_url) ?>" target="_blank" rel="noopener">Visit Website <span class="fas fa-arrow-right"></span></a><?php endif; ?>
                </div>
                <div class="pdetail__cta">
                    <h3>Have a similar project?</h3>
                    <p>Tell us what you need and we will get back to you.</p>
                    <a class="thm-btn" href="<?= base_url('contact') ?>">Contact Us <span class="fas fa-arrow-right"></span></a>
                </div>
            </aside>
        </div>
        <?php if (!empty($related)): ?>
        <div class="pdetail__related">
            <h2 class="pdetail__related-title">More Projects</h2>
            <div class="pgrid">
                <?php foreach ($related as $item): ?>
                    <?php $this->load->view('home/partials/project_card', array('project' => $item)); ?>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>
<?php $this->load->view('home/partials/newsletter'); ?>
