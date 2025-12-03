<?php
// delete.php
require 'auth.php';
require 'config.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: list.php");
    exit;
}

// Optional: sekat pengguna padam diri sendiri (jika perlu)
if ($id == $_SESSION['user_id']) {
    // jangan benarkan padam sendiri
    header("Location: list.php");
    exit;
}

$del = $mysqli->prepare("DELETE FROM users WHERE id = ?");
$del->bind_param('i', $id);
$del->execute();
$del->close();

header("Location: list.php");
exit;
