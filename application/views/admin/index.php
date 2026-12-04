<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php include 'includes/css.php' ?>
<div class="dashboard">
  <?php include 'includes/sidebar.php' ?>
  <div class="main">
    <?php include 'includes/header.php' ?>
    <div class="content">
      <?php foreach (array('success' => 'fa-check-circle', 'error' => 'fa-times-circle') as $type => $icon): ?>
        <?php if ($this->session->flashdata($type)): ?>
          <div class="toast_msg <?= $type ?>_msg" role="status"><i class="fa <?= $icon ?>"></i> <?= e($this->session->flashdata($type)) ?></div>
        <?php endif; ?>
      <?php endforeach; ?>
      <?php include $page_name.'.php'; ?>
    </div>
  </div>
</div>
<?php include 'includes/js.php' ?>
