<?php
header('Content-Type: application/json');
include 'koneksi.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch($action) {
    case 'insert':
        $nisn = mysqli_real_escape_string($koneksi, trim($_POST['nisn']));
        $nama_lengkap = mysqli_real_escape_string($koneksi, trim($_POST['nama_lengkap']));
        $jenis_kelamin = mysqli_real_escape_string($koneksi, trim($_POST['jenis_kelamin']));
        $tanggal_lahir = mysqli_real_escape_string($koneksi, trim($_POST['tanggal_lahir']));
        $asal_sekolah = mysqli_real_escape_string($koneksi, trim($_POST['asal_sekolah']));
        $id_jurusan = (int)$_POST['id_jurusan'];
        $id_jalur = (int)$_POST['id_jalur'];
        $pas_foto = trim($_POST['pas_foto']);

        if(empty($nisn) || empty($nama_lengkap) || empty($jenis_kelamin) || empty($tanggal_lahir) || empty($asal_sekolah) || $id_jurusan <= 0 || $id_jalur <= 0) {
            echo json_encode(['status' => 'error', 'message' => 'Semua kolom bertanda * wajib diisi!']);
            exit;
        }

        // Cek NISN Duplikat
        $cek_nisn = mysqli_query($koneksi, "SELECT id_siswa FROM calon_siswa WHERE nisn = '$nisn'");
        if(mysqli_num_rows($cek_nisn) > 0) {
            echo json_encode(['status' => 'error', 'message' => 'NISN ini sudah terdaftar sebelumnya!']);
            exit;
        }

        $foto_sql = !empty($pas_foto) ? "'" . mysqli_real_escape_string($koneksi, $pas_foto) . "'" : "NULL";

        $query = "INSERT INTO calon_siswa (nisn, nama_lengkap, asal_sekolah, tanggal_lahir, jenis_kelamin, id_jurusan, id_jalur, pas_foto) 
                  VALUES ('$nisn', '$nama_lengkap', '$asal_sekolah', '$tanggal_lahir', '$jenis_kelamin', $id_jurusan, $id_jalur, $foto_sql)";
                  
        if(mysqli_query($koneksi, $query)) {
            echo json_encode(['status' => 'success', 'message' => 'Pendaftaran berhasil disimpan!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal mendaftar: ' . mysqli_error($koneksi)]);
        }
        break;

    case 'update':
        $id_siswa = (int)$_POST['id_siswa'];
        $nisn = mysqli_real_escape_string($koneksi, trim($_POST['nisn']));
        $nama_lengkap = mysqli_real_escape_string($koneksi, trim($_POST['nama_lengkap']));
        $jenis_kelamin = mysqli_real_escape_string($koneksi, trim($_POST['jenis_kelamin']));
        $tanggal_lahir = mysqli_real_escape_string($koneksi, trim($_POST['tanggal_lahir']));
        $asal_sekolah = mysqli_real_escape_string($koneksi, trim($_POST['asal_sekolah']));
        $id_jurusan = (int)$_POST['id_jurusan'];
        $id_jalur = (int)$_POST['id_jalur'];
        $pas_foto = trim($_POST['pas_foto']);

        if($id_siswa <= 0 || empty($nisn) || empty($nama_lengkap) || empty($jenis_kelamin) || empty($tanggal_lahir) || empty($asal_sekolah) || $id_jurusan <= 0 || $id_jalur <= 0) {
            echo json_encode(['status' => 'error', 'message' => 'Data tidak valid atau kurang lengkap!']);
            exit;
        }

        // Cek NISN Duplikat (kecuali miliknya sendiri)
        $cek_nisn = mysqli_query($koneksi, "SELECT id_siswa FROM calon_siswa WHERE nisn = '$nisn' AND id_siswa != $id_siswa");
        if(mysqli_num_rows($cek_nisn) > 0) {
            echo json_encode(['status' => 'error', 'message' => 'NISN tersebut sudah dipakai pendaftar lain!']);
            exit;
        }

        $foto_sql = !empty($pas_foto) ? "'" . mysqli_real_escape_string($koneksi, $pas_foto) . "'" : "NULL";

        $query = "UPDATE calon_siswa SET 
                    nisn = '$nisn', 
                    nama_lengkap = '$nama_lengkap', 
                    asal_sekolah = '$asal_sekolah', 
                    tanggal_lahir = '$tanggal_lahir', 
                    jenis_kelamin = '$jenis_kelamin', 
                    id_jurusan = $id_jurusan, 
                    id_jalur = $id_jalur, 
                    pas_foto = $foto_sql 
                  WHERE id_siswa = $id_siswa";
                  
        if(mysqli_query($koneksi, $query)) {
            echo json_encode(['status' => 'success', 'message' => 'Data siswa berhasil diperbarui!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal mengupdate data: ' . mysqli_error($koneksi)]);
        }
        break;

    case 'delete':
        $id_siswa = isset($_POST['id_siswa']) ? (int)$_POST['id_siswa'] : 0;
        if($id_siswa > 0) {
            $query = "DELETE FROM calon_siswa WHERE id_siswa = $id_siswa";
            if(mysqli_query($koneksi, $query)) {
                echo json_encode(['status' => 'success', 'message' => 'Data siswa berhasil dihapus!']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus data: ' . mysqli_error($koneksi)]);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'ID Siswa tidak valid!']);
        }
        break;

    default:
        echo json_encode(['status' => 'error', 'message' => 'Aksi tidak dikenali oleh sistem.']);
        break;
}
?>
