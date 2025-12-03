<?php
// edit.php
require 'auth.php';
require 'config.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: list.php");
    exit;
}

$err = '';
$stmt = $mysqli->prepare("SELECT id, matric, fullname, accessLevel FROM users WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows !== 1) {
    $stmt->close();
    header("Location: list.php");
    exit;
}
$user = $res->fetch_assoc();
$stmt->close();

// proses POST (update)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $accessLevel = $_POST['accessLevel'] ?? 'student';
    if ($fullname === '') {
        $err = "Nama tidak boleh kosong.";
    } else {
        $u = $mysqli->prepare("UPDATE users SET fullname = ?, accessLevel = ? WHERE id = ?");
        $u->bind_param('ssi', $fullname, $accessLevel, $id);
        if ($u->execute()) {
            header("Location: list.php");
            exit;
        } else {
            $err = "Gagal mengemaskini: " . $mysqli->error;
        }
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Edit User</title></head>
<body>
  <h2>Edit User - <?=htmlspecialchars($user['matric'])?></h2>
  <?php if ($err) echo "<p style='color:red;'>$err</p>"; ?>
  <form method="post">
    <p>Matric (tidak boleh diubah): <?=htmlspecialchars($user['matric'])?></p>
    <label>Fullname: <input type="text" name="fullname" value="<?=htmlspecialchars($user['fullname'])?>"></label><br>
    <label>Access Level:
      <select name="accessLevel">
        <option value="student" <?= $user['accessLevel']=='student' ? 'selected':'' ?>>student</option>
        <option value="admin" <?= $user['accessLevel']=='admin' ? 'selected':'' ?>>admin</option>
      </select>
    </label><br>
    <button type="submit">Save</button>
    <a href="list.php">Cancel</a>
  </form>
</body>
</html>
