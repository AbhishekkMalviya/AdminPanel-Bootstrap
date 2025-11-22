<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $title ?? 'Modernize Admin' ?></title>
  <link rel="shortcut icon" type="image/png" href="<?= base_url('assets/images/logos/favicon.png') ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/css/styles.min.css') ?>" />
</head>
<body>
  <!-- Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">
    
    <?= $this->include('layouts/topstrip') ?>
    
    <!-- Sidebar Start -->
    <?= $this->include('layouts/sidebar') ?>
    <!-- Sidebar End -->
    
    <!-- Main wrapper -->
    <div class="body-wrapper">
      <!-- Header Start -->
      <?= $this->include('layouts/header') ?>
      <!-- Header End -->
      
      <div class="body-wrapper-inner">
        <div class="container-fluid">
          <?= $this->renderSection('content') ?>
        </div>
      </div>
    </div>
  </div>
  
  <?= $this->include('layouts/footer') ?>
</body>
</html>