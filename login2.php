<?php
include('koneksi.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $query = "SELECT * FROM admin WHERE username='$username'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            session_start();
            $_SESSION["username"] = $username;
            $_SESSION['timeout'] = time();
            header("Location: index.php");
            exit;
        } else {
            echo "<script type='text/javascript'>
                    alert('Maaf, username atau password salah.');
                    window.location.href = 'login.php';
                  </script>";
        }
    } else {
        echo "<script type='text/javascript'>
                alert('Maaf, username atau password salah.');
                window.location.href = 'login.php';
              </script>";
    }
}
