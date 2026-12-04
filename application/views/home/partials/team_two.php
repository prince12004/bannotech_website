<?php if (!empty($team)): ?>
<section class="team-two">
    <div class="team-two__shape-1">
        <img src="<?= base_url('assets/images/shapes/team-two-shape-1.png') ?>" alt="team-two-shape-1"
            class="rotate-me">
    </div>
    <div class="container">
        <div class="section-title text-center sec-title-animation animation-style1">
            <div class="section-title__tagline-box">
                <span class="section-title__tagline">Our Expert Team</span>
            </div>
            <h2 class="section-title__title title-animation">See Our Skilled Expert <span>Team</span>
            </h2>
        </div>
        <?php if (count($team) <= 4): ?>
        <div class="team-grid">
            <?php foreach ($team as $member): ?>
                <?php $this->load->view('home/partials/team_card', array('member' => $member)); ?>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="team-two__carousel owl-theme owl-carousel">
            <?php foreach ($team as $member): ?>
            <div class="item">
                <div class="team-two__single">
                    <div class="team-two__img-box">
                        <div class="team-two__img">
                            <img src="<?= media($member->image) ?>" alt="<?= e($member->name) ?>">
                        </div>
                    </div>
                    <div class="team-two__content-inner">
                        <div class="team-two__content">
                            <h3 class="team-two__title"><a href="<?= base_url('team_details/'.$member->id) ?>"><?= e($member->name) ?></a></h3>
                            <p class="team-two__sub-title"><?= e($member->role) ?></p>
                        </div>
                        <?php $networks = array('facebook' => 'icon-facebook-app-symbol', 'pinterest' => 'icon-pinterest', 'twitter' => 'icon-twitter-1', 'instagram' => 'fab fa-instagram', 'linkedin' => 'icon-linkedin'); ?>
                        <?php if ($member->facebook || $member->pinterest || $member->twitter || $member->instagram || $member->linkedin): ?>
                        <div class="team-two__arrow-and-social">
                            <div class="team-two__arrow"><span class="icon-share"></span></div>
                            <ul class="team-two__social list-unstyled">
                                <?php foreach ($networks as $network => $icon): if (!empty($member->$network)): ?>
                                <li><a href="<?= safe_url($member->$network) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= ucfirst($network) ?>"><span class="<?= $icon ?>"></span></a></li>
                                <?php endif; endforeach; ?>
                            </ul>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
<?php endforeach; ?>

        </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>
