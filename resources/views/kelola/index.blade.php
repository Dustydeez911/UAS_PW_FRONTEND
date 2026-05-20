<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Mobil - GoRent Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #54E0DE;
            --primary-soft: #D9FBFA;
            --secondary: #173A70;
            --bg: #EEF4F7;
            --white: #FFFFFF;
            --text: #1C2B4A;
            --muted: #7C8BA1;
            --shadow: 0 8px 20px rgba(0,0,0,.05);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background: var(--bg);
            font-family: 'Poppins', sans-serif;
            color: var(--text);
            overflow-x: hidden;
        }

        /* --- NAVBAR CUSTOM --- */
        .navbar-custom {
            background: white;
            border-radius: 30px;
            padding: 20px 25px;
            box-shadow: var(--shadow);
            margin: 20px;
        }

        .welcome-text h3 { color: var(--secondary); font-weight: 700; margin: 0; }
        .welcome-text p { color: var(--muted); margin: 0; font-size: 14px; }

        .top-menu { text-decoration: none; color: var(--secondary); text-align: center; }
        .top-menu i { font-size: 22px; }
        .top-menu small { display: block; font-size: 12px; }

        /* --- SIDEBAR --- */
        .offcanvas { border-top-right-radius: 25px; border-bottom-right-radius: 25px; }
        .menu-link {
            text-decoration: none; display: flex; align-items: center; gap: 14px;
            padding: 15px 18px; border-radius: 18px; margin-bottom: 10px;
            color: #5d6d86; font-weight: 500; transition: .3s;
        }
        .menu-link:hover, .menu-link.active { background: var(--primary-soft); color: var(--secondary); }

        /* --- KELOLA HEADER (TANPA FRAME) --- */
        .kelola-header {
            margin: 10px 25px 20px 25px;
            display: flex;
            justify-content: flex-end;
            background: none;
            box-shadow: none;
        }

        .btn-tambah {
            background: var(--secondary);
            color: white; border: none;
            padding: 12px 28px; border-radius: 25px;
            font-weight: 600; display: flex; align-items: center; gap: 10px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(23, 58, 112, 0.2);
        }
        .btn-tambah:hover {
            background: #1e4a8d; transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(23, 58, 112, 0.3);
        }
        .btn-tambah i { transition: transform 0.3s ease; }
        .btn-tambah:hover i { transform: rotate(90deg); }

        /* --- FILTER BRAND --- */
        .brand-tabs { display: flex; gap: 15px; overflow-x: auto; margin: 0 25px 25px 25px; padding-bottom: 5px; }
        .brand-btn {
            background: white; border: none; border-radius: 20px; padding: 10px 25px;
            font-weight: 600; color: var(--secondary); box-shadow: var(--shadow); white-space: nowrap;
            transition: .3s;
        }
        .brand-btn.active { background: var(--primary); color: var(--secondary); }

        /* --- CARD MOBIL --- */
        .content-area { padding: 0 25px 50px 25px; }
        .service-card {
            background: white; border-radius: 30px; overflow: hidden;
            box-shadow: var(--shadow); transition: .3s; height: 100%; border: none;
        }
        .service-card:hover { transform: translateY(-10px); }
        .car-image-container { background: #f8f9fa; padding: 20px; text-align: center; }
        .car-image { width: 100%; height: 160px; object-fit: contain; filter: drop-shadow(0 10px 10px rgba(0,0,0,0.05)); }

        .card-body-custom { padding: 22px; }
        .brand-logo { width: 45px; height: 45px; object-fit: contain; background: #fff; border-radius: 12px; padding: 5px; box-shadow: var(--shadow); }
        .car-title { font-size: 20px; font-weight: 700; color: var(--secondary); }
        .badge-status { background: #DDF8EE; color: #14995D; border-radius: 30px; padding: 6px 15px; font-size: 11px; font-weight: 600; }
        .service-info { color: var(--muted); font-size: 13px; margin-top: 15px; }
        .service-info i { color: var(--secondary); margin-right: 8px; font-size: 16px; }

        .btn-detail {
            background: var(--primary); color: var(--secondary); border: none;
            border-radius: 15px; padding: 10px 20px; font-weight: 700; width: 100%;
            transition: .3s; margin-top: 20px;
        }

        .car-item { transition: all 0.4s ease; }
    </style>
</head>
<body>

<div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarMenu">
    <div class="offcanvas-header">
        <h5 class="fw-bold">🚗 GoRent</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <a href="#" class="menu-link active"><i class="bi bi-car-front-fill"></i> Kelola Mobil</a>
        <a href="#" class="menu-link"><i class="bi bi-tools"></i> Area Service</a>
        <a href="#" class="menu-link"><i class="bi bi-chat-left-text-fill"></i> Lihat Ulasan</a>
        <a href="#" class="menu-link"><i class="bi bi-file-earmark-bar-graph-fill"></i> Laporan</a>
        <a href="#" class="menu-link"><i class="bi bi-megaphone-fill"></i> Pembaruan Info</a>
        <hr>
        <a href="#" class="menu-link text-danger"><i class="bi bi-box-arrow-right"></i> Keluar</a>
    </div>
</div>

<main>
    <div class="navbar-custom d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
            <button class="btn border-0 p-0" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu">
                <i class="bi bi-list fs-1"></i>
            </button>
            <div class="welcome-text">
                <h3>Mobil Tersedia</h3>
                <p>Manajemen Armada Unit Rental</p>
            </div>
        </div>

        <div class="d-flex align-items-center gap-4 d-none d-md-flex">
            <a href="#" class="top-menu"><i class="bi bi-house-door-fill"></i><small>Beranda</small></a>
            <a href="#" class="top-menu"><i class="bi bi-bell-fill"></i><small>Notifikasi</small></a>
            <a href="#" class="top-menu"><i class="bi bi-calendar-check-fill"></i><small>Pesanan</small></a>
            <a href="#" class="top-menu"><i class="bi bi-person-fill"></i><small>Profil</small></a>
        </div>
    </div>

    <div class="kelola-header">
        <button class="btn-tambah">
            <i class="bi bi-plus-lg"></i>
            <span>Tambah Unit</span>
        </button>
    </div>

    <div class="brand-tabs">
        <button class="brand-btn active" data-filter="all">Semua</button>
        <button class="brand-btn" data-filter="toyota">Toyota</button>
        <button class="brand-btn" data-filter="honda">Honda</button>
        <button class="brand-btn" data-filter="mitsubishi">Mitsubishi</button>
    </div>

    <section class="content-area">
        <div class="row g-4" id="car-list">

            <div class="col-lg-4 col-md-6 car-item" data-brand="toyota">
                <div class="service-card">
                    <div class="car-image-container">
                        <img src="https://images.unsplash.com/photo-1549399542-7e3f8b79c341?w=1200" class="car-image">
                    </div>
                    <div class="card-body-custom">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="d-flex align-items-center gap-2">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/9/9d/Toyota_carlogo.svg" class="brand-logo">
                                <div><div class="car-title">Avanza</div><small class="text-muted">Toyota • 2021</small></div>
                            </div>
                            <span class="badge-status">Tersedia</span>
                        </div>
                        <div class="service-info">
                            <div class="row g-2">
                                <div class="col-6"><i class="bi bi-people-fill"></i> 7 Kursi</div>
                                <div class="col-6"><i class="bi bi-gear-wide-connected"></i> Automatic</div>
                                <div class="col-6"><i class="bi bi-hash"></i> DD 1234 AB</div>
                                <div class="col-6"><i class="bi bi-tag-fill"></i> Rp 200rb</div>
                            </div>
                        </div>
                        <button class="btn-detail">Kelola Unit</button>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 car-item" data-brand="mitsubishi">
                <div class="service-card">
                    <div class="car-image-container">
                        <img src="https://imgcdn.oto.com/medium/gallery/exterior/28/1635/mitsubishi-xpander-17705.jpg" class="car-image">
                    </div>
                    <div class="card-body-custom">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="d-flex align-items-center gap-2">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/5/5a/Mitsubishi_logo.svg" class="brand-logo">
                                <div><div class="car-title">Xpander</div><small class="text-muted">Mitsubishi • 2022</small></div>
                            </div>
                            <span class="badge-status" style="background: #eef2ff; color: #4f46e5;">Disewa</span>
                        </div>
                        <div class="service-info">
                            <div class="row g-2">
                                <div class="col-6"><i class="bi bi-people-fill"></i> 7 Kursi</div>
                                <div class="col-6"><i class="bi bi-gear-wide-connected"></i> Manual</div>
                                <div class="col-6"><i class="bi bi-hash"></i> DD 5678 CD</div>
                                <div class="col-6"><i class="bi bi-tag-fill"></i> Rp 250rb</div>
                            </div>
                        </div>
                        <button class="btn-detail">Kelola Unit</button>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 car-item" data-brand="honda">
                <div class="service-card">
                    <div class="car-image-container">
                        <img src="https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=1200" class="car-image">
                    </div>
                    <div class="card-body-custom">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="d-flex align-items-center gap-2">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/3/38/Honda.svg" class="brand-logo">
                                <div><div class="car-title">Brio</div><small class="text-muted">Honda • 2023</small></div>
                            </div>
                            <span class="badge-status" style="background: #fff4e5; color: #d97706;">Service</span>
                        </div>
                        <div class="service-info">
                            <div class="row g-2">
                                <div class="col-6"><i class="bi bi-people-fill"></i> 5 Kursi</div>
                                <div class="col-6"><i class="bi bi-gear-wide-connected"></i> Automatic</div>
                                <div class="col-6"><i class="bi bi-hash"></i> DD 9101 EF</div>
                                <div class="col-6"><i class="bi bi-tag-fill"></i> Rp 150rb</div>
                            </div>
                        </div>
                        <button class="btn-detail">Kelola Unit</button>
                    </div>
                </div>
            </div>

        </div>
    </section>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Filter Brand
    document.querySelectorAll('.brand-btn').forEach(button => {
        button.addEventListener('click', () => {
            document.querySelectorAll('.brand-btn').forEach(btn => btn.classList.remove('active'));
            button.classList.add('active');

            const filter = button.getAttribute('data-filter');
            const items = document.querySelectorAll('.car-item');

            items.forEach(item => {
                if (filter === 'all' || item.getAttribute('data-brand') === filter) {
                    item.classList.remove('d-none');
                    item.style.opacity = '0';
                    setTimeout(() => { item.style.opacity = '1'; }, 50);
                } else {
                    item.classList.add('d-none');
                }
            });
        });
    });
</script>
<script>
    // Menangkap tombol Tambah Unit berdasarkan class-nya
    const btnTambah = document.querySelector('.btn-tambah');

    // Memberikan aksi klik untuk pindah halaman
    if (btnTambah) {
        btnTambah.addEventListener('click', function() {
            window.location.href = 'tambah.blade.php';
        });
    }
</script>
<script>
    // Membuat semua tombol 'Kelola Unit' otomatis pindah halaman saat diklik
    document.querySelectorAll('.btn-detail').forEach(button => {
        button.addEventListener('click', () => {
            window.location.href = 'mobil.blade.php';
        });
    });
</script>
</body>
</html>
