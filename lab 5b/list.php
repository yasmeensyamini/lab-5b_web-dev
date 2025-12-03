<?php
// list.php
require 'auth.php';
require 'config.php';
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Users List</title></head>
<body>
  <h2>Users</h2>
  <p>Hi, <?=htmlspecialchars($_SESSION['fullname'])?> - <a href="logout.php">Logout</a></p>
  <p><a href="register.php">Tambah user (Registration)</a></p>

  <table border="1" cellpadding="6" cellspacing="0">
    <thead><tr><th>ID</th><th>Matric</th><th>Fullname</th><th>Access</th><th>Actions</th></tr></thead>
    <tbody>
<?php
$res = $mysqli->query("SELECT id, matric, fullname, accessLevel FROM users ORDER BY id DESC");
while ($row = $res->fetch_assoc()):
?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['matric']) ?></td>
        <td><?= htmlspecialchars($row['fullname']) ?></td>
        <td><?= htmlspecialchars($row['accessLevel']) ?></td>
        <td>
          <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
          <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Padam rekod ini?')">Delete</a>
        </td>
      </tr>
<?php endwhile; ?>
    </tbody>
  </table>
</body>
</html>
