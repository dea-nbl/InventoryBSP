<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="content-wrapper">
  <div class="container-xxl container-p-y">
    <h4 class="fw-bold mb-3">Tambah Karyawan</h4>

    <div class="card">
      <div class="card-body">
        <form method="post" action="<?= base_url('karyawan/store') ?>">
          <?= csrf_field() ?>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Nomor Karyawan</label>
              <input type="text" name="nomorKaryawan" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Nama</label>
              <input type="text" name="karyawanName" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Jenis Kelamin</label>
              <select name="jenisKelamin" class="form-select" required>
                <option value="">-- Pilih --</option>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
              </select>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Jabatan</label>
              <input type="text" name="karyawanJabatan" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Lokasi</label>
              <select name="lokasiId" class="form-select" required>
                <option value="">-- Pilih Lokasi --</option>
                <?php foreach ($lokasi as $l): ?>
                  <option value="<?= $l['lokasiId'] ?>"><?= $l['lokasiName'] ?></option>
                <?php endforeach ?>
              </select>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Departemen</label>
              <select name="departemenId" class="form-select" required>
                <option value="">-- Pilih Departemen --</option>
                <?php foreach ($departemen as $d): ?>
                  <option value="<?= $d['departemenId'] ?>"><?= $d['departemenName'] ?></option>
                <?php endforeach ?>
              </select>
            </div>
          </div>

          <div class="mt-2">
            <button class="btn btn-primary">Simpan</button>
            <a href="<?= base_url('karyawan') ?>" class="btn btn-secondary">Batal</a>
          </div>
        </form>
      </div>
    </div>

  </div>
</div>

<?= $this->endSection() ?>
