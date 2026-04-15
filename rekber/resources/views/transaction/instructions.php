<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instruksi Pembayaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Instruksi Pembayaran</h2>
        <p>Total yang harus dibayar: <?= number_format($transaction['total_amount'], 2) ?></p>
        <p>Metode Pembayaran: <?= $payment['name'] ?></p>
        <div>
            <h4>Instruksi:</h4>
            <p><?= nl2br($payment['instructions']) ?></p>
        </div>
        <p>Setelah melakukan pembayaran, harap tunggu validasi dari admin.</p>
    </div>
</body>
</html>