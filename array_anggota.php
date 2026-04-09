<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Array Data Anggota Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4"><i class="bi bi-people"></i> Array Data Anggota Perpustakaan</h1>

        <?php
        // Data anggota perpustakaan
        $anggota_list = [
            [
                "id"              => "AGT-001",
                "nama"            => "Budi Santoso",
                "email"           => "budi@gmail.com",
                "telepon"         => "081234567890",
                "alamat"          => "Jakarta",
                "tanggal_daftar"  => "2024-01-15",
                "status"          => "Aktif",
                "total_pinjaman"  => 12
            ],
            [
                "id"              => "AGT-002",
                "nama"            => "Sofiaa",
                "email"           => "sofiaa@gmail.com",
                "telepon"         => "082345678901",
                "alamat"          => "Bandung",
                "tanggal_daftar"  => "2024-02-20",
                "status"          => "Aktif",
                "total_pinjaman"  => 7
            ],
            [
                "id"              => "AGT-003",
                "nama"            => "Ridho",
                "email"           => "ridho@gmail.com",
                "telepon"         => "083456789012",
                "alamat"          => "Surabaya",
                "tanggal_daftar"  => "2023-11-05",
                "status"          => "Non-Aktif",
                "total_pinjaman"  => 3
            ],
            [
                "id"              => "AGT-004",
                "nama"            => "Dewi Rahayu",
                "email"           => "dewi.r@gmail.com",
                "telepon"         => "084567890123",
                "alamat"          => "Yogyakarta",
                "tanggal_daftar"  => "2024-03-10",
                "status"          => "Aktif",
                "total_pinjaman"  => 9
            ],
            [
                "id"              => "AGT-005",
                "nama"            => "Andi Firmansyah",
                "email"           => "andi.firm@gmail.com",
                "telepon"         => "085678901234",
                "alamat"          => "Semarang",
                "tanggal_daftar"  => "2023-09-22",
                "status"          => "Non-Aktif",
                "total_pinjaman"  => 1
            ],
            [
                "id"              => "AGT-006",
                "nama"            => "Putri Wahyu",
                "email"           => "putri.w@gmail.com",
                "telepon"         => "086789012345",
                "alamat"          => "Pelutan",
                "tanggal_daftar"  => "2024-04-01",
                "status"          => "Aktif",
                "total_pinjaman"  => 5
            ]
        ];

        $total_anggota   = count($anggota_list);
        $total_aktif     = 0;
        $total_nonaktif  = 0;
        $total_pinjaman  = 0;
        $anggota_teraktif = $anggota_list[0];

        foreach ($anggota_list as $anggota) {
            if ($anggota["status"] == "Aktif") {
                $total_aktif++;
            } else {
                $total_nonaktif++;
            }

            $total_pinjaman += $anggota["total_pinjaman"];

            if ($anggota["total_pinjaman"] > $anggota_teraktif["total_pinjaman"]) {
                $anggota_teraktif = $anggota;
            }
        }

        $rata_rata_pinjaman = $total_pinjaman / $total_anggota;
        $persen_aktif       = ($total_aktif / $total_anggota) * 100;
        $persen_nonaktif    = ($total_nonaktif / $total_anggota) * 100;
        ?>

        <!-- Cards Statistik -->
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
                        <h3 class="mt-2 text-warning"><?php echo number_format($rata_rata_pinjaman, 1); ?></h3>
                        <p class="text-muted mb-0">Rata-rata Pinjaman</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">1. Daftar Semua Anggota</h5>
            </div>
            <div class="card-body">
                <p><strong>Total Anggota:</strong> <?php echo $total_anggota; ?> orang</p>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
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
                            <?php foreach ($anggota_list as $anggota): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><code><?php echo $anggota["id"]; ?></code></td>
                                <td><?php echo $anggota["nama"]; ?></td>
                                <td><?php echo $anggota["email"]; ?></td>
                                <td><?php echo $anggota["telepon"]; ?></td>
                                <td><?php echo $anggota["alamat"]; ?></td>
                                <td><?php echo $anggota["tanggal_daftar"]; ?></td>
                                <td>
                                    <?php if ($anggota["status"] == "Aktif"): ?>
                                        <span class="badge bg-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Non-Aktif</span>
                                    <?php endif; ?>
                                </td>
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
                <h5 class="mb-0">2. Anggota dengan Pinjaman Terbanyak</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered" style="max-width: 500px;">
                    <tr><th width="150">ID</th><td><code><?php echo $anggota_teraktif["id"]; ?></code></td></tr>
                    <tr><th>Nama</th><td><?php echo $anggota_teraktif["nama"]; ?></td></tr>
                    <tr><th>Alamat</th><td><?php echo $anggota_teraktif["alamat"]; ?></td></tr>
                    <tr><th>Status</th><td><span class="badge bg-success"><?php echo $anggota_teraktif["status"]; ?></span></td></tr>
                    <tr><th>Total Pinjaman</th><td><strong><?php echo $anggota_teraktif["total_pinjaman"]; ?> kali</strong></td></tr>
                </table>
            </div>
        </div>

        <!-- Filter by Status -->
        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">3. Filter Berdasarkan Status</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Anggota Aktif: <span class="badge bg-success"><?php echo $total_aktif; ?></span></h6>
                        <ul class="list-group">
                            <?php foreach ($anggota_list as $anggota): ?>
                                <?php if ($anggota["status"] == "Aktif"): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong><?php echo $anggota["nama"]; ?></strong><br />
                                        <small class="text-muted"><?php echo $anggota["email"]; ?></small>
                                    </div>
                                    <span class="badge bg-primary"><?php echo $anggota["total_pinjaman"]; ?> pinjaman</span>
                                </li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6>Anggota Non-Aktif: <span class="badge bg-secondary"><?php echo $total_nonaktif; ?></span></h6>
                        <ul class="list-group">
                            <?php foreach ($anggota_list as $anggota): ?>
                                <?php if ($anggota["status"] == "Non-Aktif"): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong><?php echo $anggota["nama"]; ?></strong><br />
                                        <small class="text-muted"><?php echo $anggota["email"]; ?></small>
                                    </div>
                                    <span class="badge bg-secondary"><?php echo $anggota["total_pinjaman"]; ?> pinjaman</span>
                                </li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informasi Array -->
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">4. Informasi Array</h5>
            </div>
            <div class="card-body">
                <ul>
                    <li>Jumlah elemen array: <strong><?php echo count($anggota_list); ?></strong></li>
                    <li>Keys per anggota: <code><?php echo implode(", ", array_keys($anggota_list[0])); ?></code></li>
                    <li>Total pinjaman seluruh anggota: <strong><?php echo $total_pinjaman; ?> kali</strong></li>
                    <li>Persentase aktif: <strong><?php echo number_format($persen_aktif, 1); ?>%</strong></li>
                </ul>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>