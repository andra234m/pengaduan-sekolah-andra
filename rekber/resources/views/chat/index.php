<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .chat-container {
            max-height: 400px;
            overflow-y: auto;
        }
        .message {
            padding: 10px;
            margin: 5px;
            border-radius: 10px;
        }
        .buyer {
            background-color: #d1ecf1;
            text-align: right;
        }
        .seller {
            background-color: #f8d7da;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2>Chat Transaksi #<?= $transaction_id ?></h2>
        <div class="chat-container">
            <?php foreach ($messages as $message): ?>
                <div class="message <?= $message['user_id'] == session()->get('user_id') ? 'buyer' : 'seller' ?>">
                    <?= nl2br(htmlspecialchars($message['message'])) ?>
                    <br><small><?= $message['created_at'] ?></small>
                </div>
            <?php endforeach; ?>
        </div>
        <form method="post" action="/chat/send">
            <input type="hidden" name="transaction_id" value="<?= $transaction_id ?>">
            <div class="mb-3">
                <label for="message" class="form-label">Pesan</label>
                <textarea class="form-control" id="message" name="message" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Kirim</button>
        </form>
    </div>
</body>
</html>