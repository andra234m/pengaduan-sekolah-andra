<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="bi bi-gear"></i> Pilih Loket</h4>
            </div>
            <div class="card-body">
                <p class="text-muted">Pilih loket yang akan Anda operasikan hari ini:</p>

                <div class="row">
                    <?php foreach ($loket as $l): ?>
                        <div class="col-md-6 mb-3">
                            <div class="card border-primary">
                                <div class="card-body">
                                    <h5 class="card-title">Loket <?= $l['nomor_loket'] ?></h5>
                                    <p class="card-text">
                                        <strong>Lokasi:</strong> <?= $l['nama_lokasi'] ?><br>
                                        <strong>Layanan:</strong> <?= $l['jenis_layanan'] ?><br>
                                        <strong>Status:</strong>
                                        <?php if ($l['petugas_id']): ?>
                                            <span class="badge bg-danger">Sedang Digunakan</span>
                                        <?php else: ?>
                                            <span class="badge bg-success">Tersedia</span>
                                        <?php endif; ?>
                                    </p>
                                    <?php if (!$l['petugas_id']): ?>
                                        <a href="<?= base_url('loket/pilihLoket/' . $l['id']) ?>" class="btn btn-primary btn-sm">
                                            <i class="bi bi-check-circle"></i> Pilih Loket Ini
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <?php if (empty($loket)): ?>
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i> Tidak ada loket yang tersedia saat ini.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
