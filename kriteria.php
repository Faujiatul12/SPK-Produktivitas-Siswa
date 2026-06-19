<?php
include 'config.php';
$query = mysqli_query($conn, "SELECT * FROM kriteria ORDER BY id_kriteria ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bobot Kriteria - SPK Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', system-ui, sans-serif; background: #f8fafc; }
        .shell { display: flex; min-height: 100vh; }
        
        /* SIDEBAR STYLE COCOK DENGAN DESIGN BARU */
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
        .sb-footer { margin-top: auto; padding: 12px 8px 0; border-top: 1px solid rgba(255,255,255,.08); }
        .cr-pill { background: #dcfce7; color: #166534; font-size: 10px; font-weight: 500; padding: 3px 8px; border-radius: 20px; display: inline-block; margin-top: 6px; }
        
        /* CONTENT STYLE */
        .content { flex: 1; margin-left: 240px; padding: 24px; background: #f8fafc; }
        .card-custom { border: 0.5px solid #e2e8f0; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.02); background: white; }
        .table th { font-weight: 600; font-size: 12px; background-color: #1e293b !important; color: white !important; }
        .table td { font-size: 12px; color: #334155; }
        .badge { font-size: 10px; font-weight: 500; }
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
        <a href="hasil.php" class="nav-item"><i class="ti ti-trophy"></i> Hasil Ranking</a>
        <a href="kriteria.php" class="nav-item active"><i class="ti ti-scale"></i> Bobot Kriteria</a>
        <a href="tentang.php" class="nav-item"><i class="ti ti-info-circle"></i> Tentang Sistem</a>
        
    </aside>

    <main class="content">
        <div class="mb-4">
            <h2 style="font-size: 18px; font-weight: 500; color: #1e293b; margin:0;">Matriks Kriteria Berbobot (AHP)</h2>
            <p style="font-size: 12px; color: #64748b; margin-top:2px;">Nilai kontribusi prioritas kriteria yang didapatkan melalui komparasi berpasangan AHP.</p>
        </div>

        <div class="card card-custom p-3 table-responsive">
            <table class="table table-hover align-middle m-0 text-center">
                <thead>
                    <tr>
                        <th style="width: 80px;">ID</th>
                        <th class="text-start">Nama Kriteria</th>
                        <th>Nilai Kontribusi (Wi)</th>
                        <th>Persentase</th>
                        <th>Tipe</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($query)): ?>
                    <tr>
                        <td><b><?php echo $row['id_kriteria']; ?></b></td>
                        <td class="text-start"><?php echo $row['nama_kriteria']; ?></td>
                        <td><code class="text-primary fw-bold" style="font-size:12px; font-family:monospace;"><?php echo $row['bobot']; ?></code></td>
                        <td><b><?php echo $row['bobot']*100; ?>%</b></td>
                        <td><span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-2 py-1"><?php echo strtoupper($row['tipe']); ?></span></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

</body>
</html>