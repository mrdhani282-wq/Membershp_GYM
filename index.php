<?php
require 'koneksi.php';

$search = $_GET['search'] ?? '';
$filter_paket = $_GET['paket'] ?? '';

$where = [];
$params = [];
$types = '';

if ($search) {
    $where[] = 'm.nama LIKE ?';
    $params[] = "%$search%";
    $types .= 's';
}
if ($filter_paket) {
    $where[] = 'm.paket = ?';
    $params[] = $filter_paket;
    $types .= 's';
}

$sql = "SELECT m.*, 
        (SELECT COUNT(*) FROM presensi p WHERE p.member_id = m.id) as total_kunjungan
        FROM members m";

if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY m.id DESC';

$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$total_member = $conn->query("SELECT COUNT(*) as c FROM members")->fetch_assoc()['c'];
$total_trainer = $conn->query("SELECT COUNT(*) as c FROM trainers")->fetch_assoc()['c'];
$aktif_member = $conn->query("SELECT COUNT(*) as c FROM members WHERE status='Aktif'")->fetch_assoc()['c'];
$today_presensi = $conn->query("SELECT COUNT(*) as c FROM presensi WHERE DATE(tanggal_kunjungan) = CURDATE()")->fetch_assoc()['c'];
?>
<?php include 'template/header.php'; ?>

<div class="page-header animate-in">
    <h1>Daftar Member</h1>
    <p>Kelola seluruh data member gym dengan mudah.</p>
</div>

<div class="stats-grid animate-in animate-in-delay-1">
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-users"></i></div>
        <div class="stat-info">
            <div class="stat-label">Total Member</div>
            <div class="stat-value" data-target="<?= $total_member ?>">0</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-dumbbell"></i></div>
        <div class="stat-info">
            <div class="stat-label">Total Trainer</div>
            <div class="stat-value" data-target="<?= $total_trainer ?>">0</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-user-check"></i></div>
        <div class="stat-info">
            <div class="stat-label">Member Aktif</div>
            <div class="stat-value" data-target="<?= $aktif_member ?>">0</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-calendar-day"></i></div>
        <div class="stat-info">
            <div class="stat-label">Presensi Hari Ini</div>
            <div class="stat-value" data-target="<?= $today_presensi ?>">0</div>
        </div>
    </div>
</div>

<form method="GET" class="premium-card p-4 mb-4 animate-in animate-in-delay-2">
    <div class="row g-3 align-items-end">
        <div class="col-md-5">
            <label class="form-label fw-semibold text-secondary" style="font-size:13px;">Cari Nama Member</label>
            <div class="input-icon-group">
                <i class="fas fa-search input-icon"></i>
                <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Ketik nama member..." class="form-control form-control-lg rounded-pill ps-5" style="font-size:14px;">
            </div>
        </div>
        <div class="col-md-3">
            <label class="form-label fw-semibold text-secondary" style="font-size:13px;">Filter Paket</label>
            <select name="paket" class="form-select form-select-lg rounded-pill" style="font-size:14px;">
                <option value="">Semua Paket</option>
                <option value="Gold" <?= $filter_paket == 'Gold' ? 'selected' : '' ?>>Gold</option>
                <option value="Silver" <?= $filter_paket == 'Silver' ? 'selected' : '' ?>>Silver</option>
                <option value="Platinum" <?= $filter_paket == 'Platinum' ? 'selected' : '' ?>>Platinum</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label d-none d-md-block" style="font-size:13px;">&nbsp;</label>
            <button type="submit" class="btn btn-gradient w-100 ripple rounded-pill">
                <i class="fas fa-search"></i> Cari
            </button>
        </div>
        <div class="col-md-2">
            <label class="form-label d-none d-md-block" style="font-size:13px;">&nbsp;</label>
            <a href="tambah.php" class="btn btn-gradient w-100 ripple rounded-pill" style="background:linear-gradient(135deg,#22C55E,#16A34A);box-shadow:0 4px 14px rgba(34,197,94,0.3);">
                <i class="fas fa-plus"></i> Tambah
            </a>
        </div>
    </div>
</form>

<div class="premium-card animate-in animate-in-delay-3">
    <div class="table-responsive">
        <table class="table-premium">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Paket</th>
                    <th>Tanggal Join</th>
                    <th>Status</th>
                    <th>Kunjungan</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><span class="badge-id">#<?= $row['id'] ?></span></td>
                            <td class="fw-semibold"><?= htmlspecialchars($row['nama']) ?></td>
                            <td>
                                <span class="badge-paket <?= strtolower($row['paket']) ?>"><?= $row['paket'] ?></span>
                            </td>
                            <td><i class="far fa-calendar-alt me-1 text-secondary"></i><?= date('d/m/Y', strtotime($row['tanggal_join'])) ?></td>
                            <td>
                                <?php if ($row['status'] == 'Aktif'): ?>
                                    <span class="badge-status aktif"><span class="status-dot"></span>Aktif</span>
                                <?php else: ?>
                                    <span class="badge-status tidak-aktif"><span class="status-dot"></span>Tidak Aktif</span>
                                <?php endif; ?>
                            </td>
                            <td><i class="fas fa-check-circle me-1" style="color:var(--success);"></i><?= $row['total_kunjungan'] ?>x</td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="detail.php?id=<?= $row['id'] ?>" class="btn-action detail" title="Lihat Detail" data-tooltip="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="edit.php?id=<?= $row['id'] ?>" class="btn-action edit" title="Edit Member" data-tooltip="Edit">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>
                                    <a href="hapus.php?id=<?= $row['id'] ?>" class="btn-action delete" title="Hapus Member" data-tooltip="Hapus"
                                       onclick="return confirm('Yakin ingin menghapus member ini?')">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-secondary">
                            <i class="fas fa-users" style="font-size:48px;display:block;margin-bottom:12px;opacity:0.3;"></i>
                            <p class="fw-semibold mb-1">Tidak ada data member</p>
                            <p class="mb-0" style="font-size:13px;">Mulai dengan menambahkan member baru.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mt-4 animate-in animate-in-delay-4">
    <span class="text-secondary" style="font-size:13px;">Menampilkan <?= $result->num_rows ?> member</span>
    <ul class="pagination-premium mb-0">
        <li class="page-item active"><a class="page-link" href="#">1</a></li>
    </ul>
</div>

<a href="tambah.php" class="fab ripple" title="Tambah Member Baru">
    <i class="fas fa-plus"></i>
</a>

<?php include 'template/footer.php'; ?>
