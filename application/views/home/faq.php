<?php $this->load->view('home/partials/page_header', array('title' => 'Our Faq')); ?>
<section class="faq-page">
    <div class="container">
        <div class="row">

            <?php
            if (!empty($faqs)):

                $totalFaqs = count($faqs);
                $half = ceil($totalFaqs / 2);

                $leftFaqs  = array_slice($faqs, 0, $half);
                $rightFaqs = array_slice($faqs, $half);
            ?>

            <!-- Left Column -->
            <div class="col-xl-6">
                <div class="faq-page__single">
                    <div class="faq-one__left">
                        <div class="accrodion-grp" data-grp-name="faq-one-accrodion">
                            <?php foreach ($leftFaqs as $index => $faq): ?>
                            <div class="accrodion <?php echo ($index == 0) ? 'active' : ''; ?>">
                                <div class="accrodion-title">
                                    <h4>
                                        <?php echo html_escape($faq->question); ?>
                                    </h4>
                                </div>

                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>
                                            <?php echo nl2br(html_escape($faq->answer)); ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="col-xl-6">
                <div class="faq-page__single">
                    <div class="faq-one__left">

                        <div class="accrodion-grp" data-grp-name="faq-one-accrodion">
                            <?php foreach ($rightFaqs as $faq): ?>
                            <div class="accrodion">
                                <div class="accrodion-title">
                                    <h4>
                                        <?php echo html_escape($faq->question); ?>
                                    </h4>
                                </div>

                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>
                                            <?php echo nl2br(html_escape($faq->answer)); ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <?php else: ?>
            <div class="col-12">
                <p>No FAQs available.</p>
            </div>
            <?php endif; ?>

        </div>
    </div>
</section>
<?php $this->load->view('home/partials/newsletter'); ?>
