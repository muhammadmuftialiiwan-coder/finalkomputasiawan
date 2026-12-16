<?php
$host = 'db';
$user = 'lms_user';
$pass = 'lms_pass123';
$db   = 'elearning_db';

$conn = @new mysqli($host, $user, $pass, $db);
$db_status = $conn->connect_error ? "Menunggu Inisialisasi DB..." : "Terhubung ke MariaDB (Node Storage)";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal e-Learning Kampus - Kelompok 4</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; margin: 0; padding: 0; color: #1e293b; }
        header { background: #0f4c81; color: white; padding: 24px 40px; }
        .badge { background: #10b981; color: white; padding: 4px 12px; border-radius: 99px; font-size: 13px; display: inline-block; margin-top: 8px; }
        .container { max-width: 960px; margin: 30px auto; padding: 0 20px; }
        .card { background: white; border-radius: 10px; padding: 20px 24px; margin-bottom: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; }
        .course { border-left: 4px solid #0f4c81; padding-left: 14px; }
        .meta { font-size: 13px; color: #64748b; }
    </style>
</head>
<body>
    <header>
        <h1>Portal e-Learning Kampus (High Availability)</h1>
        <p>Proyek Akhir Analisis dan Desain Sistem &mdash; Paket D (Kelompok 4)</p>
        <span class="badge">Dilayani oleh Container: <?php echo gethostname(); ?></span>
    </header>
    <div class="container">
        <div class="card">
            <h3>Status Infrastruktur Klaster</h3>
            <p><strong>Database:</strong> <?php echo $db_status; ?></p>
            <p><strong>Jaringan Internal:</strong> <code>lms_overlay</code> (Docker Swarm 2 Node)</p>
        </div>
        <div class="card">
            <h3>Daftar Mata Kuliah Aktif</h3>
            <div class="grid">
                <div class="course">
                    <h4>Analisis dan Desain Sistem</h4>
                    <p class="meta">Kode: IF-401 &bull; Dosen: Tim Pengampu</p>
                    <p>Modul arsitektur sistem terdistribusi, UML, dan perancangan skalabilitas.</p>
                </div>
                <div class="course">
                    <h4>Komputasi Awan & Virtualisasi</h4>
                    <p class="meta">Kode: IF-402 &bull; Status: Ujian Berlangsung</p>
                    <p>Orkestrasi container menggunakan Docker Swarm dan manajemen load balancing.</p>
                </div>
                <div class="course">
                    <h4>Keamanan Jaringan Komputer</h4>
                    <p class="meta">Kode: IF-403 &bull; Materi Minggu 14</p>
                    <p>Isolasi overlay network dan hardening firewall UFW pada multi-node server.</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
