<?php
require 'koneksi.php';

$id = (int) ($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT foto_profil FROM members WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$member = $result->fetch_assoc();
$stmt->close();

if ($member) {
    if ($member['foto_profil'] && file_exists('assets/uploads/' . $member['foto_profil'])) {
        unlink('assets/uploads/' . $member['foto_profil']);
    }
    $stmt = $conn->prepare("DELETE FROM members WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
}

header('Location: index.php');
exit;
?>
