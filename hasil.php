<?php
include 'config.php';
$query = mysqli_query($conn, "SELECT h.ranking, s.nama_siswa, h.nilai_v, h.cluster_label, n.C1, n.C2, n.C3, n.C4, n.C5 
                              FROM hasil_spk h 
                              JOIN siswa s ON h.id_siswa = s.id_siswa 
                              JOIN nilai_siswa n ON s.id_siswa = n.id_siswa 
                              ORDER BY h.ranking ASC, h.nilai_v DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Ranking - SPK Produktivitas Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', system-ui, sans-serif; background: #f8fafc; }
        .shell { display: flex; min-height: 100vh; }
        
        .sidebar { width: 240px; background: #1e3a8a; flex-shrink: 0; display: flex; flex-direction: column; padding: 20px 12px; position: fixed; height: 100vh; z-index: 100; }
        .sb-brand { display: flex; align-items: center; gap: 8px; margin-bottom: 28px; padding: 0 4px; }
        .sb-logo { width: 32px; height: 32px; background: #3b82f6; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 500; font-size: 14px; }
        .sb-title { color: #fff; font-size: 11px; font-weight: 500; line-height: 1.3; }
        .sb-subtitle { color: #93c5fd; font-size: 10px; }
        .sb-section { font-size: 9px; font-weight: 500; color: #60a5fa; letter-spacing: .08em; text-transform: uppercase; padding: 0 8px; margin: 16px 0 6px; }
        .nav-item { display: flex; align-items: center; gap: 8px; padding: 8px 10px; border-radius: 8px; font-size: 12px; color: #bfdbfe; text-decoration: none; margin-bottom: 2px; }
        .nav-item i { font-size: 15px; }
        .nav-item.active { background: #1d4ed8; color: #fff; font-weight: 500; }
        .nav-item:hover:not(.active) { background: rgba(255,255,255,.06); color: #fff; }

        .content { flex: 1; margin-left: 240px; padding: 24px; background: #f8fafc; }
        .card-custom { border: 0.5px solid #e2e8f0; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.02); background: white; }
        
        .table-fixed-layout { table-layout: fixed; width: 100%; }
        .table-ranking th { font-weight: 600; font-size: 12px; background-color: #1e293b !important; color: white !important; padding: 14px 10px; white-space: nowrap; }
        .table-ranking td { font-size: 13px; color: #334155; padding: 14px 10px; vertical-align: middle; }

        .badge-rank { font-weight: 700; color: #2563eb; background: #eff6ff; padding: 4px 10px; border-radius: 6px; font-size: 12px; }
        .badge { font-size: 11px; font-weight: 600; border-radius: 20px; padding: 6px 12px !important; white-space: nowrap; }
        .txt-tren { font-weight: 600; font-size: 12px; }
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
        <a href="index.php" class="nav-item"><i class="ti ti-layout-dashboard"></i> Dashboard</a>
        <a href="siswa.php" class="nav-item"><i class="ti ti-user-plus"></i> Input Siswa</a>
        <a href="hasil.php" class="nav-item active"><i class="ti ti-trophy"></i> Hasil Ranking</a>
        <a href="kriteria.php" class="nav-item"><i class="ti ti-scale"></i> Bobot Kriteria</a>
        <a href="tentang.php" class="nav-item"><i class="ti ti-info-circle"></i> Tentang Sistem</a>
    </aside>

    <main class="content">
        <div class="mb-4">
            <h2 style="font-size: 18px; font-weight: 500; color: #1e293b; margin:0;">Hasil Peringkat Kelayakan</h2>
            <p style="font-size: 12px; color: #64748b; margin-top:2px;">Rekomendasi urutan kelayakan siswa hasil integrasi TOPSIS dan klasterisasi K-Means.</p>
        </div>
        
        <div class="card card-custom p-3 table-responsive">
            <table class="table table-fixed-layout table-ranking table-hover align-middle m-0">
                <thead>
                    <tr>
                        <th style="width: 75px;" class="text-center">Peringkat</th>
                        <th style="width: 170px;" class="text-start">Nama Siswa</th>
                        <th style="width: 95px;" class="text-center">Skor Akhir</th>
                        <th style="width: 135px;" class="text-center">Status Klaster</th>
                        <th style="width: 80px;" class="text-center">C1 Akad</th>
                        <th style="width: 85px;" class="text-center">C2 Hadir</th>
                        <th style="width: 80px;" class="text-center">C3 Tugas</th>
                        <th style="width: 80px;" class="text-center">C4 Aktif</th>
                        <th style="width: 85px;" class="text-center">C5 Tren</th>
                    </tr>
                </thead>
                <tbody>
                <?php if(mysqli_num_rows($query) == 0): ?>
                    <tr>
                        <td colspan="9" class="text-muted text-center py-4 small">
                            Belum ada data hasil peringkat. Silakan lakukan kalkulasi terlebih dahulu di menu <b>Input Siswa</b>.
                        </td>
                    </tr>
                <?php endif; ?>

                <?php while($row = mysqli_fetch_assoc($query)): 
                    $badge = "bg-secondary";
                    if($row['cluster_label'] == 'Produktif') $badge = "bg-success-subtle text-success border border-success-subtle";
                    if($row['cluster_label'] == 'Cukup Produktif') $badge = "bg-warning-subtle text-warning-emphasis border border-warning-subtle";
                    if($row['cluster_label'] == 'Kurang Produktif') $badge = "bg-danger-subtle text-danger border border-danger-subtle";
                ?>
                <tr>
                    <td class="text-center"><span class="badge-rank"><?php echo $row['ranking']; ?></span></td>
                    <td class="text-start" style="white-space: normal; word-break: break-word;">
                        <strong><?php echo $row['nama_siswa']; ?></strong>
                    </td>
                    <td class="text-center"><code class="fw-bold text-dark" style="font-size:13px; font-family: monospace;"><?php echo number_format($row['nilai_v'], 4); ?></code></td>
                    <td class="text-center"><span class="badge <?php echo $badge; ?> px-3 py-2"><?php echo $row['cluster_label']; ?></span></td>
                    <td class="text-center fw-semibold"><?php echo $row['C1']; ?></td>
                    <td class="text-center fw-semibold"><?php echo $row['C2']; ?>%</td>
                    <td class="text-center fw-semibold"><?php echo $row['C3']; ?></td>
                    <td class="text-center fw-semibold"><?php echo $row['C4']; ?></td>
                    <td class="text-center">
                        <?php 
                        if($row['C5'] == 3) {
                            echo '<span class="txt-tren text-success">Naik</span>';
                        } elseif($row['C5'] == 2) {
                            echo '<span class="txt-tren text-muted">Tetap</span>';
                        } else {
                            echo '<span class="txt-tren text-danger">Turun</span>';
                        }
                        ?>
                    </td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>