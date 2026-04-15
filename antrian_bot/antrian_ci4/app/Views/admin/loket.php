<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-shop"></i> Manajemen Loket</h5>
                <button type="button" class="btn btn-primary btn-sm" onclick="editLoket(0)">
                    <i class="bi bi-plus-circle"></i> Tambah Loket
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Lokasi</th>
                                <th>Nomor Loket</th>
                                <th>Jenis Layanan</th>
                                <th>Petugas</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($loket as $l): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $l['nama_lokasi'] ?? '-' ?></td>
                                    <td>Loket <?= $l['nomor_loket'] ?></td>
                                    <td><?= $l['jenis_layanan'] ?></td>
                                    <td>
                                        <?php
                                        $petugas = array_filter($petugas, fn($p) => $p['id'] == $l['petugas_id']);
                                        echo !empty($petugas) ? reset($petugas)['nama'] : '-';
                                        ?>
                                    </td>
                                    <td>
                                        <?php if ($l['aktif']): ?>
                                            <span class="badge bg-success">Aktif</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Nonaktif</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="editLoket(<?= $l['id'] ?>)">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="hapusLoket(<?= $l['id'] ?>)">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Loket -->
<div class="modal fade" id="loketModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="<?= base_url('admin/loketSimpan') ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="id" id="loket_id">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="loketModalTitle">Tambah Loket</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="lokasi_id" class="form-label">Lokasi</label>
                        <select class="form-select" name="lokasi_id" id="lokasi_id" required>
                            <option value="">-- Pilih Lokasi --</option>
                            <?php foreach ($lokasi as $lok): ?>
                                <option value="<?= $lok['id'] ?>"><?= $lok['nama'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="nomor_loket" class="form-label">Nomor Loket</label>
                        <input type="number" class="form-control" name="nomor_loket" id="nomor_loket" required>
                    </div>
                    <div class="mb-3">
                        <label for="jenis_layanan" class="form-label">Jenis Layanan</label>
                        <input type="text" class="form-control" name="jenis_layanan" id="jenis_layanan" required>
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" name="status" id="status">
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function editLoket(id) {
    if (id == 0) {
        // Tambah baru
        $('#loketModalTitle').text('Tambah Loket');
        $('#loket_id').val('');
        $('#lokasi_id').val('');
        $('#nomor_loket').val('');
        $('#jenis_layanan').val('');
        $('#status').val('aktif');
    } else {
        // Edit existing
        $('#loketModalTitle').text('Edit Loket');
        // Load data via AJAX (simplified, you might want to add AJAX call here)
        $('#loket_id').val(id);
    }
    $('#loketModal').modal('show');
}

function hapusLoket(id) {
    if (confirm('Apakah Anda yakin ingin menghapus loket ini?')) {
        window.location.href = '<?= base_url('admin/loketHapus') ?>/' + id;
    }
}
</script>
<?= $this->endSection() ?>
