<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal PPDB - SMU X</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
    <header class="header">
        <div class="header-container">
            <a href="index.php" class="brand">
                <div class="brand-icon">🏫</div>
                <div class="brand-text">
                    <h1>Portal PPDB Online</h1>
                    <span>SMU Negeri X Jakarta Raya</span>
                </div>
            </a>
            <div class="nav-links">
                <a href="index.php" class="active">Informasi & Pendaftar</a>
                <a href="tambah.php">Daftar Sekarang</a>
                <a href="admin.php">Login Panitia</a>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="card-panel" style="background: linear-gradient(to right, #1e3a8a, #3b82f6); color: white; margin-bottom: 2rem;">
            <h2 style="font-size: 2rem; margin-bottom: 10px;">Selamat Datang Calon Peserta Didik Baru</h2>
            <p style="font-size: 1.1rem; opacity: 0.9; margin-bottom: 20px;">Pendaftaran Tahun Ajaran 2026/2027 telah dibuka. Segera daftarkan diri Anda!</p>
            <a href="tambah.php" class="btn btn-warning" style="font-size: 1.1rem; padding: 12px 24px;">Daftar Sekarang</a>
        </div>

        <h3 style="color: var(--primary); font-size: 1.5rem; border-bottom: 3px solid var(--secondary); padding-bottom: 10px; display: inline-block;">Data Pendaftar Terbaru</h3>
        
        <div class="student-grid">
            <?php
            include 'koneksi.php';
            $query = "SELECT c.*, j.nama_jurusan, jp.nama_jalur 
                      FROM calon_siswa c 
                      JOIN jurusan j ON c.id_jurusan = j.id_jurusan 
                      JOIN jalur_pendaftaran jp ON c.id_jalur = jp.id_jalur 
                      ORDER BY c.id_siswa DESC";
            $result = mysqli_query($koneksi, $query);
            
            if(mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    $img_src = !empty($row['pas_foto']) ? htmlspecialchars($row['pas_foto']) : "https://placehold.co/150x200/e2e8f0/64748b?text=Foto";
                    
                    echo "<div class='student-card'>";
                    echo "<div class='student-photo'><img src='$img_src' alt='Foto' onerror=\"this.src='https://placehold.co/150x200/e2e8f0/64748b?text=No+Foto'\"></div>";
                    echo "<div class='student-info'>";
                    echo "<div class='student-name'>".htmlspecialchars($row['nama_lengkap'])."</div>";
                    echo "<div class='student-nisn'>NISN: ".htmlspecialchars($row['nisn'])."</div>";
                    
                    echo "<div class='student-detail'>";
                    echo "<div><strong>Asal:</strong> ".htmlspecialchars($row['asal_sekolah'])."</div>";
                    echo "<div style='margin-top:8px;'><span class='badge'>".htmlspecialchars($row['nama_jurusan'])."</span></div>";
                    echo "<div style='margin-top:4px;'><span class='badge badge-jalur'>Jalur: ".htmlspecialchars($row['nama_jalur'])."</span></div>";
                    echo "</div>"; // end detail
                    
                    echo "</div>"; // end info
                    echo "</div>"; // end card
                }
            } else {
                echo "<div style='grid-column: 1 / -1; background: white; padding: 3rem; text-align: center; border-radius: 8px; color: var(--text-muted); border: 1px solid var(--border);'>Belum ada calon siswa yang mendaftar.</div>";
            }
            ?>
        </div>
    </div>

    <!-- Bottom Nav untuk Mobile -->
    <div class="bottom-nav">
        <a href="index.php" class="active"><i>📋</i>Info</a>
        <a href="tambah.php"><i>✍️</i>Daftar</a>
        <a href="admin.php"><i>🔐</i>Panitia</a>
    </div>
</body>
</html>
