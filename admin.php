<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin PPDB - SMU X</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
    <header class="header">
        <div class="header-container">
            <a href="index.php" class="brand">
                <div class="brand-icon">⚙️</div>
                <div class="brand-text">
                    <h1>Dashboard Panitia</h1>
                    <span>Sistem Informasi PPDB</span>
                </div>
            </a>
            <div class="nav-links">
                <a href="index.php">Informasi Pendaftar</a>
                <a href="tambah.php">Input Data Baru</a>
                <a href="admin.php" class="active">Kelola Data</a>
            </div>
        </div>
    </header>

    <div class="container">
        <div id="notif-box"></div>

        <div class="card-panel">
            <div class="table-header">
                <h2>Manajemen Data Pendaftar</h2>
                <a href="tambah.php" class="btn btn-primary">➕ Tambah Calon Siswa</a>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Pas Foto</th>
                            <th>NISN & Nama Lengkap</th>
                            <th>Jalur & Jurusan</th>
                            <th>Asal Sekolah</th>
                            <th>Tanggal Lahir</th>
                            <th style="text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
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
                                $img_src = !empty($row['pas_foto']) ? htmlspecialchars($row['pas_foto']) : "https://placehold.co/100x133/e2e8f0/64748b?text=No+Foto";
                                
                                echo "<tr id='row-".$row['id_siswa']."'>";
                                
                                echo "<td><img src='$img_src' style='width:50px; height:66px; object-fit:cover; border-radius:4px; border:1px solid #ccc;' onerror=\"this.src='https://placehold.co/100x133/e2e8f0/64748b?text=No'\"></td>";
                                
                                echo "<td>
                                        <div style='font-weight:600; font-size:1.05rem; color:var(--primary);'>".htmlspecialchars($row['nama_lengkap'])."</div>
                                        <div style='font-family:monospace; color:var(--text-muted); font-size:0.9rem;'>".htmlspecialchars($row['nisn'])."</div>
                                      </td>";
                                
                                echo "<td>
                                        <div class='badge badge-jalur' style='margin-bottom:4px;'>".htmlspecialchars($row['nama_jalur'])."</div><br>
                                        <div class='badge'>".htmlspecialchars($row['nama_jurusan'])."</div>
                                      </td>";
                                
                                echo "<td>".htmlspecialchars($row['asal_sekolah'])."</td>";
                                
                                $tgl = date('d-m-Y', strtotime($row['tanggal_lahir']));
                                echo "<td>$tgl<br><small style='color:var(--text-muted)'>(".$row['jenis_kelamin'].")</small></td>";
                                
                                echo "<td style='text-align: center;'>";
                                echo "<div style='display: flex; gap: 6px; justify-content: center; flex-wrap: wrap;'>";
                                echo "<a href='edit.php?id=".$row['id_siswa']."' class='btn btn-warning btn-sm'>✏️ Edit</a>";
                                echo "<button class='btn btn-danger btn-sm btn-hapus' data-id='".$row['id_siswa']."'>🗑️ Hapus</button>";
                                echo "</div>";
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' style='text-align:center; padding:3rem; color:var(--text-muted);'>Data calon siswa masih kosong.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div class="modal-overlay" id="deleteModal">
        <div class="modal-box">
            <h3 style="font-size:1.5rem; color:var(--danger);">Konfirmasi Hapus</h3>
            <p style="color: var(--text-muted); margin-bottom: 2rem;">Data pendaftar ini akan dihapus permanen. Lanjutkan?</p>
            <div style="display: flex; gap: 10px; justify-content: center;">
                <button class="btn btn-secondary" onclick="$('#deleteModal').hide()" style="flex:1;">Batal</button>
                <button class="btn btn-danger" id="confirmDeleteBtn" style="flex:1;">Ya, Hapus</button>
            </div>
        </div>
    </div>

    <!-- Bottom Nav untuk Mobile -->
    <div class="bottom-nav">
        <a href="index.php"><i>📋</i>Info</a>
        <a href="tambah.php"><i>✍️</i>Daftar</a>
        <a href="admin.php" class="active"><i>🔐</i>Panitia</a>
    </div>

    <script>
        $(document).ready(function() {
            var deleteId = null;
            
            $('.btn-hapus').click(function() {
                deleteId = $(this).data('id');
                $('#deleteModal').css('display', 'flex');
            });

            $('#confirmDeleteBtn').click(function() {
                if(deleteId) {
                    var btn = $(this);
                    btn.text('Proses...').prop('disabled', true);
                    
                    $.ajax({
                        url: 'proses.php?action=delete',
                        type: 'POST',
                        data: { id_siswa: deleteId },
                        dataType: 'json',
                        success: function(response) {
                            $('#deleteModal').hide();
                            if(response.status === 'success') {
                                $('#row-' + deleteId).css('background','#fef2f2').fadeOut(500, function() { $(this).remove(); });
                                showNotif('✅ Berhasil dihapus!', '#059669', '#d1fae5');
                            } else {
                                showNotif('❌ ' + response.message, '#dc2626', '#fee2e2');
                            }
                            btn.text('Ya, Hapus').prop('disabled', false);
                            deleteId = null;
                        },
                        error: function() {
                            $('#deleteModal').hide();
                            showNotif('❌ Terjadi kesalahan server.', '#dc2626', '#fee2e2');
                            btn.text('Ya, Hapus').prop('disabled', false);
                            deleteId = null;
                        }
                    });
                }
            });

            function showNotif(msg, color, bgColor) {
                var box = $('#notif-box');
                box.css({ 'color': color, 'background': bgColor, 'border': '1px solid ' + color })
                   .html(msg).slideDown();
                setTimeout(function() { box.slideUp(); }, 3500);
            }
        });
    </script>
</body>
</html>
