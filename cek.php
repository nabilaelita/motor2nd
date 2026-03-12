<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$inactive = 300; 

if (isset($_COOKIE['kunjungan'])) {
    $kunjungan = $_COOKIE['kunjungan'];
    $session_life = time() - $kunjungan;

    if ($session_life > $inactive) {
        session_destroy();
        setcookie('kunjungan', '', time() - 3600, '/');
        echo "<script type='text/javascript'>
                alert('Sesi Anda telah habis. Silakan login kembali.');
                window.location.href = 'index.php';
              </script>";
    }
}

setcookie('kunjungan', time(), time() + (86400 * 30), '/');
$_SESSION['timeout'] = time();
