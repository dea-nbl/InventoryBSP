<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="container-xxl container-p-y">
<h4 class="fw-bold mb-3">Tambah Lokasi</h4>

<form method="post" action="<?= base_url('lokasi/store') ?>">
<?= csrf_field() ?>
<div class="mb-3">
  <label>Nama Lokasi</label>
  <input type="text" name="lokasiName" class="form-control" required>
</div>

<div class="mb-3">
  <label>Parent Lokasi</label>
  <select name="lokasiParent" class="form-select">
    <option value="">- Tidak Ada -</option>
    <?php foreach($parent as $p): ?>
      <option value="<?= $p['lokasiId'] ?>"><?= $p['lokasiName'] ?></option>
    <?php endforeach ?>
  </select>
</div>

<button class="btn btn-primary">Simpan</button>
<a href="/lokasi" class="btn btn-secondary">Batal</a>
</form>
</div>

<?= $this->endSection() ?>
