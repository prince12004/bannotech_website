<?php
/* One project card, shared by the home page, portfolio and related projects. Expects: $project */
$url = base_url('project_details/'.$project->id);
$is_app = $project->project_type === 'App';
?>
<article class="pcard">
    <a class="pcard__media" href="<?= $url ?>" aria-label="View <?= e($project->title) ?>">
        <img src="<?= media($project->image) ?>" alt="<?= e($project->title) ?>" loading="lazy">
        <span class="pcard__type"><?= $is_app ? 'Mobile App' : 'Website' ?></span>
    </a>
    <div class="pcard__body">
        <p class="pcard__category"><?= e($project->category_name ?: 'Project') ?></p>
        <h3 class="pcard__title"><a href="<?= $url ?>"><?= e($project->title) ?></a></h3>
        <p class="pcard__text"><?= e($project->description) ?></p>
        <div class="pcard__actions">
            <a class="pcard__btn" href="<?= $url ?>">View Details <span class="fas fa-arrow-right"></span></a>
            <?php if ($is_app && $project->app_url): ?>
            <a class="pcard__link" href="<?= safe_url($project->app_url) ?>" target="_blank" rel="noopener"><span class="fab fa-google-play"></span> Play Store</a>
            <?php elseif ($project->website_url): ?>
            <a class="pcard__link" href="<?= safe_url($project->website_url) ?>" target="_blank" rel="noopener"><span class="fas fa-external-link-alt"></span> Visit Website</a>
            <?php endif; ?>
        </div>
    </div>
</article>
