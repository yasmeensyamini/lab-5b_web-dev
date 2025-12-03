<?php
// login.php
session_start();
require 'config.php';

$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matric = trim($_POST['matric'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($matric === '' || $password === '') {
        $err = "Sila isi semua medan.";
    } else {
        $stmt = $mysqli->prepare("SELECT id, fullname, password, accessLevel FROM users WHERE matric = ?");
        $stmt->bind_param('s', $matric);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows === 1) {
            $stmt->bind_result($id, $fullname, $hash, $accessLevel);
            $stmt->fetch();
            if (password_verify($password, $hash)) {
                // berjaya
                $_SESSION['user_id'] = $id;
                $_SESSION['matric'] = $matric;
                $_SESSION['fullname'] = $fullname;
                $_SESSION['accessLevel'] = $accessLevel;
                header("Location: list.php");
                exit;
            } else {
                $err = "Matric atau kata laluan salah.";
            }
        } else {
            $err = "Matric atau kata laluan salah.";
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Login</title></head>
<body>
  <h2>Login</h2>
  <?php if ($err) echo "<p style='color:red;'>$err</p>"; ?>
  <form method="post">
    <label>Matric: <input type="text" name="matric"></label><br>
    <label>Password: <input type="password" name="password"></label><br>
    <button type="submit">Login</button>
  </form>
  <p>Belum ada akaun? <a href="register.php">Daftar</a></p>
</body>
</html>
