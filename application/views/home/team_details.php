<?php $this->load->view('home/partials/page_header', array('title' => 'Team Details', 'parent' => array('Team Members', 'team'))); ?>
<section class="team-details">
    <div class="container">
        <div class="team-details__top">
            <div class="row">
                <div class="col-xl-5 col-lg-5">
                    <div class="team-details__top-left">
                        <div class="team-details__img-1">
                            <img src="<?= media($team->image) ?>" alt="<?= htmlspecialchars($team->name); ?>">
                        </div>
                    </div>
                </div>
                <div class="col-xl-7 col-lg-7">
                    <div class="team-details__top-right">
                        <div class="team-details__client-box">
                            <h3 class="team-details__client-name">
                                <?= htmlspecialchars($team->name); ?>
                            </h3>
                            <span class="team-details__client-sub-title">
                                <?= htmlspecialchars($team->role); ?>
                            </span>
                            <div class="team-details__social">
                                <?php foreach (array('linkedin' => 'icon-linkedin', 'facebook' => 'icon-facebook-app-symbol', 'twitter' => 'icon-twitter-1', 'pinterest' => 'icon-pinterest', 'instagram' => 'fab fa-instagram') as $network => $icon): ?>
                                    <?php if (!empty($team->$network)): ?>
                                    <a href="<?= safe_url($team->$network) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= ucfirst($network) ?>"><i class="<?= $icon ?>"></i></a>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                            <p class="team-details__client-text">
                                <?= nl2br(htmlspecialchars($team->description)); ?>
                            </p>
                        </div>
                        <!-- Practice Area -->
                        <div class="team-details__practice-area">
                            <h4 class="team-details__practice-area-title">
                                Skills
                            </h4>
                            <div class="team-details__practice-area-list-box">
                                <?php
                                $skills = split_list($team->skills, '/,/');
                                $skillChunks = $skills ? array_chunk($skills, (int) ceil(count($skills) / 2)) : array();
                                ?>
                                <?php foreach ($skillChunks as $index => $chunk) : ?>
                                <ul
                                    class="list-unstyled team-details__practice-area-list <?= $index == 1 ? 'team-details__practice-area-list--two' : ''; ?>">
                                    <?php foreach ($chunk as $skill) : ?>
                                    <li>
                                        <div class="icon"></div>
                                        <div class="text">
                                            <p>
                                                <?= htmlspecialchars($skill); ?>
                                            </p>
                                        </div>
                                    </li>
                                    <?php endforeach; ?>
                                </ul>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php $this->load->view('home/partials/newsletter'); ?>
