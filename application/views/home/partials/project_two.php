<?php if (!empty($projects)): ?>
<!--Project Two Start -->
<section class="project-two">
    <div class="project-two__shape-1 rotate-me">
        <img src="<?= base_url('assets/images/shapes/project-two-shape-1.png') ?>" alt="">
    </div>
    <div class="container">
        <div class="section-title text-center sec-title-animation animation-style1">
            <div class="section-title__tagline-box"><span class="section-title__tagline">Latest Project</span></div>
            <h2 class="section-title__title title-animation">Your Roadmap to Success with <br>Trusted <span>projects</span></h2>
        </div>
        <div class="pgrid">
            <?php foreach ($projects as $project): ?>
                <?php $this->load->view('home/partials/project_card', array('project' => $project)); ?>
            <?php endforeach; ?>
        </div>
        <div class="pgrid__more"><a class="thm-btn" href="<?= base_url('projects') ?>">View All Projects <span class="fas fa-arrow-right"></span></a></div>
    </div>
</section>
<!--Project Two End -->
<?php endif; ?>
