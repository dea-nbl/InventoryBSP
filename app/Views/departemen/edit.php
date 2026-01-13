<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="container-xxl container-p-y">
<h4 class="fw-bold mb-3">Edit Departemen</h4>

<form method="post" action="<?= base_url('departemen/update') ?>">
<?= csrf_field() ?>
<input type="hidden" name="departemenId" value="<?= $departemen['departemenId'] ?>">

<div class="mb-3">
  <label>Nama Departemen</label>
  <input type="text" name="departemenName" class="form-control" value="<?= $departemen['departemenName'] ?>" required>
</div>

<button class="btn btn-primary">Update</button>
<a href="<?= base_url('departemen') ?>" class="btn btn-secondary">Batal</a>
</form>
</div>

<?= $this->endSection() ?>
