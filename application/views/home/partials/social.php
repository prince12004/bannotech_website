<?php foreach (array('social_linkedin' => array('fa-brands fa-linkedin-in', 'LinkedIn'), 'social_instagram' => array('fab fa-instagram', 'Instagram'), 'social_facebook' => array('fab fa-facebook', 'Facebook'), 'social_twitter' => array('fab fa-twitter', 'Twitter')) as $key => $info): if (setting($key) !== ''): ?>
<a href="<?= safe_url(setting($key)) ?>" target="_blank" rel="noopener" aria-label="<?= $info[1] ?>"><i class="<?= $info[0] ?>"></i></a>
<?php endif; endforeach; ?>
