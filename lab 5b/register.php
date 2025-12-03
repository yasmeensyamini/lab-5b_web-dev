<?php
// register.php
require 'config.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matric = trim($_POST['matric'] ?? '');
    $fullname = trim($_POST['fullname'] ?? '');
    $password = $_POST['password'] ?? '';
    $accessLevel = $_POST['accessLevel'] ?? 'student';

    if ($matric === '' || $fullname === '' || $password === '') {
        $errors[] = "Sila isi semua medan.";
    } else {
        // semak duplicate matric
        $stmt = $mysqli->prepare("SELECT id FROM users WHERE matric = ?");
        $stmt->bind_param('s', $matric);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = "Matric sudah wujud.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $mysqli->prepare("INSERT INTO users (matric, fullname, password, accessLevel) VALUES (?, ?, ?, ?)");
            $ins->bind_param('ssss', $matric, $fullname, $hash, $accessLevel);
            if ($ins->execute()) {
                $success = "Pendaftaran berjaya. Anda boleh login sekarang.";
                // kosongkan pola
                $matric = $fullname = '';
            } else {
                $errors[] = "Gagal menyimpan: " . $mysqli->error;
            }
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Register</title></head>
<body>
  <h2>Registration</h2>

  <?php if ($errors): ?>
    <ul style="color:red;">
      <?php foreach ($errors as $e) echo "<li>{$e}</li>"; ?>
    </ul>
  <?php endif; ?>

  <?php if ($success): ?>
    <p style="color:green;"><?=htmlspecialchars($success)?></p>
  <?php endif; ?>

  <form method="post">
    <label>Matric: <input type="text" name="matric" value="<?=htmlspecialchars($matric ?? '')?>"></label><br>
    <label>Full name: <input type="text" name="fullname" value="<?=htmlspecialchars($fullname ?? '')?>"></label><br>
    <label>Password: <input type="password" name="password"></label><br>
    <label>Access Level:
      <select name="accessLevel">
        <option value="student">student</option>
        <option value="admin">admin</option>
      </select>
    </label><br>
    <button type="submit">Register</button>
  </form>

  <p>Sudah ada akaun? <a href="login.php">Login di sini</a></p>
</body>
</html>
