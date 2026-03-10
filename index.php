<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$username = htmlspecialchars($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Flatshoes Wanita</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-pink shadow-sm" id="navbar">
        <div class="container">
            <a class="navbar-brand text-dark fw-bold" href="#">FLATSHEZ</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#products">Produk</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Tentang</a></li>
                    <li class="nav-item ms-2"><span class="nav-link text-dark">Halo, <?= $username ?></span></li>
                    <li class="nav-item ms-2"><a class="btn btn-outline-danger btn-sm" href="controller/logout.php">Logout</a></li>
                    <li class="nav-item ms-2">
                        <button class="btn btn-sm btn-outline-dark" id="themeToggle" title="Toggle Dark Mode">
                            <i class="bi bi-moon"></i> Dark Mode
                        </button>
                    </li>
                    <li class="nav-item ms-2">
                        <button class="btn btn-sm btn-outline-dark position-relative" data-bs-toggle="modal" data-bs-target="#cartModal" title="Lihat Keranjang">
                            <i class="bi bi-cart3"></i> Keranjang
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cartBadge" style="display: none;">
                                0
                            </span>
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header id="home" class="hero d-flex align-items-center text-center text-dark">
        <div class="container">
            <h1 class="display-5 fw-bold" style="color: #e9e6e6;">Toko Flatshoes Wanita</h1>
            <p class="lead" style="color: #a37373;">Tampil cantik dimulai dari sini, Flatshez make your day--</p>
            <a href="#products" class="btn btn-dark mt-3">Lihat Produk</a>
        </div>
    </header>

    <!-- Statistik Produk -->
    <section class="container my-5">
        <h3 class="mb-4">Statistik</h3>
        <div class="row text-center">
            <div class="col-md-4 mb-3">
                <div class="card dashboard-card shadow-sm">
                    <div class="card-body">
                        <h6 class="text-muted">Total Produk</h6>
                        <h2 class="fw-bold">18</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card dashboard-card shadow-sm">
                    <div class="card-body">
                        <h6 class="text-muted">Varian Warna</h6>
                        <h2 class="fw-bold">12</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card dashboard-card shadow-sm">
                    <div class="card-body">
                        <h6 class="text-muted">Total Stok</h6>
                        <h2 class="fw-bold">150</h2>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Daftar Produk -->
    <section id="products" class="container mb-5">
        <h3 class="mb-4">Daftar Produk</h3>
        <div class="row">
            <div class="col-md-4">
                <div class="card mb-4" data-product-id="1">
                    <img src="assets/flatshoes 1.jpg" class="card-img-top" alt="Product 1">
                    <div class="card-body">
                        <h5 class="card-title">Flatshoes Elegan</h5>
                        <p class="card-text">Harga: Rp 250.000</p>
                        <p class="card-text">Stok: <span class="stock-display">25</span></p>
                        <div class="d-grid gap-2">
                            <button class="btn btn-warning btn-sm buy-btn" data-product-id="1">Beli</button>
                            <button class="btn btn-outline-primary btn-sm add-to-cart-btn" data-product-id="1">Tambah ke Keranjang</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card mb-4" data-product-id="2">
                    <img src="assets/flatshoes 2.jpg" class="card-img-top" alt="Product 2">
                    <div class="card-body">
                        <h5 class="card-title">Flatshoes Casual</h5>
                        <p class="card-text">Harga: Rp 220.000</p>
                        <p class="card-text">Stok: <span class="stock-display">12</span></p>
                        <div class="d-grid gap-2">
                            <button class="btn btn-warning btn-sm buy-btn" data-product-id="2">Beli</button>
                            <button class="btn btn-outline-primary btn-sm add-to-cart-btn" data-product-id="2">Tambah ke Keranjang</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card mb-4" data-product-id="3">
                    <img src="assets/flatshoes 3.jpg" class="card-img-top" alt="Product 3">
                    <div class="card-body">
                        <h5 class="card-title">Flatshoes Premium</h5>
                        <p class="card-text">Harga: Rp 300.000</p>
                        <p class="card-text">Stok: <span class="stock-display">8</span></p>
                        <div class="d-grid gap-2">
                            <button class="btn btn-warning btn-sm buy-btn" data-product-id="3">Beli</button>
                            <button class="btn btn-outline-primary btn-sm add-to-cart-btn" data-product-id="3">Tambah ke Keranjang</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Form Input Data -->
    <section class="container mb-5">
        <h3 class="mb-4">Tambah Produk Flatshoes</h3>
        <div class="card p-4">
            <form>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" class="form-control" placeholder="Masukkan nama produk" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kategori</label>
                        <select class="form-select" required>
                            <option value="">Pilih kategori</option>
                            <option>Casual</option>
                            <option>Formal</option>
                            <option>Everyday</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Harga (Rp)</label>
                        <input type="number" class="form-control" placeholder="Harga" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" class="form-control" placeholder="Jumlah stok" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Gambar</label>
                        <input type="file" class="form-control">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea class="form-control" rows="3" placeholder="Deskripsi singkat produk"></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Simpan Produk</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact" class="bg-dark text-white text-center py-3">© 2026 FLATSHEZ — Toko Flatshoes Wanita</footer>

    <!-- Modal Keranjang/Wishlist -->
    <div class="modal fade" id="cartModal" tabindex="-1" aria-labelledby="cartModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="cartModalLabel">Keranjang / Wishlist</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="cartItemsList">
                        <p class="text-center text-muted">Keranjang kosong</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>