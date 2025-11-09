<?php
require "connect.php";

// Data produk dalam associative array
$produk = [
    [
        "nama_produk" => "Facial Serum",
        "kategori" => "Skincare",
        "harga" => "Rp50.000",
        "gambar" => "img/skincare.jpg"
    ],
    [
        "nama_produk" => "Facial Wash",
        "kategori" => "Skincare",
        "harga" => "Rp35.000",
        "gambar" => "img/skincare2.jpg"
    ],
    [
        "nama_produk" => "Body Wash",
        "kategori" => "Skincare",
        "harga" => "Rp30.000",
        "gambar" => "img/skincare3.jpg"
    ],
    [
        "nama_produk" => "Moisturizer",
        "kategori" => "Skincare",
        "harga" => "Rp50.000",
        "gambar" => "img/skincare4.jpg"
    ],
    [
        "nama_produk" => "Sunscreen",
        "kategori" => "Skincare",
        "harga" => "Rp45.000",
        "gambar" => "img/skincare5.jpg"
    ],
    [
        "nama_produk" => "Toner",
        "kategori" => "Skincare",
        "harga" => "Rp35.000",
        "gambar" => "img/skincare6.jpg"
    ],
    [
        "nama_produk" => "Blush On",
        "kategori" => "Make Up",
        "harga" => "Rp50.000",
        "gambar" => "img/makeup1.jpg"
    ],
    [
        "nama_produk" => "Lips Stick",
        "kategori" => "Make Up",
        "harga" => "Rp60.000",
        "gambar" => "img/makeup2.jpg"
    ],
    [
        "nama_produk" => "Eye Shadow Pallete",
        "kategori" => "Make Up",
        "harga" => "Rp70.000",
        "gambar" => "img/makeup3.jpg"
    ],
    [
        "nama_produk" => "Compact Powder",
        "kategori" => "Make Up",
        "harga" => "Rp55.000",
        "gambar" => "img/makeup4.jpg"
    ],
    [
        "nama_produk" => "Maskara",
        "kategori" => "Make Up",
        "harga" => "Rp45.000",
        "gambar" => "img/makeup5.jpg"
    ],
    [
        "nama_produk" => "Set Brush",
        "kategori" => "Make Up",
        "harga" => "Rp40.000",
        "gambar" => "img/makeup6.jpg"
    ],
];

$skincare = [
    [
        "nama_produk" => "Facial Serum",
        "kategori" => "Skincare",
        "harga" => "Rp50.000",
        "gambar" => "img/skincare.jpg"
    ],
    [
        "nama_produk" => "Facial Wash",
        "kategori" => "Skincare",
        "harga" => "Rp35.000",
        "gambar" => "img/skincare2.jpg"
    ],
    [
        "nama_produk" => "Body Wash",
        "kategori" => "Skincare",
        "harga" => "Rp30.000",
        "gambar" => "img/skincare3.jpg"
    ],
    [
        "nama_produk" => "Moisturizer",
        "kategori" => "Skincare",
        "harga" => "Rp50.000",
        "gambar" => "img/skincare4.jpg"
    ],
    [
        "nama_produk" => "Sunscreen",
        "kategori" => "Skincare",
        "harga" => "Rp45.000",
        "gambar" => "img/skincare5.jpg"
    ],
    [
        "nama_produk" => "Toner",
        "kategori" => "Skincare",
        "harga" => "Rp35.000",
        "gambar" => "img/skincare6.jpg"
    ],
];

$makeup = [
    [
        "nama_produk" => "Blush On",
        "kategori" => "Make Up",
        "harga" => "Rp50.000",
        "gambar" => "img/makeup1.jpg"
    ],
    [
        "nama_produk" => "Lips Stick",
        "kategori" => "Make Up",
        "harga" => "Rp60.000",
        "gambar" => "img/makeup2.jpg"
    ],
    [
        "nama_produk" => "Eye Shadow Pallete",
        "kategori" => "Make Up",
        "harga" => "Rp70.000",
        "gambar" => "img/makeup3.jpg"
    ],
    [
        "nama_produk" => "Compact Powder",
        "kategori" => "Make Up",
        "harga" => "Rp55.000",
        "gambar" => "img/makeup4.jpg"
    ],
    [
        "nama_produk" => "Maskara",
        "kategori" => "Make Up",
        "harga" => "Rp45.000",
        "gambar" => "img/makeup5.jpg"
    ],
    [
        "nama_produk" => "Set Brush",
        "kategori" => "Make Up",
        "harga" => "Rp40.000",
        "gambar" => "img/makeup6.jpg"
    ],
];

// Kategori produk
$kategori = ["Semua Kategori", "Skincare", "Make Up"];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warung Cantik</title>
    <link rel="stylesheet" href="css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body style="background-color: #ecc5e4ff">

    <!-- Start Navbar -->
    <nav class="p-3 navbar navbar-expand-lg navbar-light shadow-sm fixed-top" style="background-color: #ee8dbaff">
        <div class="container">
            <a class="navbar-brand" href="#">Warung Cantik</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link position-relative" href="#" id="cart-icon">
                            <i class="bi bi-cart3" style="font-size: 1.5rem;"></i>
                            <span
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                id="cart-count">
                                0
                            </span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- End Navbar -->

    <!-- Start Hero -->
    <section class="jumbotron text-center"
        style="padding-top: 100px; padding-bottom: 50px; background-color: rgba(248, 241, 245, 1); justify-content-center">
        <h1 class="display-4">Selamat Datang di Warung Cantik</h1>
        <h5 class="mb-4">Bantu Kulitmu Semakin Cantik, di Warung Cantik!</h5>
        <div role="group" aria-label="Kategori Produk">
            <?php foreach ($kategori as $kat): ?>
                <button type="button" class="btn btn-outline-danger category-btn me-2"
                    data-category="<?= $kat === 'Semua Kategori' ? 'all' : strtolower(str_replace(' ', '-', $kat)) ?>">
                    <?= $kat ?>
                </button>
            <?php endforeach; ?>
        </div>
    </section>
    <!-- End Hero -->

    <!-- Start Produk -->
    <section id="produk">
        <div class="container mt-5">
            <div class="row">
                <?php foreach ($produk as $item): ?>
                    <div class="col-md-4 mb-4 product-item"
                        data-category="<?= strtolower(str_replace(' ', '-', $item['kategori'])) ?>">
                        <div class="card h-100 shadow-sm">
                            <img src="<?= $item['gambar'] ?>" class="card-img-top" alt="<?= $item['nama_produk'] ?>"
                                style="height: 250px; object-fit: cover;" />
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?= $item['nama_produk'] ?></h5>
                                <p class="card-text text-muted"><?= $item['kategori'] ?></p>
                                <p class="card-text fw-bold text-danger"><?= $item['harga'] ?></p>
                                <div class="mt-auto">
                                    <a href="#" class="btn btn-outline-danger w-100 add-to-cart"
                                        data-product='<?= json_encode($item) ?>'>Masukkan ke keranjang</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <!-- End Produk -->

    <!-- Start Keranjang -->
    <div class="modal fade" id="cartModal" tabindex="-1" aria-labelledby="cartModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="cartModalLabel">Keranjang Belanja</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="cart-items">
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-3 p-3 border-top">
                        <h5>Total: <span id="cart-total">Rp0</span></h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Keranjang -->

    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>

</html>