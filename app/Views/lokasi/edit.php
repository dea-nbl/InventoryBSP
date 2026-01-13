<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="container-xxl container-p-y">
<h4 class="fw-bold mb-3">Edit Lokasi</h4>

<form method="post" action="<?= base_url('lokasi/update') ?>">
<?= csrf_field() ?>
<input type="hidden" name="lokasiId" value="<?= $data['lokasiId'] ?>">

<div class="mb-3">
  <label>Nama Lokasi</label>
  <input type="text" name="lokasiName" class="form-control" value="<?= $data['lokasiName'] ?>" required>
</div>

<div class="mb-3">
  <label>Parent Lokasi</label>
  <select name="lokasiParent" class="form-select">
    <option value="">- Tidak Ada -</option>
    <?php foreach($parent as $p): ?>
      <?php if($p['lokasiId'] != $data['lokasiId']): ?>
        <option value="<?= $p['lokasiId'] ?>" <?= $data['lokasiParent']==$p['lokasiId']?'selected':'' ?>>
          <?= $p['lokasiName'] ?>
        </option>
      <?php endif ?>
    <?php endforeach ?>
  </select>
</div>

<button class="btn btn-primary">Update</button>
<a href="<?= base_url('lokasi') ?>" class="btn btn-secondary">Batal</a>
</form>
</div>

<?= $this->endSection() ?>
