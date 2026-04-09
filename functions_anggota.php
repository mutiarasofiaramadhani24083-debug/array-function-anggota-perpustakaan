<?php
// ========== LIBRARY FUNCTIONS ANGGOTA PERPUSTAKAAN ==========

// 1. Hitung total anggota
function hitung_total_anggota($anggota_list) {
    return count($anggota_list);
}

// 2. Hitung anggota aktif
function hitung_anggota_aktif($anggota_list) {
    $aktif = 0;
    foreach ($anggota_list as $anggota) {
        if ($anggota["status"] == "Aktif") {
            $aktif++;
        }
    }
    return $aktif;
}

// 3. Hitung rata-rata pinjaman
function hitung_rata_rata_pinjaman($anggota_list) {
    if (count($anggota_list) == 0) return 0;

    $total = 0;
    foreach ($anggota_list as $anggota) {
        $total += $anggota["total_pinjaman"];
    }
    return $total / count($anggota_list);
}

// 4. Cari anggota by ID
function cari_anggota_by_id($anggota_list, $id) {
    foreach ($anggota_list as $anggota) {
        if ($anggota["id"] == $id) {
            return $anggota;
        }
    }
    return null;
}

// 5. Cari anggota teraktif (pinjaman terbanyak)
function cari_anggota_teraktif($anggota_list) {
    if (count($anggota_list) == 0) return null;

    $teraktif = $anggota_list[0];
    foreach ($anggota_list as $anggota) {
        if ($anggota["total_pinjaman"] > $teraktif["total_pinjaman"]) {
            $teraktif = $anggota;
        }
    }
    return $teraktif;
}

// 6. Filter anggota by status
function filter_by_status($anggota_list, $status) {
    $hasil = [];
    foreach ($anggota_list as $anggota) {
        if ($anggota["status"] == $status) {
            $hasil[] = $anggota;
        }
    }
    return $hasil;
}

// 7. Validasi email sederhana
function validasi_email($email) {
    if (empty($email)) return false;
    if (strpos($email, "@") === false) return false;
    if (strpos($email, ".") === false) return false;
    return true;
}

// 8. Format tanggal ke format Indonesia
function format_tanggal_indo($tanggal) {
    $bulan = [
        "01" => "Januari", "02" => "Februari", "03" => "Maret",
        "04" => "April",   "05" => "Mei",       "06" => "Juni",
        "07" => "Juli",    "08" => "Agustus",   "09" => "September",
        "10" => "Oktober", "11" => "November",  "12" => "Desember"
    ];

    $parts = explode("-", $tanggal);
    if (count($parts) != 3) return $tanggal;

    $tgl  = $parts[2];
    $bln  = $bulan[$parts[1]] ?? $parts[1];
    $thn  = $parts[0];

    return "$tgl $bln $thn";
}

// Sort anggota by nama A-Z
function sort_by_nama($anggota_list) {
    $sorted = $anggota_list;
    usort($sorted, function($a, $b) {
        return strcmp($a["nama"], $b["nama"]);
    });
    return $sorted;
}

// Search anggota by nama (partial match)
function cari_by_nama($anggota_list, $keyword) {
    $hasil = [];
    foreach ($anggota_list as $anggota) {
        if (stripos($anggota["nama"], $keyword) !== false) {
            $hasil[] = $anggota;
        }
    }
    return $hasil;
}

// badge status anggota
function badge_status_anggota($status) {
    if ($status == "Aktif") {
        return '<span class="badge bg-success">Aktif</span>';
    } else {
        return '<span class="badge bg-secondary">Non-Aktif</span>';
    }
}
?>