<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Buat Transaksi Rekber</h2>
        <form method="post" action="/transaction/store">
            <div class="mb-3">
                <label for="seller_id" class="form-label">ID Penjual</label>
                <input type="text" class="form-control" id="seller_id" name="seller_id" required>
            </div>
            <div class="mb-3">
                <label for="amount" class="form-label">Jumlah</label>
                <input type="number" step="0.01" class="form-control" id="amount" name="amount" required>
            </div>
            <div class="mb-3">
                <label for="payment_method_id" class="form-label">Metode Pembayaran</label>
                <select class="form-control" id="payment_method_id" name="payment_method_id" required>
                    <option value="">Pilih</option>
                    <?php foreach ($payments as $payment): ?>
                        <option value="<?= $payment['id'] ?>"><?= $payment['name'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Buat Transaksi</button>
        </form>
    </div>
</body>
</html>