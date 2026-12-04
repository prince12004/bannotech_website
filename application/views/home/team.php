<?php $this->load->view('home/partials/page_header', array('title' => 'Team Members')); ?>
<section class="team-page">
            <div class="container">
                <div class="row justify-content-center">
                    <!-- Team Two Single Start -->

                    <?php if (!empty($team)) : ?>
                    <?php foreach ($team as $member) : ?>
                    <div class="col-xl-3 col-lg-6 col-md-6">
                        <?php $this->load->view('home/partials/team_card', array('member' => $member)); ?>
                    </div>
                    <?php endforeach; ?>
                    <?php else : ?>
                    <div class="col-12"><p>No team members found.</p></div>
                    <?php endif; ?>
                    <!-- Team Two Single End -->
                </div>
            </div>
        </section>
<?php $this->load->view('home/partials/newsletter'); ?>
