<?php
include 'koneksi.php';

if(!isset($_GET['id'])) {
    header("Location: admin.php");
    exit();
}

$id = (int)$_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM calon_siswa WHERE id_siswa = $id");
if(mysqli_num_rows($query) == 0) {
    echo "<div style='text-align:center; padding:3rem; font-family:sans-serif;'>Data pendaftar tidak ditemukan. <a href='admin.php'>Kembali ke Dashboard</a></div>";
    exit();
}
$data = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Calon Siswa</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
</head>
<body>
    <header class="header">
        <div class="header-container">
            <a href="index.php" class="brand">
                <div class="brand-icon">✏️</div>
                <div class="brand-text">
                    <h1>Edit Data Pendaftar</h1>
                    <span>Sistem Informasi PPDB</span>
                </div>
            </a>
            <div class="nav-links">
                <a href="index.php">Informasi Pendaftar</a>
                <a href="tambah.php">Daftar Sekarang</a>
                <a href="admin.php" class="active">Login Panitia</a>
            </div>
        </div>
    </header>

    <div class="container" style="max-width: 800px;">
        <div class="card-panel">
            <h2 style="color: var(--primary); margin-bottom: 5px; font-size: 1.5rem; text-align: center;">Update Data Siswa</h2>
            <p style="color: var(--text-muted); text-align: center; margin-bottom: 2rem; font-size: 0.95rem;">Ubah informasi pendaftar jika terdapat kesalahan ketik atau perubahan pilihan.</p>

            <div id="notif-box"></div>

            <form id="formEdit">
                <input type="hidden" name="id_siswa" value="<?php echo $data['id_siswa']; ?>">
                
                <div class="form-grid">
                    <div class="form-group">
                        <label>NISN <span style="color:var(--danger)">*</span></label>
                        <input type="text" name="nisn" required value="<?php echo htmlspecialchars($data['nisn']); ?>" pattern="[0-9]{10}" title="NISN harus 10 digit angka">
                    </div>
                    <div class="form-group">
                        <label>Nama Lengkap <span style="color:var(--danger)">*</span></label>
                        <input type="text" name="nama_lengkap" required value="<?php echo htmlspecialchars($data['nama_lengkap']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Jenis Kelamin <span style="color:var(--danger)">*</span></label>
                        <select name="jenis_kelamin" required>
                            <option value="Laki-laki" <?php if($data['jenis_kelamin'] == 'Laki-laki') echo 'selected'; ?>>Laki-laki</option>
                            <option value="Perempuan" <?php if($data['jenis_kelamin'] == 'Perempuan') echo 'selected'; ?>>Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Lahir <span style="color:var(--danger)">*</span></label>
                        <input type="text" name="tanggal_lahir" id="datepicker" required autocomplete="off" readonly style="cursor: pointer;" value="<?php echo $data['tanggal_lahir']; ?>">
                    </div>
                    
                    <div class="form-group full">
                        <label>Asal Sekolah (SMP/MTs) <span style="color:var(--danger)">*</span></label>
                        <input type="text" name="asal_sekolah" required value="<?php echo htmlspecialchars($data['asal_sekolah']); ?>">
                    </div>

                    <div class="form-group">
                        <label>Pilihan Jurusan <span style="color:var(--danger)">*</span></label>
                        <select name="id_jurusan" required>
                            <?php
                            $q_jur = mysqli_query($koneksi, "SELECT * FROM jurusan");
                            while($j = mysqli_fetch_assoc($q_jur)) {
                                $selected = ($j['id_jurusan'] == $data['id_jurusan']) ? "selected" : "";
                                echo "<option value='".$j['id_jurusan']."' $selected>".htmlspecialchars($j['nama_jurusan'])."</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Jalur Pendaftaran <span style="color:var(--danger)">*</span></label>
                        <select name="id_jalur" required>
                            <?php
                            $q_jal = mysqli_query($koneksi, "SELECT * FROM jalur_pendaftaran");
                            while($jl = mysqli_fetch_assoc($q_jal)) {
                                $selected = ($jl['id_jalur'] == $data['id_jalur']) ? "selected" : "";
                                echo "<option value='".$jl['id_jalur']."' $selected>".htmlspecialchars($jl['nama_jalur'])."</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group full">
                        <label>Link Pas Foto 3x4 (URL) <span style="color:var(--text-muted); font-weight:normal;">*Opsional</span></label>
                        <input type="url" name="pas_foto" id="foto_url" autocomplete="off" value="<?php echo htmlspecialchars($data['pas_foto'] ?? ''); ?>">
                        
                        <div id="preview-container" style="<?php echo empty($data['pas_foto']) ? 'display: none;' : ''; ?> margin-top: 15px; border: 1px dashed var(--border); padding: 15px; text-align: center; border-radius: 8px; background: var(--bg-color);">
                            <span style="display:block; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 8px;">Preview Pas Foto:</span>
                            <?php $img_src = !empty($data['pas_foto']) ? htmlspecialchars($data['pas_foto']) : ''; ?>
                            <img id="imgPreview" src="<?php echo $img_src; ?>" alt="Preview" style="width: 120px; height: 160px; object-fit: cover; border-radius: 6px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                        </div>
                    </div>
                </div>

                <div style="display: flex; gap: 15px; margin-top: 2rem;">
                    <a href="admin.php" class="btn btn-secondary" style="flex: 1;">Batal</a>
                    <button type="submit" class="btn btn-warning" style="flex: 2; font-size: 1.05rem;" id="btnSubmit">Simpan Pembaruan Data</button>
                </div>
            </form>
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
            // Inisialisasi Datepicker
            $("#datepicker").datepicker({ 
                dateFormat: 'yy-mm-dd', 
                changeMonth: true, 
                changeYear: true,
                yearRange: "2005:2015"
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

            // AJAX Submit Form Edit
            $('#formEdit').submit(function(e) {
                e.preventDefault();
                var btn = $('#btnSubmit');
                btn.text('Menyimpan...').prop('disabled', true);

                $.ajax({
                    url: 'proses.php?action=update',
                    type: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function(response) {
                        if(response.status === 'success') {
                            showNotif('✅ ' + response.message, '#059669', '#d1fae5');
                            setTimeout(function() { window.location.href = 'admin.php'; }, 1500);
                        } else {
                            showNotif('❌ ' + response.message, '#dc2626', '#fee2e2');
                            btn.text('Simpan Pembaruan Data').prop('disabled', false);
                        }
                    },
                    error: function() {
                        showNotif('❌ Terjadi kesalahan pada server.', '#dc2626', '#fee2e2');
                        btn.text('Simpan Pembaruan Data').prop('disabled', false);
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
