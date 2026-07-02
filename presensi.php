<?php
require 'koneksi.php';

$selected_member_id = (int) ($_GET['member_id'] ?? $_POST['member_id'] ?? 0);
$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $member_id = (int) $_POST['member_id'];
    $tanggal_kunjungan = $_POST['tanggal_kunjungan'] ?: date('Y-m-d H:i:s');
    $keterangan = trim($_POST['keterangan'] ?? '');

    if ($member_id <= 0) {
        $error = 'Pilih member terlebih dahulu.';
    } else {
        $stmt = $conn->prepare("INSERT INTO presensi (member_id, tanggal_kunjungan, keterangan) VALUES (?, ?, ?)");
        $stmt->bind_param('iss', $member_id, $tanggal_kunjungan, $keterangan);
        if ($stmt->execute()) {
            $success = 'Kunjungan berhasil dicatat!';
        } else {
            $error = 'Gagal mencatat kunjungan: ' . $conn->error;
        }
        $stmt->close();
    }
}

$members = $conn->query("SELECT id, nama FROM members ORDER BY nama ASC");

$recent = $conn->query("
    SELECT p.*, m.nama as nama_member 
    FROM presensi p 
    JOIN members m ON m.id = p.member_id 
    ORDER BY p.tanggal_kunjungan DESC 
    LIMIT 20
");
?>
<?php include 'template/header.php'; ?>

<div class="page-header animate-in">
    <h1>Catat Kunjungan</h1>
    <p>Rekam presensi kehadiran member gym.</p>
</div>

<div class="row g-4 animate-in animate-in-delay-1">
    <div class="col-lg-5">
        <div class="premium-card p-4">
            <h5 class="fw-bold mb-4"><i class="fas fa-clipboard-check me-2" style="color:var(--primary);"></i>Form Presensi</h5>
            <form method="POST" class="form-premium">
                <div class="mb-3">
                    <label class="form-label">Nama Member</label>
                    <select name="member_id" required class="form-select form-select-lg">
                        <option value="">-- Pilih Member --</option>
                        <?php while ($m = $members->fetch_assoc()): ?>
                            <option value="<?= $m['id'] ?>" <?= $selected_member_id == $m['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($m['nama']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tanggal & Waktu Kunjungan</label>
                    <input type="datetime-local" name="tanggal_kunjungan" value="<?= date('Y-m-d\TH:i') ?>" class="form-control form-control-lg">
                </div>
                <div class="mb-4">
                    <label class="form-label">Keterangan (opsional)</label>
                    <input type="text" name="keterangan" placeholder="Contoh: Latihan bebas" class="form-control form-control-lg">
                </div>
                <button type="submit" class="btn btn-gradient w-100 ripple py-3">
                    <i class="fas fa-check-circle"></i> Simpan Kunjungan
                </button>
            </form>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="premium-card p-4">
            <h5 class="fw-bold mb-4"><i class="fas fa-history me-2" style="color:var(--primary);"></i>20 Kunjungan Terakhir</h5>
            <?php if ($recent->num_rows > 0): ?>
                <div style="max-height:420px;overflow-y:auto;">
                    <?php while ($r = $recent->fetch_assoc()): ?>
                        <div class="d-flex align-items-center justify-content-between p-3 rounded-3 mb-2" style="background:var(--bg);transition:all var(--transition);" onmouseover="this.style.transform='translateX(4px)'" onmouseout="this.style.transform='none'">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:var(--primary-light);color:var(--primary);flex-shrink:0;">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div>
                                    <p class="fw-semibold mb-0" style="font-size:14px;"><?= htmlspecialchars($r['nama_member']) ?></p>
                                    <p class="text-secondary mb-0" style="font-size:12px;">
                                        <i class="far fa-clock me-1"></i><?= date('d/m/Y H:i', strtotime($r['tanggal_kunjungan'])) ?>
                                    </p>
                                </div>
                            </div>
                            <?php if ($r['keterangan']): ?>
                                <span class="badge-paket silver"><?= htmlspecialchars($r['keterangan']) ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-5 text-secondary">
                    <i class="fas fa-calendar-times" style="font-size:48px;opacity:0.3;display:block;margin-bottom:12px;"></i>
                    <p class="mb-0">Belum ada kunjungan.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'template/footer.php'; ?>
