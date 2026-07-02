<?php
require 'koneksi.php';
session_start();

$id = (int) ($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM members WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$member = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$member) {
    header('Location: index.php');
    exit;
}

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    $paket = $_POST['paket'];
    $tanggal_join = $_POST['tanggal_join'];
    $status = $_POST['status'];
    $berat_badan = $_POST['berat_badan'] ?: null;
    $tinggi_badan = $_POST['tinggi_badan'] ?: null;
    $foto_profil = $member['foto_profil'];

    if (!$nama || !$paket || !$tanggal_join || !$status) {
        $error = 'Harap isi semua field wajib.';
    } else {
        if (isset($_FILES['foto_profil']) && $_FILES['foto_profil']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $ext = strtolower(pathinfo($_FILES['foto_profil']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, $allowed)) {
                if ($member['foto_profil'] && file_exists('assets/uploads/' . $member['foto_profil'])) {
                    unlink('assets/uploads/' . $member['foto_profil']);
                }
                $foto_profil = 'member_' . time() . '_' . uniqid() . '.' . $ext;
                move_uploaded_file($_FILES['foto_profil']['tmp_name'], 'assets/uploads/' . $foto_profil);
            } else {
                $error = 'Format foto harus jpg, jpeg, png, gif, atau webp.';
            }
        }

        if (!$error) {
            $stmt = $conn->prepare("UPDATE members SET nama=?, paket=?, tanggal_join=?, status=?, foto_profil=?, berat_badan=?, tinggi_badan=? WHERE id=?");
            $stmt->bind_param('sssssddi', $nama, $paket, $tanggal_join, $status, $foto_profil, $berat_badan, $tinggi_badan, $id);
            if ($stmt->execute()) {
                $_SESSION['success'] = 'Member berhasil diperbarui!';
                header("Location: detail.php?id=$id");
                exit;
            } else {
                $error = 'Gagal memperbarui member: ' . $conn->error;
            }
            $stmt->close();
        }
    }
}
?>
<?php include 'template/header.php'; ?>

<div class="page-header animate-in">
    <h1>Edit Member</h1>
    <p>Perbarui data keanggotaan member.</p>
</div>

<div class="row justify-content-center animate-in animate-in-delay-1">
    <div class="col-lg-8">
        <div class="premium-card p-5">
            <form method="POST" enctype="multipart/form-data" class="form-premium">
                <div class="row g-4">
                    <div class="col-12">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama" value="<?= htmlspecialchars($_POST['nama'] ?? $member['nama']) ?>" required class="form-control form-control-lg">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Paket <span class="text-danger">*</span></label>
                        <select name="paket" required class="form-select form-select-lg">
                            <option value="Gold" <?= ($_POST['paket'] ?? $member['paket']) == 'Gold' ? 'selected' : '' ?>>Gold</option>
                            <option value="Silver" <?= ($_POST['paket'] ?? $member['paket']) == 'Silver' ? 'selected' : '' ?>>Silver</option>
                            <option value="Platinum" <?= ($_POST['paket'] ?? $member['paket']) == 'Platinum' ? 'selected' : '' ?>>Platinum</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Join <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_join" value="<?= htmlspecialchars($_POST['tanggal_join'] ?? $member['tanggal_join']) ?>" required class="form-control form-control-lg">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" required class="form-select form-select-lg">
                            <option value="Aktif" <?= ($_POST['status'] ?? $member['status']) == 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                            <option value="Tidak Aktif" <?= ($_POST['status'] ?? $member['status']) == 'Tidak Aktif' ? 'selected' : '' ?>>Tidak Aktif</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Berat Badan (kg)</label>
                        <input type="number" step="0.01" name="berat_badan" value="<?= htmlspecialchars($_POST['berat_badan'] ?? $member['berat_badan']) ?>" class="form-control form-control-lg">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tinggi Badan (cm)</label>
                        <input type="number" step="0.01" name="tinggi_badan" value="<?= htmlspecialchars($_POST['tinggi_badan'] ?? $member['tinggi_badan']) ?>" class="form-control form-control-lg">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Foto Profil</label>
                        <?php if ($member['foto_profil']): ?>
                            <div class="d-flex align-items-center gap-3 mb-3 p-3 rounded-3" style="background:var(--bg);">
                                <img src="assets/uploads/<?= $member['foto_profil'] ?>" class="rounded-3" style="width:60px;height:60px;object-fit:cover;">
                                <span class="text-secondary" style="font-size:13px;">Foto saat ini. Upload untuk mengganti.</span>
                            </div>
                        <?php endif; ?>
                        <input type="file" name="foto_profil" accept="image/*" class="form-control form-control-lg">
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-3 mt-5 pt-4 border-top" style="border-color:var(--border) !important;">
                    <a href="detail.php?id=<?= $id ?>" class="btn btn-gradient-outline ripple px-4">
                        <i class="fas fa-times"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-gradient ripple px-5">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'template/footer.php'; ?>
