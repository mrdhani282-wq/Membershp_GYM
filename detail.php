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

$trainers = $conn->query("
    SELECT t.* FROM trainers t
    JOIN member_trainer mt ON mt.trainer_id = t.id
    WHERE mt.member_id = $id
");

$presensi = $conn->query("
    SELECT * FROM presensi 
    WHERE member_id = $id 
    ORDER BY tanggal_kunjungan DESC
");

$total_kunjungan = $presensi->num_rows;

$success = $_SESSION['success'] ?? '';
unset($_SESSION['success']);
?>
<?php include 'template/header.php'; ?>

<div class="page-header animate-in">
    <h1>Detail Member</h1>
    <p>Informasi lengkap dan riwayat keanggotaan.</p>
</div>

<?php if ($success): ?>
    <div data-flash data-flash-type="success" data-flash-title="Berhasil" style="display:none;"><?= $success ?></div>
<?php endif; ?>

<div class="row g-4 animate-in animate-in-delay-1">
    <div class="col-lg-4">
        <div class="premium-card p-4 text-center">
            <div class="position-relative d-inline-block mb-3">
                <div class="rounded-circle overflow-hidden border border-4" style="width:120px;height:120px;border-color:var(--border) !important;">
                    <?php if ($member['foto_profil'] && file_exists('assets/uploads/' . $member['foto_profil'])): ?>
                        <img src="assets/uploads/<?= $member['foto_profil'] ?>" alt="Foto Profil" class="w-100 h-100" style="object-fit:cover;">
                    <?php else: ?>
                        <div class="w-100 h-100 d-flex align-items-center justify-content-center" style="background:var(--primary-light);color:var(--primary);font-size:40px;font-weight:700;">
                            <?= strtoupper(substr($member['nama'], 0, 1)) ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <h4 class="fw-bold mb-1"><?= htmlspecialchars($member['nama']) ?></h4>
            <p class="text-secondary mb-3" style="font-size:13px;">Member #<?= $member['id'] ?></p>
            <div class="d-flex justify-content-center gap-2 mb-4">
                <?php
                $badge = match($member['paket']) {
                    'Gold' => 'gold',
                    'Silver' => 'silver',
                    'Platinum' => 'platinum',
                };
                ?>
                <span class="badge-paket <?= $badge ?>"><?= $member['paket'] ?></span>
                <?php if ($member['status'] == 'Aktif'): ?>
                    <span class="badge-status aktif"><span class="status-dot"></span>Aktif</span>
                <?php else: ?>
                    <span class="badge-status tidak-aktif"><span class="status-dot"></span>Tidak Aktif</span>
                <?php endif; ?>
            </div>
            <div class="d-flex justify-content-center gap-2">
                <a href="edit.php?id=<?= $id ?>" class="btn btn-gradient ripple">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <a href="presensi.php?member_id=<?= $id ?>" class="btn btn-gradient-outline ripple">
                    <i class="fas fa-calendar-plus"></i> Presensi
                </a>
            </div>
        </div>

        <div class="premium-card p-4 mt-4">
            <h5 class="fw-bold mb-3"><i class="fas fa-notes-medical me-2" style="color:var(--primary);"></i>Data Fisik</h5>
            <div class="d-flex justify-content-between py-2 border-bottom" style="border-color:var(--border) !important;">
                <span class="text-secondary">Berat Badan</span>
                <span class="fw-semibold"><?= $member['berat_badan'] ? $member['berat_badan'] . ' kg' : '-' ?></span>
            </div>
            <div class="d-flex justify-content-between py-2 border-bottom" style="border-color:var(--border) !important;">
                <span class="text-secondary">Tinggi Badan</span>
                <span class="fw-semibold"><?= $member['tinggi_badan'] ? $member['tinggi_badan'] . ' cm' : '-' ?></span>
            </div>
            <div class="d-flex justify-content-between py-2 border-bottom" style="border-color:var(--border) !important;">
                <span class="text-secondary">Tanggal Join</span>
                <span class="fw-semibold"><?= date('d/m/Y', strtotime($member['tanggal_join'])) ?></span>
            </div>
            <div class="d-flex justify-content-between py-2">
                <span class="text-secondary">Total Kunjungan</span>
                <span class="fw-semibold"><?= $total_kunjungan ?>x</span>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="premium-card p-4 mb-4">
            <h5 class="fw-bold mb-3"><i class="fas fa-dumbbell me-2" style="color:var(--primary);"></i>Personal Trainer</h5>
            <?php if ($trainers->num_rows > 0): ?>
                <div class="row g-3">
                    <?php while ($t = $trainers->fetch_assoc()): ?>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-3 p-3 rounded-4" style="background:var(--bg);">
                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width:44px;height:44px;background:var(--primary-light);color:var(--primary);font-size:16px;flex-shrink:0;">
                                    <?= strtoupper(substr($t['nama'], 0, 1)) ?>
                                </div>
                                <div>
                                    <p class="fw-semibold mb-0" style="font-size:14px;"><?= htmlspecialchars($t['nama']) ?></p>
                                    <p class="text-secondary mb-0" style="font-size:12px;"><?= htmlspecialchars($t['spesialisasi']) ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-4 text-secondary">
                    <i class="fas fa-user-slash" style="font-size:32px;opacity:0.3;display:block;margin-bottom:8px;"></i>
                    <p class="mb-0">Belum ada personal trainer yang ditugaskan.</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="premium-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0"><i class="fas fa-history me-2" style="color:var(--primary);"></i>Riwayat Kunjungan</h5>
                <a href="presensi.php?member_id=<?= $id ?>" class="btn btn-gradient ripple" style="padding:6px 16px;font-size:12px;">
                    <i class="fas fa-plus"></i> Tambah
                </a>
            </div>
            <?php if ($total_kunjungan > 0): ?>
                <div class="table-responsive">
                    <table class="table-premium">
                        <thead>
                            <tr>
                                <th style="width:50px;">#</th>
                                <th>Tanggal & Waktu</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $presensi->data_seek(0);
                            $no = 1;
                            while ($p = $presensi->fetch_assoc()):
                            ?>
                                <tr>
                                    <td><span class="badge-id"><?= $no++ ?></span></td>
                                    <td><i class="far fa-clock me-1 text-secondary"></i><?= date('d/m/Y H:i', strtotime($p['tanggal_kunjungan'])) ?></td>
                                    <td><?= htmlspecialchars($p['keterangan'] ?? '-') ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-4 text-secondary">
                    <i class="fas fa-calendar-times" style="font-size:32px;opacity:0.3;display:block;margin-bottom:8px;"></i>
                    <p class="mb-0">Belum ada riwayat kunjungan.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'template/footer.php'; ?>
