<!-- login.php -->
<?php
// Ambil data dari form login
$username = $_POST['username'];
$password = $_POST['password'];

// Username dan password yang benar (untuk contoh saja)
$correct_username = 'admin';
$correct_password = 'password123';

// Cek apakah username dan password benar
if ($username === $correct_username && $password === $correct_password) {
    echo "Login berhasil! Selamat datang, $username.";
} else {
    echo "Username atau password salah.";
}
?>
