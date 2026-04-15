<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="bi bi-ticket"></i> Ambil Nomor Antrian</h4>
            </div>
            <div class="card-body">
                <form action="<?= base_url('antrian/ambil') ?>" method="post" id="formAntrian">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama (Opsional)</label>
                        <input type="text" class="form-control" id="nama" name="nama">
                    </div>
                    <div class="mb-3">
                        <label for="lokasi_id" class="form-label">Pilih Lokasi</label>
                        <select class="form-select" id="lokasi_id" name="lokasi_id" required>
                            <option value="">-- Pilih Lokasi --</option>
                            <?php foreach ($lokasi as $lok): ?>
                                <option value="<?= $lok['id'] ?>"><?= $lok['nama'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="jenis_layanan" class="form-label">Jenis Layanan</label>
                        <select class="form-select" id="jenis_layanan" name="jenis_layanan" required disabled>
                            <option value="">-- Pilih Lokasi Terlebih Dahulu --</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 btn-lg">
                        <i class="bi bi-ticket"></i> Ambil Antrian
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    $('#lokasi_id').change(function() {
        var lokasiId = $(this).val();
        if (lokasiId) {
            $.get('<?= base_url('antrian/getLayanan') ?>/' + lokasiId, function(data) {
                var options = '<option value="">-- Pilih Layanan --</option>';
                data.forEach(function(layanan) {
                    options += '<option value="' + layanan + '">' + layanan + '</option>';
                });
                $('#jenis_layanan').html(options).prop('disabled', false);
            });
        } else {
            $('#jenis_layanan').html('<option value="">-- Pilih Lokasi Terlebih Dahulu --</option>').prop('disabled', true);
        }
    });
});
</script>
<?= $this->endSection() ?>
