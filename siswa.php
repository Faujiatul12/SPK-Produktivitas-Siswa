<?php
include 'config.php';

// 1. JIKA INPUT MANUAL SATU PER SATU
if (isset($_POST['add'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_siswa']);
    $c1 = $_POST['c1']; $c2 = $_POST['c2']; $c3 = $_POST['c3']; $c4 = $_POST['c4']; $c5 = $_POST['c5'];
    
    // Cek berapa jumlah siswa yang ada di database saat ini sebelum menyimpan data baru
    $hitung_siswa = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM siswa"));
    
     if ($hitung_siswa['total'] >= 5) {
        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0");
        mysqli_query($conn, "TRUNCATE TABLE hasil_spk");
        mysqli_query($conn, "TRUNCATE TABLE nilai_siswa");
        mysqli_query($conn, "TRUNCATE TABLE siswa");
        mysqli_query($conn, "UPDATE status_model SET is_trained = 0 WHERE id = 1");
        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1");
    } else {
        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0");
        mysqli_query($conn, "UPDATE status_model SET is_trained = 0 WHERE id = 1");
        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1");
    }
    
    mysqli_query($conn, "INSERT INTO siswa (id_kelas, nama_siswa) VALUES (1, '$nama')");
    $id_s = mysqli_insert_id($conn);
    mysqli_query($conn, "INSERT INTO nilai_siswa (id_siswa, C1, C2, C3, C4, C5) VALUES ('$id_s', '$c1', '$c2', '$c3', '$c4', '$c5')");
    
    header("Location: siswa.php?msg=success"); 
    exit();
}

// 2. JIKA INPUT VIA FILE EXCEL (.CSV)
if (isset($_POST['upload_file'])) {
    if ($_FILES['file_siswa']['name']) {
        $filename = $_FILES['file_siswa']['tmp_name'];
        $file = fopen($filename, "r");
        
        fgetcsv($file); // Lewati header CSV
        
        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0");
        mysqli_query($conn, "TRUNCATE TABLE hasil_spk");
        mysqli_query($conn, "TRUNCATE TABLE nilai_siswa");
        mysqli_query($conn, "TRUNCATE TABLE siswa");
        mysqli_query($conn, "UPDATE status_model SET is_trained = 0 WHERE id = 1");
        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1");

        $baris = 1;
        $data_valid = true;
        $baris_error = 0;

        while (($data = fgetcsv($file, 1000, ",")) !== FALSE) {
            $baris++;
            $nama = mysqli_real_escape_string($conn, $data[0]); 
            $c1 = isset($data[1]) ? trim($data[1]) : ''; 
            $c2 = isset($data[2]) ? trim($data[2]) : ''; 
            $c3 = isset($data[3]) ? trim($data[3]) : ''; 
            $c4 = isset($data[4]) ? trim($data[4]) : ''; 
            $c5 = isset($data[5]) ? trim($data[5]) : ''; 

            if(!empty($nama)) {
                if (!is_numeric($c1) || !is_numeric($c2) || !is_numeric($c3) || !is_numeric($c4) || !is_numeric($c5)) {
                    $data_valid = false;
                    $baris_error = $baris;
                    break;
                }

                mysqli_query($conn, "INSERT INTO siswa (id_kelas, nama_siswa) VALUES (1, '$nama')");
                $id_s = mysqli_insert_id($conn);
                mysqli_query($conn, "INSERT INTO nilai_siswa (id_siswa, C1, C2, C3, C4, C5) VALUES ('$id_s', '$c1', '$c2', '$c3', '$c4', '$c5')");
            }
        }
        fclose($file);
        
        if (!$data_valid) {
            mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0");
            mysqli_query($conn, "TRUNCATE TABLE nilai_siswa");
            mysqli_query($conn, "TRUNCATE TABLE siswa");
            mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1");

            echo "<script>
                alert('Gagal Mengunggah Berkas! Format data pada baris ke-$baris_error tidak sesuai kriteria.');
                window.location.href='siswa.php';
            </script>";
            exit();
        } else {
            header("Location: proses_prediksi.php?id_kelas=1");
            exit();
        }
    }
}

$status = mysqli_fetch_assoc(mysqli_query($conn, "SELECT is_trained FROM status_model WHERE id=1"));
$list_siswa = mysqli_query($conn, "SELECT s.id_siswa, s.nama_siswa, n.C1, n.C2, n.C3, n.C4, n.C5 FROM siswa s JOIN nilai_siswa n ON s.id_siswa = n.id_siswa");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Siswa & Penilaian - SPK Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', system-ui, sans-serif; background: #f8fafc; }
        .shell { display: flex; min-height: 100vh; }
        
        /* SIDEBAR STYLE COCOK DENGAN DESIGN BARU */
        .sidebar { width: 240px; background: #1e3a8a; flex-shrink: 0; display: flex; flex-direction: column; padding: 20px 12px; position: fixed; height: 100vh; z-index: 100; }
        .sb-brand { display: flex; align-items: center; gap: 8px; margin-bottom: 28px; padding: 0 4px; }
        .sb-logo { width: 32px; height: 32px; background: #3b82f6; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 500; font-size: 14px; }
        .sb-title { color: #fff; font-size: 13px; font-weight: 500; line-height: 1.3; }
        .sb-subtitle { color: #93c5fd; font-size: 10px; }
        .sb-section { font-size: 9px; font-weight: 500; color: #60a5fa; letter-spacing: .08em; text-transform: uppercase; padding: 0 8px; margin: 16px 0 6px; }
        .nav-item { display: flex; align-items: center; gap: 8px; padding: 8px 10px; border-radius: 8px; font-size: 12px; color: #bfdbfe; text-decoration: none; margin-bottom: 2px; }
        .nav-item i { font-size: 15px; }
        .nav-item.active { background: #1d4ed8; color: #fff; font-weight: 500; }
        .nav-item:hover:not(.active) { background: rgba(255,255,255,.06); color: #fff; }
        
        /* CONTENT STYLE */
        .content { flex: 1; margin-left: 240px; padding: 24px; background: #f8fafc; }
        .card-custom { border: 0.5px solid #e2e8f0; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.02); background: white; }
        .table th { font-weight: 600; font-size: 12px; background-color: #1e293b !important; color: white !important; }
        .table td { font-size: 12px; color: #334155; }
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
        <a href="siswa.php" class="nav-item active"><i class="ti ti-user-plus"></i> Input Siswa</a>
        <a href="hasil.php" class="nav-item"><i class="ti ti-trophy"></i> Hasil Ranking</a>
        <a href="kriteria.php" class="nav-item"><i class="ti ti-scale"></i> Bobot AHP</a>
        <a href="tentang.php" class="nav-item"><i class="ti ti-info-circle"></i> Tentang Sistem</a>
    </aside>

    <main class="content">
        <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
                <h2 style="font-size: 18px; font-weight: 500; color: #1e293b; margin:0;">Basis Data Siswa</h2>
                <p style="font-size: 12px; color: #64748b; margin-top:2px;">Manajemen penginputan nilai dan rekam jejak penilaian siswa.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="reset_siswa.php" class="btn btn-danger fw-semibold btn-sm shadow-sm d-flex align-items-center gap-1" onclick="return confirm('Apakah Anda yakin ingin menghapus semua data lama dan memulai input sesi data baru?')">
                    <i class="ti ti-refresh" style="font-size:14px"></i> Mulai Sesi Baru (Reset)
                </a>
                <button class="btn btn-primary fw-semibold btn-sm shadow-sm d-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="ti ti-plus" style="font-size:14px"></i> Input Satu-Satu
                </button>
                <button class="btn btn-success fw-semibold btn-sm shadow-sm d-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#uploadModal">
                    <i class="ti ti-file-upload" style="font-size:14px"></i> Upload File Nilai
                </button>
            </div>
        </div>

        <div class="card card-custom p-4 mb-4 border-start border-success border-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h5 class="h6 fw-bold text-dark mb-1">Lakukan Penentuan Rekomendasi</h5>
                    <p class="text-muted small mb-0">Klik tombol di samping untuk memproses perhitungan peringkat dan klasterisasi otomatis menggunakan basis data terbaru saat ini.</p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <a href="proses_prediksi.php?id_kelas=1" class="btn btn-success fw-bold shadow-sm w-100 btn-sm py-2">
                        <i class="ti ti-rocket"></i> HITUNG REKOMENDASI PERINGKAT
                    </a>
                </div>
            </div>
        </div>

        <div class="card card-custom p-3 table-responsive">
            <table class="table table-striped text-center align-middle m-0">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th class="text-start">Nama Lengkap</th>
                        <th>Akademik</th>
                        <th>Kehadiran</th>
                        <th>Tugas</th>
                        <th>Keaktifan</th>
                        <th>Tren Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($list_siswa) == 0): ?>
                        <tr><td colspan="7" class="text-muted py-4 small">Belum ada entri data siswa. Gunakan tombol di atas untuk menambah data.</td></tr>
                    <?php endif; ?>
                    <?php $n=1; while($r=mysqli_fetch_assoc($list_siswa)): ?>
                    <tr>
                        <td><?php echo $n++; ?></td>
                        <td class="text-start"><b><?php echo $r['nama_siswa']; ?></b></td>
                        <td><?php echo $r['C1']; ?></td>
                        <td><?php echo $r['C2']; ?>%</td>
                        <td><?php echo $r['C3']; ?></td>
                        <td><?php echo $r['C4']; ?></td>
                        <td>
                            <?php 
                                if($r['C5'] == 3) echo '<span class="text-success fw-medium">↑ Naik</span>';
                                elseif($r['C5'] == 2) echo '<span class="text-secondary">→ Tetap</span>';
                                else echo '<span class="text-danger">↓ Turun</span>';
                            ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" class="modal-content" style="border-radius:12px;">
      <div class="modal-header">
          <h5 class="modal-title h6 fw-bold">Entri Nilai Kriteria Siswa</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
            <div class="mb-3">
                <label class="form-label fw-semibold small">Nama Lengkap Siswa</label>
                <input type="text" name="nama_siswa" class="form-control form-control-sm" placeholder="Contoh: Ahmad Fauzi" required>
            </div>
            <div class="row">
                <div class="col-6 mb-3">
                    <label class="form-label fw-semibold small">Nilai Academic (C1)</label>
                    <input type="number" step="0.01" name="c1" class="form-control form-control-sm" placeholder="Skala 0-100" required>
                </div>
                <div class="col-6 mb-3">
                    <label class="form-label fw-semibold small">Persentase Kehadiran (C2)</label>
                    <input type="number" step="0.01" name="c2" class="form-control form-control-sm" placeholder="Skala 0-100" required>
                </div>
                <div class="col-6 mb-3">
                    <label class="form-label fw-semibold small">Rata-rata Nilai Tugas (C3)</label>
                    <input type="number" step="0.01" name="c3" class="form-control form-control-sm" placeholder="Skala 0-100" required>
                </div>
                <div class="col-6 mb-3">
                    <label class="form-label fw-semibold small">Skor Keaktifan Kelas (C4)</label>
                    <input type="number" step="0.01" name="c4" class="form-control form-control-sm" placeholder="Contoh: 3.5" required>
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label fw-semibold small">Tren Perkembangan Nilai (C5)</label>
                    <select name="c5" class="form-select form-select-sm" required>
                        <option value="" disabled selected>— Pilih Tren Nilai —</option>
                        <option value="3">3 — Mengalami Peningkatan</option>
                        <option value="2">2 — Stabil / Tetap</option>
                        <option value="1">1 — Mengalami Penurunan</option>
                    </select>
                </div>
            </div>
      </div>
      <div class="modal-footer p-2 border-top-0">
          <button type="submit" name="add" class="btn btn-primary w-100 fw-bold btn-sm py-2">Simpan Entri Siswa</button>
      </div>
    </form>
  </div>
</div>

<div class="modal fade" id="uploadModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" enctype="multipart/form-data" class="modal-content" style="border-radius:12px;">
      <div class="modal-header">
            <h5 class="modal-title h6 fw-bold">Unggah File Nilai Siswa (.csv)</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
            <p class="text-muted" style="font-size:11px; line-height:1.5;">Pastikan format file Excel Anda sudah di-<i>Save As</i> sebagai <b>CSV (Comma Delimited)</b> dengan urutan susunan kolom tanpa header:<br>
            <code>Nama Siswa, Nilai Akademik, Persentase Kehadiran, Nilai Tugas, Skor Keaktifan, Skor Tren Nilai</code></p>
            <div class="mb-2">
                <label class="form-label fw-semibold small">Pilih Berkas CSV</label>
                <input type="file" name="file_siswa" class="form-control form-control-sm" accept=".csv" required>
            </div>
      </div>
      <div class="modal-footer p-2 border-top-0">
            <button type="submit" name="upload_file" class="btn btn-success w-100 fw-bold btn-sm py-2">Unggah & Tentukan Peringkat</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>