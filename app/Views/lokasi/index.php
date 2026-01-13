<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="container-xxl container-p-y">
<h4 class="fw-bold mb-3">Data Master Lokasi</h4>

<a href="<?= base_url('lokasi/create') ?>" class="btn btn-primary mb-3">
  <i class="bx bx-plus"></i> Tambah Lokasi
</a>

<table class="table table-bordered" id="tableLokasi">
  <thead>
    <tr>
      <th>No</th>
      <th>Nama Lokasi</th>
      <th>Parent Lokasi</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody></tbody>
</table>
</div>

<script>
fetch("<?= base_url('lokasi/list') ?>")
.then(res => res.json())
.then(data => {
  let tbody = document.querySelector('#tableLokasi tbody');
  data.forEach((row, i) => {
    tbody.innerHTML += `
      <tr>
        <td>${i+1}</td>
        <td>${row.lokasiName}</td>
        <td>${row.parentName ?? '-'}</td>
        <td>
          <a href="/lokasi/edit/${row.lokasiId}" class="btn btn-sm btn-warning">Edit</a>
          <a href="/lokasi/delete/${row.lokasiId}" onclick="return confirm('Hapus lokasi ini?')" class="btn btn-sm btn-danger">Hapus</a>
        </td>
      </tr>`;
  });
});
</script>

<?= $this->endSection() ?>
