<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card shadow">
            <div class="card-header bg-info text-white">
                <h4 class="mb-0"><i class="bi bi-bar-chart"></i> Status Antrian</h4>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="lokasi_select" class="form-label">Pilih Lokasi</label>
                    <select class="form-select" id="lokasi_select">
                        <option value="">-- Pilih Lokasi --</option>
                        <?php foreach ($lokasi as $lok): ?>
                            <option value="<?= $lok['id'] ?>"><?= $lok['nama'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div id="status_content" class="d-none">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Dipanggil</h5>
                            <div id="dipanggil_list" class="list-group">
                                <!-- Dipanggil list will be populated by JavaScript -->
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h5>Menunggu</h5>
                            <div id="menunggu_list" class="list-group">
                                <!-- Menunggu list will be populated by JavaScript -->
                            </div>
                        </div>
                    </div>

                    <hr>

                    <h5>Statistik Hari Ini</h5>
                    <div class="row text-center" id="statistik">
                        <!-- Statistics will be populated by JavaScript -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Cek Antrian Modal -->
<div class="modal fade" id="cekAntrianModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cek Posisi Antrian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="nomor_antrian" class="form-label">Masukkan Nomor Antrian</label>
                    <input type="text" class="form-control" id="nomor_antrian" placeholder="Contoh: A001">
                </div>
                <button type="button" class="btn btn-primary w-100" onclick="cekAntrian()">Cek Antrian</button>
            </div>
            <div id="hasil_cek" class="mt-3 d-none">
                <!-- Result will be shown here -->
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    $('#lokasi_select').change(function() {
        var lokasiId = $(this).val();
        if (lokasiId) {
            loadStatus(lokasiId);
            $('#status_content').removeClass('d-none');
        } else {
            $('#status_content').addClass('d-none');
        }
    });

    // Auto refresh every 10 seconds if location is selected
    setInterval(function() {
        var lokasiId = $('#lokasi_select').val();
        if (lokasiId) {
            loadStatus(lokasiId);
        }
    }, 10000);
});

function loadStatus(lokasiId) {
    $.get('<?= base_url('antrian/getStatus') ?>/' + lokasiId, function(data) {
        // Update dipanggil
        var dipanggilHtml = '';
        data.dipanggil.forEach(function(item) {
            dipanggilHtml += '<div class="list-group-item list-group-item-action bg-warning">';
            dipanggilHtml += '<div class="d-flex w-100 justify-content-between">';
            dipanggilHtml += '<h5 class="mb-1">' + item.nomor_antrian + '</h5>';
            dipanggilHtml += '<small>Loket ' + item.loket + '</small>';
            dipanggilHtml += '</div>';
            dipanggilHtml += '<p class="mb-1">' + item.nama_pengambil + '</p>';
            dipanggilHtml += '<small>' + item.jenis_layanan + '</small>';
            dipanggilHtml += '</div>';
        });
        $('#dipanggil_list').html(dipanggilHtml);

        // Update menunggu
        var menungguHtml = '';
        data.menunggu.forEach(function(item, index) {
            menungguHtml += '<div class="list-group-item">';
            menungguHtml += '<div class="d-flex w-100 justify-content-between">';
            menungguHtml += '<h5 class="mb-1">' + item.nomor_antrian + '</h5>';
            menungguHtml += '<small>Posisi ' + (index + 1) + '</small>';
            menungguHtml += '</div>';
            menungguHtml += '<p class="mb-1">' + item.nama_pengambil + '</p>';
            menungguHtml += '<small>' + item.jenis_layanan + '</small>';
            menungguHtml += '</div>';
        });
        $('#menunggu_list').html(menungguHtml);

        // Update statistik
        var statistikHtml = '';
        statistikHtml += '<div class="col"><div class="card"><div class="card-body"><h3 class="text-primary">' + data.statistik.total + '</h3><small>Total</small></div></div></div>';
        statistikHtml += '<div class="col"><div class="card"><div class="card-body"><h3 class="text-warning">' + data.statistik.menunggu + '</h3><small>Menunggu</small></div></div></div>';
        statistikHtml += '<div class="col"><div class="card"><div class="card-body"><h3 class="text-info">' + data.statistik.dipanggil + '</h3><small>Dipanggil</small></div></div></div>';
        statistikHtml += '<div class="col"><div class="card"><div class="card-body"><h3 class="text-success">' + data.statistik.dilayani + '</h3><small>Dilayani</small></div></div></div>';
        $('#statistik').html(statistikHtml);
    });
}

function cekAntrian() {
    var nomor = $('#nomor_antrian').val();
    if (nomor) {
        $.get('<?= base_url('antrian/cekAntrian') ?>/' + nomor, function(data) {
            var hasilHtml = '';
            if (data.found) {
                hasilHtml = '<div class="alert alert-success">';
                hasilHtml += '<h6>Nomor Antrian: ' + nomor + '</h6>';
                hasilHtml += '<p>Lokasi: ' + data.lokasi + '</p>';
                hasilHtml += '<p>Posisi dalam antrian: ' + data.posisi + ' dari ' + data.total_menunggu + ' orang menunggu</p>';
                hasilHtml += '</div>';
            } else {
                hasilHtml = '<div class="alert alert-danger">Nomor antrian tidak ditemukan atau sudah kadaluarsa.</div>';
            }
            $('#hasil_cek').html(hasilHtml).removeClass('d-none');
        });
    }
}
</script>
<?= $this->endSection() ?>
