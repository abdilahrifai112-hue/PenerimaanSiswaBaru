<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pendaftaran PPDB</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
</head>
<body>
    <header class="header">
        <div class="header-container">
            <a href="index.php" class="brand">
                <div class="brand-icon">📝</div>
                <div class="brand-text">
                    <h1>Form Pendaftaran</h1>
                    <span>Calon Peserta Didik Baru</span>
                </div>
            </a>
            <div class="nav-links">
                <a href="index.php">Informasi Pendaftar</a>
                <a href="tambah.php" class="active">Daftar Sekarang</a>
                <a href="admin.php">Login Panitia</a>
            </div>
        </div>
    </header>

    <div class="container" style="max-width: 800px;">
        <div class="card-panel">
            <h2 style="color: var(--primary); margin-bottom: 5px; font-size: 1.5rem; text-align: center;">Formulir Data Diri</h2>
            <p style="color: var(--text-muted); text-align: center; margin-bottom: 2rem; font-size: 0.95rem;">Mohon isi data dengan lengkap dan benar sesuai dokumen resmi (KK/Ijazah).</p>

            <div id="notif-box"></div>

            <form id="formDaftar">
                <div class="form-grid">
                    <div class="form-group">
                        <label>NISN <span style="color:var(--danger)">*</span></label>
                        <input type="text" name="nisn" required placeholder="Contoh: 0081234567" pattern="[0-9]{10}" title="NISN harus 10 digit angka">
                    </div>
                    <div class="form-group">
                        <label>Nama Lengkap <span style="color:var(--danger)">*</span></label>
                        <input type="text" name="nama_lengkap" required placeholder="Sesuai Akta Kelahiran">
                    </div>
                    
                    <div class="form-group">
                        <label>Jenis Kelamin <span style="color:var(--danger)">*</span></label>
                        <select name="jenis_kelamin" required>
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Lahir <span style="color:var(--danger)">*</span></label>
                        <input type="text" name="tanggal_lahir" id="datepicker" required placeholder="YYYY-MM-DD" autocomplete="off" readonly style="cursor: pointer;">
                    </div>
                    
                    <div class="form-group full">
                        <label>Asal Sekolah (SMP/MTs) <span style="color:var(--danger)">*</span></label>
                        <input type="text" name="asal_sekolah" required placeholder="Contoh: SMPN 1 Jakarta">
                    </div>

                    <div class="form-group">
                        <label>Pilihan Jurusan <span style="color:var(--danger)">*</span></label>
                        <select name="id_jurusan" required>
                            <option value="">-- Pilih Jurusan --</option>
                            <?php
                            include 'koneksi.php';
                            $q_jur = mysqli_query($koneksi, "SELECT * FROM jurusan");
                            while($j = mysqli_fetch_assoc($q_jur)) {
                                echo "<option value='".$j['id_jurusan']."'>".htmlspecialchars($j['nama_jurusan'])."</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Jalur Pendaftaran <span style="color:var(--danger)">*</span></label>
                        <select name="id_jalur" required>
                            <option value="">-- Pilih Jalur --</option>
                            <?php
                            $q_jal = mysqli_query($koneksi, "SELECT * FROM jalur_pendaftaran");
                            while($jl = mysqli_fetch_assoc($q_jal)) {
                                echo "<option value='".$jl['id_jalur']."'>".htmlspecialchars($jl['nama_jalur'])."</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group full">
                        <label>Link Pas Foto 3x4 (URL) <span style="color:var(--text-muted); font-weight:normal;">*Opsional</span></label>
                        <input type="url" name="pas_foto" id="foto_url" placeholder="https://..." autocomplete="off">
                        
                        <div id="preview-container" style="display: none; margin-top: 15px; border: 1px dashed var(--border); padding: 15px; text-align: center; border-radius: 8px; background: var(--bg-color);">
                            <span style="display:block; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 8px;">Preview Pas Foto:</span>
                            <img id="imgPreview" alt="Preview" style="width: 120px; height: 160px; object-fit: cover; border-radius: 6px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                        </div>
                    </div>
                </div>

                <div style="display: flex; gap: 15px; margin-top: 2rem;">
                    <a href="index.php" class="btn btn-secondary" style="flex: 1;">Kembali</a>
                    <button type="submit" class="btn btn-primary" style="flex: 2; font-size: 1.05rem;" id="btnSubmit">Kirim Formulir Pendaftaran</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Bottom Nav untuk Mobile -->
    <div class="bottom-nav">
        <a href="index.php"><i>📋</i>Info</a>
        <a href="tambah.php" class="active"><i>✍️</i>Daftar</a>
        <a href="admin.php"><i>🔐</i>Panitia</a>
    </div>

    <script>
        $(document).ready(function() {
            // Inisialisasi Datepicker
            $("#datepicker").datepicker({ 
                dateFormat: 'yy-mm-dd', 
                changeMonth: true, 
                changeYear: true,
                yearRange: "2005:2015" // Range tahun lahir anak SMA
            });

            // Preview Foto URL
            $('#foto_url').on('input', function() {
                var url = $(this).val();
                if(url) {
                    $('#imgPreview').attr('src', url);
                    $('#preview-container').slideDown();
                } else {
                    $('#preview-container').slideUp();
                }
            });

            $('#imgPreview').on('error', function() {
                $('#preview-container').slideUp();
            });

            // AJAX Submit Form
            $('#formDaftar').submit(function(e) {
                e.preventDefault();
                var btn = $('#btnSubmit');
                btn.text('Memproses...').prop('disabled', true);

                $.ajax({
                    url: 'proses.php?action=insert',
                    type: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function(response) {
                        if(response.status === 'success') {
                            showNotif('✅ ' + response.message, '#059669', '#d1fae5');
                            $('#formDaftar')[0].reset();
                            $('#preview-container').slideUp();
                        } else {
                            showNotif('❌ ' + response.message, '#dc2626', '#fee2e2');
                        }
                        btn.text('Kirim Formulir Pendaftaran').prop('disabled', false);
                    },
                    error: function() {
                        showNotif('❌ Terjadi kesalahan pada server.', '#dc2626', '#fee2e2');
                        btn.text('Kirim Formulir Pendaftaran').prop('disabled', false);
                    }
                });
            });

            function showNotif(msg, color, bgColor) {
                var box = $('#notif-box');
                box.css({ 'color': color, 'background': bgColor, 'border': '1px solid ' + color })
                   .html(msg).slideDown();
                $('html, body').animate({ scrollTop: box.offset().top - 100 }, 300);
            }
        });
    </script>
</body>
</html>
