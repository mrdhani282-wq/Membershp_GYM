<?php
require 'koneksi.php';

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    $paket = $_POST['paket'];
    $tanggal_join = $_POST['tanggal_join'];
    $status = $_POST['status'];
    $berat_badan = $_POST['berat_badan'] ?: null;
    $tinggi_badan = $_POST['tinggi_badan'] ?: null;
    $foto_profil = null;

    if (!$nama || !$paket || !$tanggal_join || !$status) {
        $error = 'Harap isi semua field wajib.';
    } else {
        if (isset($_FILES['foto_profil']) && $_FILES['foto_profil']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $ext = strtolower(pathinfo($_FILES['foto_profil']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, $allowed)) {
                $foto_profil = 'member_' . time() . '_' . uniqid() . '.' . $ext;
                move_uploaded_file($_FILES['foto_profil']['tmp_name'], 'assets/uploads/' . $foto_profil);
            } else {
                $error = 'Format foto harus jpg, jpeg, png, gif, atau webp.';
            }
        }

        if (!$error) {
            $stmt = $conn->prepare("INSERT INTO members (nama, paket, tanggal_join, status, foto_profil, berat_badan, tinggi_badan) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param('sssssdd', $nama, $paket, $tanggal_join, $status, $foto_profil, $berat_badan, $tinggi_badan);
            if ($stmt->execute()) {
                $success = 'Member berhasil ditambahkan!';
                $nama = $paket = $tanggal_join = $status = $berat_badan = $tinggi_badan = '';
            } else {
                $error = 'Gagal menambahkan member: ' . $conn->error;
            }
            $stmt->close();
        }
    }
}
?>
<?php include 'template/header.php'; ?>

<div class="page-header animate-in">
    <h1>Tambah Member Baru</h1>
    <p>Lengkapi data member untuk mendaftarkan keanggotaan baru.</p>
</div>

<div class="row justify-content-center animate-in animate-in-delay-1">
    <div class="col-lg-8">
        <div class="premium-card p-5">
            <form method="POST" enctype="multipart/form-data" class="form-premium">
                <div class="row g-4">
                    <div class="col-12">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama" value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required class="form-control form-control-lg" placeholder="Masukkan nama lengkap">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Paket <span class="text-danger">*</span></label>
                        <select name="paket" required class="form-select form-select-lg">
                            <option value="">Pilih Paket</option>
                            <option value="Gold" <?= ($_POST['paket'] ?? '') == 'Gold' ? 'selected' : '' ?>>Gold</option>
                            <option value="Silver" <?= ($_POST['paket'] ?? '') == 'Silver' ? 'selected' : '' ?>>Silver</option>
                            <option value="Platinum" <?= ($_POST['paket'] ?? '') == 'Platinum' ? 'selected' : '' ?>>Platinum</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Join <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_join" value="<?= htmlspecialchars($_POST['tanggal_join'] ?? date('Y-m-d')) ?>" required class="form-control form-control-lg">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" required class="form-select form-select-lg">
                            <option value="Aktif" <?= ($_POST['status'] ?? '') == 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                            <option value="Tidak Aktif" <?= ($_POST['status'] ?? '') == 'Tidak Aktif' ? 'selected' : '' ?>>Tidak Aktif</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Berat Badan (kg)</label>
                        <input type="number" step="0.01" name="berat_badan" value="<?= htmlspecialchars($_POST['berat_badan'] ?? '') ?>" class="form-control form-control-lg" placeholder="70.50">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tinggi Badan (cm)</label>
                        <input type="number" step="0.01" name="tinggi_badan" value="<?= htmlspecialchars($_POST['tinggi_badan'] ?? '') ?>" class="form-control form-control-lg" placeholder="175.00">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Foto Profil</label>
                        <input type="file" name="foto_profil" accept="image/*" class="form-control form-control-lg">
                        <small class="text-secondary">Format: JPG, PNG, GIF, WEBP. Maksimal 2MB.</small>
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-3 mt-5 pt-4 border-top" style="border-color:var(--border) !important;">
                    <a href="index.php" class="btn btn-gradient-outline ripple px-4">
                        <i class="fas fa-times"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-gradient ripple px-5">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'template/footer.php'; ?>
