<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="container-xxl container-p-y">
<h4 class="fw-bold mb-3">Data Departemen</h4>

<a href="<?= base_url('departemen/create') ?>" class="btn btn-primary mb-3">
  <i class="bx bx-plus"></i> Tambah Departemen
</a>

<table class="table table-bordered" id="tableDepartemen">
  <thead>
    <tr>
      <th>No</th>
      <th>Nama Departemen</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody></tbody>
</table>
</div>

<script>
fetch("<?= base_url('departemen/list') ?>")
.then(res => res.json())
.then(data => {
  let tbody = document.querySelector('#tableDepartemen tbody');
  data.forEach((row, i) => {
    tbody.innerHTML += `
      <tr>
        <td>${i+1}</td>
        <td>${row.departemenName}</td>
        <td>
          <a href="/departemen/edit/${row.departemenId}" class="btn btn-sm btn-warning">Edit</a>
          <a href="/departemen/delete/${row.departemenId}" onclick="return confirm('Hapus departemen ini?')" class="btn btn-sm btn-danger">Hapus</a>
        </td>
      </tr>`;
  });
});
</script>

<?= $this->endSection() ?>
