<?php
include 'config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tentang Sistem - SPK Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', system-ui, sans-serif; background: #f8fafc; }
        .shell { display: flex; min-height: 100vh; }
        
        /* SIDEBAR STYLE (Tetap disamakan agar konsisten) */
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
        
        .content { flex: 1; margin-left: 240px; padding: 24px; background: #f8fafc; }
        .card-desc { background: white; border: 0.5px solid #e2e8f0; border-radius: 12px; padding: 24px; margin-bottom: 20px; }
        .badge-method { background: #e0f2fe; color: #0369a1; font-weight: 600; font-size: 11px; padding: 4px 10px; border-radius: 6px; }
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
        <a href="kriteria.php" class="nav-item"><i class="ti ti-scale"></i> Bobot AHP</a>
        <a href="tentang.php" class="nav-item active"><i class="ti ti-info-circle"></i> Tentang Sistem</a>
        
        
    </aside>

    <main class="content">
        <div class="mb-4">
            <h2 style="font-size: 18px; font-weight: 500; color: #1e293b;">Tentang Sistem</h2>
            <p style="font-size: 12px; color: #64748b;">Informasi mengenai metodologi dan tujuan pengembangan sistem pendukung keputusan.</p>
        </div>

        <div class="card-desc">
            <h4 class="h6 fw-bold mb-3 text-dark">Definisi Sistem</h4>
            <p class="text-muted small" style="line-height: 1.6;">
                Aplikasi ini merupakan <b>Sistem Pendukung Keputusan (SPK) Hybrid</b> yang dirancang khusus untuk melakukan penilaian tingkat produktivitas siswa SMK secara objektif. Sistem ini menggabungkan keunggulan metode analisis multikriteria dan teknik klastering data mining untuk menghasilkan rekomendasi keputusan yang akurat bagi para guru dan pihak sekolah.
            </p>
        </div>

        <div class="card-desc">
            <h4 class="h6 fw-bold mb-3 text-dark">Kombinasi Algoritma & Metode Hybrid</h4>
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="p-3 border rounded" style="background: #fafafa;">
                        <span class="badge-method mb-2 d-inline-block">1. AHP (Analytic Hierarchy Process)</span>
                        <p class="text-muted card-text" style="font-size: 11px; line-height: 1.5; margin: 0;">
                            Digunakan untuk menentukan pembobotan prioritas dari setiap kriteria penilaian (Akademik, Kehadiran, Tugas, Keaktifan, Tren) lewat matriks perbandingan berpasangan guna memastikan penilaian tetap konsisten.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 border rounded" style="background: #fafafa;">
                        <span class="badge-method mb-2 d-inline-block">2. TOPSIS (Technique for Order Preference...)</span>
                        <p class="text-muted card-text" style="font-size: 11px; line-height: 1.5; margin: 0;">
                            Digunakan untuk menghitung nilai preferensi kelayakan akhir siswa berdasarkan jarak solusi ideal positif dan solusi ideal negatif, sehingga menghasilkan urutan ranking rekomendasi yang adil.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 border rounded" style="background: #fafafa;">
                        <span class="badge-method mb-2 d-inline-block">3. K-Means Clustering</span>
                        <p class="text-muted card-text" style="font-size: 11px; line-height: 1.5; margin: 0;">
                            Digunakan untuk mengelompokkan siswa secara otomatis ke dalam 3 klaster kategori produktivitas (Kategori: Produktif, Cukup Produktif, dan Kurang Produktif) berdasarkan performa skor akhir mereka.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

</body>
</html>