<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="content-wrapper">
  <div class="container-xxl flex-grow-1">
    <h4 class="fw-bold mb-3">Edit Karyawan</h4>

    <div class="card">
      <div class="card-body">
        <form method="post" action="<?= base_url('karyawan/update') ?>">
          <?= csrf_field() ?>
          <input type="hidden" name="karyawanId" value="<?= $data['karyawanId'] ?>">

          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Nomor Karyawan</label>
              <input type="text" name="nomorKaryawan" class="form-control"
                     value="<?= $data['nomorKaryawan'] ?>" required>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Nama</label>
              <input type="text" name="karyawanName" class="form-control"
                    value="<?= $data['karyawanName'] ?>" required>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Jenis Kelamin</label>
              <select name="jenisKelamin" class="form-select" required>
                <option value="Laki-laki" <?= $data['jenisKelamin']=='Laki-laki'?'selected':'' ?>>Laki-laki</option>
                <option value="Perempuan" <?= $data['jenisKelamin']=='Perempuan'?'selected':'' ?>>Perempuan</option>
              </select>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Jabatan</label>
              <input type="text" name="karyawanJabatan" class="form-control"
                     value="<?= $data['karyawanJabatan'] ?>" required>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Lokasi</label>
              <select name="lokasiId" class="form-select" required>
                <?php foreach ($lokasi as $l): ?>
                  <option value="<?= $l['lokasiId'] ?>" <?= $data['lokasiId']==$l['lokasiId']?'selected':'' ?>>
                    <?= $l['lokasiName'] ?>
                  </option>
                <?php endforeach ?>
              </select>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Departemen</label>
              <select name="departemenId" class="form-select" required>
                <?php foreach ($departemen as $d): ?>
                  <option value="<?= $d['departemenId'] ?>" <?= $data['departemenId']==$d['departemenId']?'selected':'' ?>>
                    <?= $d['departemenName'] ?>
                  </option>
                <?php endforeach ?>
              </select>
            </div>
          </div>

          <div class="mt-2">
            <button class="btn btn-primary">Update</button>
            <a href="<?= base_url('karyawan') ?>" class="btn btn-secondary">Batal</a>
          </div>
        </form>
      </div>
    </div>

  </div>
</div>

<?= $this->endSection() ?>
