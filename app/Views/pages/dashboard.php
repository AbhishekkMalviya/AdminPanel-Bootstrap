<?= $this->extend('templates/app_template') ?>

<?= $this->section('title') ?>Modernize Admin Dashboard<?= $this->endSection() ?>

<?= $this->section('content') ?>
<!-- Row 1 -->
<div class="row">
  <div class="col-lg-8 d-flex align-items-strech">
    <div class="card w-100">
      <div class="card-body">
        <div class="d-sm-flex d-block align-items-center justify-content-between mb-9">
          <div class="mb-3 mb-sm-0">
            <h5 class="card-title fw-semibold">Sales Overview</h5>
          </div>
          <div>
            <select class="form-select">
              <option value="1">March 2025</option>
              <option value="2">April 2025</option>
              <option value="3">May 2025</option>
              <option value="4">June 2025</option>
            </select>
          </div>
        </div>
        <div id="chart"></div>
      </div>
    </div>
  </div>
  <!-- Other dashboard content -->
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// Dashboard specific scripts
</script>
<?= $this->endSection() ?>