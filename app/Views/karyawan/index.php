<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="container-xxl container-p-y">
<h4 class="fw-bold mb-3">Data Karyawan</h4>

<a href="<?= base_url('karyawan/create') ?>" class="btn btn-primary mb-3">
  <i class="bx bx-plus"></i> Tambah Karyawan
</a>

<table class="table table-bordered" id="tableKaryawan">
  <thead>
    <tr>
      <th>No</th>
      <th>Nomor Karyawan</th>
      <th>Nama</th>
      <th>Jenis Kelamin</th>
      <th>Jabatan</th>
      <th>Lokasi</th>
      <th>Departemen</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody></tbody>
</table>
</div>

<script>
fetch("<?= site_url('karyawan/list') ?>")
.then(res => res.json())
.then(data => {

  let tbody = document.querySelector('#tableKaryawan tbody');
  tbody.innerHTML = '';

  if (data.length === 0) {
    tbody.innerHTML = `
      <tr>
        <td colspan="8" class="text-center">Data kosong</td>
      </tr>`;
    return;
  }

  data.forEach((row, i) => {
    tbody.innerHTML += `
      <tr>
        <td>${i+1}</td>
        <td>${row.nomorKaryawan}</td>
        <td>${row.karyawanName}</td>
        <td>${row.jenisKelamin}</td>
        <td>${row.karyawanJabatan}</td>
        <td>${row.lokasiName ?? '-'}</td>
        <td>${row.departemenName ?? '-'}</td>
        <td>
          <a href="<?= base_url('karyawan/edit') ?>/${row.karyawanId}" class="btn btn-sm btn-warning">Edit</a>
          <a href="<?= base_url('karyawan/delete') ?>/${row.karyawanId}"
             onclick="return confirm('Hapus karyawan ini?')"
             class="btn btn-sm btn-danger">Hapus</a>
        </td>
      </tr>`;
  });
})
.catch(err => {
  console.error(err);
});
</script>

<?= $this->endSection() ?>
