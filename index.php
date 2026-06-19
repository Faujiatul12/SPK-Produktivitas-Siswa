<?php
include 'config.php';

// 1. Ambil info jumlah total siswa
$r_s = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as tot FROM `siswa`"));
$total_siswa = $r_s['tot'];

// 2. Ambil data nilai tertinggi dan nama siswa yang bersangkutan dari hasil perhitungan
$r_max = mysqli_fetch_assoc(mysqli_query($conn, "SELECT h.nilai_v, s.nama_siswa FROM `hasil_spk` h JOIN `siswa` s ON h.id_siswa = s.id_siswa ORDER BY h.nilai_v DESC LIMIT 1"));
$skor_tertinggi = $r_max ? number_format($r_max['nilai_v'], 2) : "0.00";
$nama_tertinggi = $r_max ? $r_max['nama_siswa'] : "Belum ada data";

// 3. Ambil rata-rata skor preferensi sistem
$r_avg = mysqli_fetch_assoc(mysqli_query($conn, "SELECT AVG(nilai_v) as avg_v FROM hasil_spk"));
$rata_skor = $r_avg['avg_v'] ? number_format($r_avg['avg_v'], 2) : "0.00";

// 4. Cek apakah database hasil hitungan masih kosong atau sudah siap
$cek_hasil = mysqli_num_rows(mysqli_query($conn, "SELECT 1 FROM hasil_spk LIMIT 1"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SPK Siswa - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', system-ui, sans-serif; background: #f8fafc; }
        
        .shell { display: flex; min-height: 100vh; }
        
        /* SIDEBAR BERDASARKAN DESAIN BARU */
        .sidebar { width: 240px; background: #1e3a8a; flex-shrink: 0; display: flex; flex-direction: column; padding: 20px 12px; position: fixed; height: 100vh; }
        .sb-brand { display: flex; align-items: center; gap: 8px; margin-bottom: 28px; padding: 0 4px; }
        .sb-logo { width: 32px; height: 32px; background: #3b82f6; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 500; font-size: 14px; }
        .sb-title { color: #fff; font-size: 13px; font-weight: 500; line-height: 1.3; }
        .sb-subtitle { color: #93c5fd; font-size: 10px; }
        .sb-section { font-size: 9px; font-weight: 500; color: #60a5fa; letter-spacing: .08em; text-transform: uppercase; padding: 0 8px; margin: 16px 0 6px; }
        
        .nav-item { display: flex; align-items: center; gap: 8px; padding: 8px 10px; border-radius: 8px; font-size: 12px; color: #bfdbfe; text-decoration: none; margin-bottom: 2px; }
        .nav-item i { font-size: 15px; }
        .nav-item.active { background: #1d4ed8; color: #fff; font-weight: 500; }
        .nav-item:hover:not(.active) { background: rgba(255,255,255,.06); color: #fff; }
        
        /* CONTENT STYLING */
        .content { flex: 1; margin-left: 240px; padding: 24px; background: #f8fafc; }
        .topbar { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px; }
        .topbar h2 { font-size: 18px; font-weight: 500; color: #1e293b; }
        .topbar p { font-size: 12px; color: #64748b; margin-top: 2px; }
        
        .btn-primary { background: #2563eb; color: #fff; border: none; padding: 8px 16px; border-radius: 8px; font-size: 12px; font-weight: 500; cursor: pointer; display: flex; align-items: center; gap: 6px; text-decoration: none; }
        .btn-primary:hover { background: #1d4ed8; color: #fff; }
        
        /* CARD STATS */
        .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 20px; }
        .stat { background: #fff; border: 0.5px solid #e2e8f0; border-radius: 10px; padding: 14px 16px; }
        .stat-label { font-size: 11px; color: #64748b; margin-bottom: 6px; }
        .stat-val { font-size: 24px; font-weight: 500; color: #1e293b; line-height: 1; }
        .stat-sub { font-size: 10px; color: #64748b; margin-top: 3px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .stat.blue { border-left: 3px solid #3b82f6; }
        .stat.green { border-left: 3px solid #16a34a; }
        .stat.amber { border-left: 3px solid #d97706; }
    </style>
</head>
<body>

<div class="shell">
    <aside class="sidebar">
        <div class="sb-brand">
            <div class="sb-logo">S</div>
            <div>
                <div class="sb-title">SPK</div>
                <div class="sb-subtitle">Produktivitas Siswa</div>
            </div>
        </div>
        
        <div class="sb-section">Menu</div>
        <a href="index.php" class="nav-item active"><i class="ti ti-layout-dashboard"></i> Dashboard</a>
        <a href="siswa.php" class="nav-item"><i class="ti ti-user-plus"></i> Input Siswa</a>
        <a href="hasil.php" class="nav-item"><i class="ti ti-trophy"></i> Hasil Ranking</a>
        <a href="kriteria.php" class="nav-item"><i class="ti ti-scale"></i> Bobot Kriteria</a>
        <a href="tentang.php" class="nav-item"><i class="ti ti-info-circle"></i> Tentang Sistem</a>
    </aside>

    <main class="content">
        <div class="topbar">
            <div>
                <h2>Dashboard SPK</h2>
                <p>Sistem Pendukung Keputusan penilaian produktivitas siswa SMK</p>
            </div>
            <a href="siswa.php" class="btn-primary"><i class="ti ti-plus" style="font-size:14px"></i> Input Siswa Baru</a>
        </div>

        <div class="stats">
            <div class="stat blue">
                <div class="stat-label">Total Siswa</div>
                <div class="stat-val"><?php echo $total_siswa; ?></div>
                <div class="stat-sub">Data tersimpan</div>
            </div>
            <div class="stat green">
                <div class="stat-label">Skor Tertinggi</div>
                <div class="stat-val"><?php echo $skor_tertinggi; ?></div>
                <div class="stat-sub text-uppercase"><?php echo $nama_tertinggi; ?></div>
            </div>
            <div class="stat amber">
                <div class="stat-label">Rata-rata Skor</div>
                <div class="stat-val"><?php echo $rata_skor; ?></div>
                <div class="stat-sub">TOPSIS preference</div>
            </div>
            <div class="stat blue">
                <div class="stat-label">Cluster K-Means</div>
                <div class="stat-val">3</div>
                <div class="stat-sub">Kelompok produktivitas</div>
            </div>
        </div>

        <div class="alert <?php echo $cek_hasil ? 'alert-success' : 'alert-warning'; ?> small" role="alert" style="border-radius: 8px;">
            <i class="ti ti-info-circle"></i> 
            <?php echo $cek_hasil ? 'Perhitungan selesai! Data ranking & klaster produktivitas siswa sudah berhasil dimuat.' : 'Belum ada data hasil peringkat yang dihitung. Silakan isi data di menu Input Siswa.'; ?>
        </div>
    </main>
</div>

</body>
</html>