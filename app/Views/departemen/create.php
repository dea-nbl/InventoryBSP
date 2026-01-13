<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="container-xxl container-p-y">
<h4 class="fw-bold mb-3">Tambah Departemen</h4>

<form method="post" action="<?= base_url('departemen/store') ?>">
<?= csrf_field() ?>
<div class="mb-3">
  <label>Nama Departemen</label>
  <input type="text" name="departemenName" class="form-control" required>
</div>

<button class="btn btn-primary">Simpan</button>
<a href="/departemen" class="btn btn-secondary">Batal</a>
</form>
</div>

<?= $this->endSection() ?>
