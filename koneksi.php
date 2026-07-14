<?php
// Mencegah crash jika koneksi gagal di PHP 8+
mysqli_report(MYSQLI_REPORT_OFF);

// Kredensial untuk XAMPP/WAMP Lokal
$host = "localhost";
$user = "root";
$pass = "";
$db   = "ppdb_smu_x"; // Sesuaikan dengan nama DB di local

// Kredensial untuk InfinityFree (Bisa diaktifkan jika nanti diupload)
// $host = "sql104.infinityfree.com"; 
// $user = "if0_12345678";            
// $pass = "password_gizel";          
// $db   = "if0_12345678_ppdb";       

// Mencoba koneksi dengan @ untuk menyembunyikan warning bawaan PHP
$koneksi = @mysqli_connect($host, $user, $pass, $db);

// Jika gagal, tampilkan pesan error yang rapi
if (!$koneksi) {
    $error_msg = mysqli_connect_error();
    die("
    <!DOCTYPE html>
    <html>
    <head>
        <title>Database Error</title>
        <style>
            body { font-family: sans-serif; background: #f8d7da; color: #721c24; padding: 2rem; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
            .box { background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); max-width: 500px; text-align: center; }
            h2 { margin-top: 0; color: #dc3545; }
        </style>
    </head>
    <body>
        <div class='box'>
            <h2>Koneksi Database Gagal!</h2>
            <p>Sistem tidak dapat terhubung ke database server.</p>
            <div style='background: #f8f9fa; padding: 10px; border: 1px solid #ddd; font-family: monospace; font-size: 0.9em; text-align: left; overflow-x: auto;'>
                <strong>Error Details:</strong><br>
                $error_msg
            </div>
            <p style='font-size: 0.85em; color: #666; margin-top: 15px;'>Silakan cek pengaturan username, password, dan nama database di file koneksi.php.</p>
        </div>
    </body>
    </html>
    ");
}
?>
