<?php $words = $this->Data_model->published('marquee_items'); if ($words): ?>
<section class="sliding-text-one">
    <div class="sliding-text-one__wrap">
        <ul class="sliding-text-one__list list-unstyled marquee_mode-1">
<?php foreach ($words as $word): ?>
            <li>
                <h2 data-hover="<?= e($word->title) ?>" class="sliding-text-one__title"><?= e($word->title) ?></h2>
                <span class="icon-star"></span>
            </li>
<?php endforeach; ?>
        </ul>
    </div>
</section>
<?php endif; ?>
