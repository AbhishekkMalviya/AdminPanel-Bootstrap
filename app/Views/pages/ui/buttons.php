<?= $this->extend('templates/app_template') ?>

<?= $this->section('title') ?>Buttons - UI Components<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title">Buttons</h4>
        <h6 class="card-subtitle mb-3">Various button styles and examples</h6>
        <!-- Button content from original ui-buttons.html -->
        <button type="button" class="btn btn-primary">Primary</button>
        <button type="button" class="btn btn-secondary">Secondary</button>
        <button type="button" class="btn btn-success">Success</button>
        <!-- Add more button examples -->
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>