<?php
function e($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

function formatRupiah($angka) {
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
}

$products = '[
    {"id": 1, "name": "Kopi Susu", "price": 15000},
    {"id": 2, "name": "Roti Bakar", "price": 12000},
    {"id": 3, "name": "Teh Lemon", "price": 10000}
]';
$products = json_decode($products, true);

$customerName = '-';
$email = '-';
$previewProduct = '-';
$quantity = '-';
$subTotal = 0;
$discount = 0;
$shippingCost = 0;
$totalPrice = 0;
$isSubmitted = false;
$price = 0;
$productId = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isSubmitted = true;
    
    $customerName = e($_POST['customerName']);
    $email = e($_POST['customerEmail']);
    $productId = (int) $_POST['product_id'];
    $quantity = (int) $_POST['quantity'];
    $deliveryMethod = $_POST['deliveryMethod'];
    $promoCode = trim($_POST['promoCode']);

    foreach ($products as $product) {
        if ($product['id'] === $productId) {
        $previewProduct = e($product['name']);
        $price = $product['price'];
        break;
        }
    }
    $subTotal = $price * $quantity;
    
    if ($promoCode === 'FLEX10') {
        $discount += 10000;
    }
    if ($subTotal >= 50000) {
        $discount += 5000;
    }
    
    if ($deliveryMethod === 'delivery') {
        $shippingCost = 8000;
    }
    
    $totalPrice = $subTotal - $discount + $shippingCost;
    if ($totalPrice < 0) {
        $totalPrice = 0; 
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini Kasir</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
        <div class="container py-2">
            <a class="navbar-brand fw-bold text-primary" href="">Mini Kasir</a>
        </div>
    </nav>

    <main class="container py-4">
        <?php if ($isSubmitted): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                Transaksi berhasil diproses.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <section class="row mt-3" id="createTransaction">
            <div class="col-md-7 mb-4">
                <div class="card p-4 shadow-sm border-0">
                    <h2 class="mb-2">Create Transaction</h2>
                    <p class="text-muted mb-4">Pilih produk dan masukkan detail pesanan.</p>

                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Customer Name</label>
                            <input type="text" name="customerName" class="form-control" required 
                                   value="<?= $isSubmitted ? $customerName : '' ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="customerEmail" class="form-control" required
                                   value="<?= $isSubmitted ? $email : '' ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Delivery Method</label>
                            <select name="deliveryMethod" class="form-select">
                                <option value="pickup">Pickup Free</option>
                                <option value="delivery" <?= ($isSubmitted && $deliveryMethod == 'delivery') ? 'selected' : '' ?>>Delivery - Rp 8.000</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Promo Code (TEST: FLEX10)</label>
                            <input type="text" name="promoCode" class="form-control" placeholder="Kosongkan jika tidak ada">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Product</label>
                            <select name="product_id" class="form-select" required>
                                <option value="">Select product</option>
                                <?php foreach ($products as $product): ?>
                                    <option value="<?= $product['id'] ?>" <?= ($isSubmitted && $productId == $product['id']) ? 'selected' : '' ?>>
                                        <?= e($product['name']) ?> — <?= formatRupiah($product['price']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Quantity</label>
                            <input type="number" name="quantity" class="form-control" min="1" required
                                   value="<?= $isSubmitted ? $quantity : '' ?>">
                        </div>

                        <button class="btn btn-primary w-100 py-2 fw-bold" type="submit">Proses Transaksi</button>
                    </form>
                </div>
            </div>

            <div class="col-md-5">
                <div class="card p-4 shadow-sm border-0 sticky-top" style="top: 100px;">
                    <h2 class="mb-2">Detail Belanja</h2>
                    <p class="text-muted mb-4">Hasil output transaksi</p>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Nama Customer</span>
                        <strong><?= $customerName ?></strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Email</span>
                        <strong><?= $email ?></strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Nama Produk</span>
                        <strong><?= $previewProduct ?></strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Harga Produk</span>
                        <strong><?= formatRupiah($price) ?></strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-secondary">Jumlah Beli</span>
                        <strong><?= $quantity ?></strong>
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Subtotal</span>
                        <strong><?= formatRupiah($subTotal) ?></strong>
                    </div>
                    
                    <?php if ($discount > 0): ?>
                        <div class="d-flex justify-content-between mb-2 text-danger">
                            <span>Discount</span>
                            <strong>- <?= formatRupiah($discount) ?></strong> 
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($shippingCost > 0): ?>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-secondary">Delivery Fee</span>
                            <strong><?= formatRupiah($shippingCost) ?></strong>
                        </div>
                    <?php endif; ?>
                    
                    <div class="d-flex justify-content-between mt-3 pt-3 border-top fs-5">
                        <span class="fw-bold">Total Bayar</span>
                        <strong class="text-primary"><?= formatRupiah($totalPrice) ?></strong>
                    </div>

                    <?php if ($isSubmitted): ?>
                        <div class="mt-4">
                            <a href="<?= e($_SERVER['PHP_SELF']) ?>" class="btn btn-outline-secondary w-100">
                                Reset Form
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>