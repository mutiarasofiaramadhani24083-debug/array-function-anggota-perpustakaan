<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Anggota Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body>

    <?php
    require_once 'functions_anggota.php';

    $anggota_list = [
        [
            "id"             => "AGT-001",
            "nama"           => "Budi Santoso",
            "email"          => "budi@gmail.com",
            "telepon"        => "081234567890",
            "alamat"         => "Jakarta",
            "tanggal_daftar" => "2024-01-15",
            "status"         => "Aktif",
            "total_pinjaman" => 12
        ],
        [
            "id"             => "AGT-002",
            "nama"           => "Sumiyatin",
            "email"          => "sumiyatin@gmail.com",
            "telepon"        => "082345678901",
            "alamat"         => "Bandung",
            "tanggal_daftar" => "2024-02-20",
            "status"         => "Aktif",
            "total_pinjaman" => 7
        ],
        [
            "id"             => "AGT-003",
            "nama"           => "Ridho Wahab",
            "email"          => "ridho_seno@gmail.com",
            "telepon"        => "083456789012",
            "alamat"         => "Kalimantan Tengah",
            "tanggal_daftar" => "2023-11-05",
            "status"         => "Non-Aktif",
            "total_pinjaman" => 3
        ],
        [
            "id"             => "AGT-004",
            "nama"           => "Dewi Rahayu",
            "email"          => "dewi.r@gmail.com",
            "telepon"        => "084567890123",
            "alamat"         => "Yogyakarta",
            "tanggal_daftar" => "2024-03-10",
            "status"         => "Aktif",
            "total_pinjaman" => 9
        ],
        [
            "id"             => "AGT-005",
            "nama"           => "Andi Firmansyah",
            "email"          => "andi.firm@gmail.com",
            "telepon"        => "085678901234",
            "alamat"         => "Semarang",
            "tanggal_daftar" => "2023-09-22",
            "status"         => "Non-Aktif",
            "total_pinjaman" => 1
        ],
        [
            "id"             => "AGT-006",
            "nama"           => "Putri Wahyuni",
            "email"          => "putri.w@gmail.com",
            "telepon"        => "086789012345",
            "alamat"         => "Medan",
            "tanggal_daftar" => "2024-04-01",
            "status"         => "Aktif",
            "total_pinjaman" => 5
        ]
    ];
    ?>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <i class="bi bi-people"></i> Sistem Anggota Perpustakaan
            </a>
        </div>
    </nav>

    <div class="container mt-4">

        <div class="row mb-3">
            <div class="col-md-12">
                <h2>Dashboard Anggota</h2>
                <p class="text-muted">Manajemen data anggota menggunakan Array &amp; Function PHP</p>
            </div>
        </div>

        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i> <strong>Info:</strong> Halaman ini menggunakan function dari file <code>functions_anggota.php</code>
        </div>

        <!-- Dashboard Statistik -->
        <?php
        $total_anggota  = hitung_total_anggota($anggota_list);
        $total_aktif    = hitung_anggota_aktif($anggota_list);
        $total_nonaktif = $total_anggota - $total_aktif;
        $rata_pinjaman  = hitung_rata_rata_pinjaman($anggota_list);
        $teraktif       = cari_anggota_teraktif($anggota_list);
        $persen_aktif   = ($total_aktif / $total_anggota) * 100;
        $persen_nonaktif = ($total_nonaktif / $total_anggota) * 100;
        ?>
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card border-primary">
                    <div class="card-body text-center">
                        <i class="bi bi-people text-primary" style="font-size: 2rem;"></i>
                        <h3 class="mt-2 text-primary"><?php echo $total_anggota; ?></h3>
                        <p class="text-muted mb-0">Total Anggota</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-success">
                    <div class="card-body text-center">
                        <i class="bi bi-person-check text-success" style="font-size: 2rem;"></i>
                        <h3 class="mt-2 text-success"><?php echo $total_aktif; ?></h3>
                        <p class="text-muted mb-0">Anggota Aktif</p>
                        <small class="text-success"><?php echo number_format($persen_aktif, 1); ?>%</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-secondary">
                    <div class="card-body text-center">
                        <i class="bi bi-person-x text-secondary" style="font-size: 2rem;"></i>
                        <h3 class="mt-2 text-secondary"><?php echo $total_nonaktif; ?></h3>
                        <p class="text-muted mb-0">Non-Aktif</p>
                        <small class="text-secondary"><?php echo number_format($persen_nonaktif, 1); ?>%</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-warning">
                    <div class="card-body text-center">
                        <i class="bi bi-book text-warning" style="font-size: 2rem;"></i>
                        <h3 class="mt-2 text-warning"><?php echo number_format($rata_pinjaman, 1); ?></h3>
                        <p class="text-muted mb-0">Rata-rata Pinjaman</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Semua Anggota -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-table"></i> Daftar Anggota (Urut A-Z)</h5>
            </div>
            <div class="card-body">
                <?php $anggota_sorted = sort_by_nama($anggota_list); ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Telepon</th>
                                <th>Alamat</th>
                                <th>Tgl Daftar</th>
                                <th>Status</th>
                                <th>Total Pinjaman</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($anggota_sorted as $anggota): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><code><?php echo $anggota["id"]; ?></code></td>
                                <td><?php echo $anggota["nama"]; ?></td>
                                <td><?php echo $anggota["email"]; ?></td>
                                <td><?php echo $anggota["telepon"]; ?></td>
                                <td><?php echo $anggota["alamat"]; ?></td>
                                <td><?php echo format_tanggal_indo($anggota["tanggal_daftar"]); ?></td>
                                <td><?php echo badge_status_anggota($anggota["status"]); ?></td>
                                <td class="text-center"><?php echo $anggota["total_pinjaman"]; ?> kali</td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Anggota Teraktif -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-trophy"></i> Anggota Teraktif</h5>
            </div>
            <div class="card-body">
                <?php if ($teraktif != null): ?>
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless table-sm">
                            <tr>
                                <th width="150">ID Anggota</th>
                                <td>: <code><?php echo $teraktif["id"]; ?></code></td>
                            </tr>
                            <tr>
                                <th>Nama</th>
                                <td>: <strong><?php echo $teraktif["nama"]; ?></strong></td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>: <?php echo $teraktif["email"]; ?></td>
                            </tr>
                            <tr>
                                <th>Alamat</th>
                                <td>: <?php echo $teraktif["alamat"]; ?></td>
                            </tr>
                            <tr>
                                <th>Tgl Daftar</th>
                                <td>: <?php echo format_tanggal_indo($teraktif["tanggal_daftar"]); ?></td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>: <?php echo badge_status_anggota($teraktif["status"]); ?></td>
                            </tr>
                            <tr>
                                <th>Total Pinjaman</th>
                                <td>: <span class="badge bg-success fs-6"><?php echo $teraktif["total_pinjaman"]; ?> kali</span></td>
                            </tr>
                        </table>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Anggota Aktif & Non-Aktif Terpisah -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header bg-success text-white">
                        <h6 class="mb-0"><i class="bi bi-person-check"></i> Anggota Aktif
                            <span class="badge bg-white text-success ms-1"><?php echo $total_aktif; ?></span>
                        </h6>
                    </div>
                    <div class="card-body">
                        <?php $aktif_list = filter_by_status($anggota_list, "Aktif"); ?>
                        <ul class="list-group list-group-flush">
                            <?php foreach ($aktif_list as $anggota): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <div>
                                    <strong><?php echo $anggota["nama"]; ?></strong><br />
                                    <small class="text-muted"><?php echo $anggota["id"]; ?> &mdash; <?php echo $anggota["alamat"]; ?></small>
                                </div>
                                <span class="badge bg-primary"><?php echo $anggota["total_pinjaman"]; ?> pinjaman</span>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header bg-secondary text-white">
                        <h6 class="mb-0"><i class="bi bi-person-x"></i> Anggota Non-Aktif
                            <span class="badge bg-white text-secondary ms-1"><?php echo $total_nonaktif; ?></span>
                        </h6>
                    </div>
                    <div class="card-body">
                        <?php $nonaktif_list = filter_by_status($anggota_list, "Non-Aktif"); ?>
                        <?php if (count($nonaktif_list) > 0): ?>
                        <ul class="list-group list-group-flush">
                            <?php foreach ($nonaktif_list as $anggota): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <div>
                                    <strong><?php echo $anggota["nama"]; ?></strong><br />
                                    <small class="text-muted"><?php echo $anggota["id"]; ?> &mdash; <?php echo $anggota["alamat"]; ?></small>
                                </div>
                                <span class="badge bg-secondary"><?php echo $anggota["total_pinjaman"]; ?> pinjaman</span>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                        <?php else: ?>
                        <div class="alert alert-success mb-0">
                            <i class="bi bi-check-circle"></i> Semua anggota berstatus aktif
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- BONUS: Pencarian by Nama -->
        <div class="card mb-4">
            <div class="card-header bg-warning">
                <h5 class="mb-0"><i class="bi bi-search"></i> BONUS: Pencarian Anggota by Nama (Keyword: "Dewi")</h5>
            </div>
            <div class="card-body">
                <?php
                $keyword_cari = "Dewi";
                $hasil_cari   = cari_by_nama($anggota_list, $keyword_cari);
                ?>
                <p>Hasil pencarian dengan keyword "<strong><?php echo $keyword_cari; ?></strong>":
                    <span class="badge bg-success"><?php echo count($hasil_cari); ?> anggota</span>
                </p>

                <?php if (count($hasil_cari) > 0): ?>
                <ul>
                    <?php foreach ($hasil_cari as $anggota): ?>
                        <li>
                            <strong><?php echo $anggota["nama"]; ?></strong>
                            (<code><?php echo $anggota["id"]; ?></code>) &mdash;
                            <?php echo badge_status_anggota($anggota["status"]); ?> &mdash;
                            <?php echo $anggota["total_pinjaman"]; ?> pinjaman
                        </li>
                    <?php endforeach; ?>
                </ul>
                <?php else: ?>
                <div class="alert alert-warning">Tidak ada anggota yang cocok</div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Validasi Email Demo -->
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0"><i class="bi bi-envelope-check"></i> Validasi Email Anggota</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-sm" style="max-width: 400px;">
                        <thead class="table-dark">
                            <tr>
                                <th>Email</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($anggota_list as $anggota): ?>
                            <tr>
                                <td><?php echo $anggota["email"]; ?></td>
                                <td>
                                    <?php if (validasi_email($anggota["email"])): ?>
                                        <span class="badge bg-success"><i class="bi bi-check"></i> Valid</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger"><i class="bi bi-x"></i> Tidak Valid</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <footer class="bg-dark text-white text-center py-3 mt-5">
        <p class="mb-0">&copy; 2024 Library Management System &mdash; Sistem Anggota</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>