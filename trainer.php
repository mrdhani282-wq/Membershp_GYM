<?php
require 'koneksi.php';
session_start();

$action = $_GET['action'] ?? 'list';
$edit_trainer = null;
$success = $error = '';
$members = $conn->query("SELECT id, nama FROM members ORDER BY nama ASC");

if (isset($_SESSION['success'])) {
    $success = $_SESSION['success'];
    unset($_SESSION['success']);
}

// Handle POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action_type = $_POST['action_type'] ?? '';

    // Add / Edit Trainer
    if ($action_type == 'save_trainer') {
        $id = (int) ($_POST['id'] ?? 0);
        $nama = trim($_POST['nama']);
        $spesialisasi = trim($_POST['spesialisasi']);
        $no_telepon = trim($_POST['no_telepon']);

        if (!$nama) {
            $error = 'Nama trainer wajib diisi.';
        } elseif ($id > 0) {
            $stmt = $conn->prepare("UPDATE trainers SET nama=?, spesialisasi=?, no_telepon=? WHERE id=?");
            $stmt->bind_param('sssi', $nama, $spesialisasi, $no_telepon, $id);
            $stmt->execute();
            $_SESSION['success'] = 'Trainer berhasil diperbarui!';
            header('Location: trainer.php');
            exit;
        } else {
            $stmt = $conn->prepare("INSERT INTO trainers (nama, spesialisasi, no_telepon) VALUES (?, ?, ?)");
            $stmt->bind_param('sss', $nama, $spesialisasi, $no_telepon);
            $stmt->execute();
            $_SESSION['success'] = 'Trainer berhasil ditambahkan!';
            header('Location: trainer.php');
            exit;
        }
    }

    // Delete Trainer
    if ($action_type == 'delete_trainer') {
        $id = (int) ($_POST['id'] ?? 0);
        $conn->query("DELETE FROM member_trainer WHERE trainer_id = $id");
        $stmt = $conn->prepare("DELETE FROM trainers WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $_SESSION['success'] = 'Trainer berhasil dihapus!';
        header('Location: trainer.php');
        exit;
    }

    // Assign Trainer to Member
    if ($action_type == 'assign_trainer') {
        $member_id = (int) $_POST['member_id'];
        $trainer_id = (int) $_POST['trainer_id'];

        $check = $conn->query("SELECT id FROM member_trainer WHERE member_id = $member_id AND trainer_id = $trainer_id");
        if ($check->num_rows == 0) {
            $stmt = $conn->prepare("INSERT INTO member_trainer (member_id, trainer_id) VALUES (?, ?)");
            $stmt->bind_param('ii', $member_id, $trainer_id);
            $stmt->execute();
            $_SESSION['success'] = 'Trainer berhasil ditugaskan ke member!';
        } else {
            $error = 'Trainer sudah ditugaskan ke member ini.';
        }
        header('Location: trainer.php');
        exit;
    }

    // Unassign Trainer
    if ($action_type == 'unassign_trainer') {
        $id = (int) ($_POST['id'] ?? 0);
        $conn->query("DELETE FROM member_trainer WHERE id = $id");
        $_SESSION['success'] = 'Trainer berhasil dilepaskan dari member.';
        header('Location: trainer.php');
        exit;
    }
}

$trainers = $conn->query("SELECT * FROM trainers ORDER BY nama ASC");

$assignments = $conn->query("
    SELECT mt.id as mt_id, m.nama as member_nama, t.nama as trainer_nama, t.id as trainer_id
    FROM member_trainer mt 
    JOIN members m ON m.id = mt.member_id 
    JOIN trainers t ON t.id = mt.trainer_id 
    ORDER BY m.nama ASC
");

if ($action == 'edit' && isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $result = $conn->query("SELECT * FROM trainers WHERE id = $id");
    $edit_trainer = $result->fetch_assoc();
}
?>
<?php include 'template/header.php'; ?>

<div class="page-header animate-in">
    <h1>Manajemen Trainer</h1>
    <p>Kelola data personal trainer dan penugasannya ke member.</p>
</div>

<div class="row g-4 animate-in animate-in-delay-1">
    <div class="col-lg-4">
        <div class="premium-card p-4 mb-4">
            <h5 class="fw-bold mb-4">
                <i class="fas fa-<?= $edit_trainer ? 'edit' : 'user-plus' ?> me-2" style="color:var(--primary);"></i>
                <?= $edit_trainer ? 'Edit Trainer' : 'Tambah Trainer' ?>
            </h5>
            <form method="POST" class="form-premium">
                <input type="hidden" name="action_type" value="save_trainer">
                <?php if ($edit_trainer): ?>
                    <input type="hidden" name="id" value="<?= $edit_trainer['id'] ?>">
                <?php endif; ?>
                <div class="mb-3">
                    <label class="form-label">Nama Trainer</label>
                    <input type="text" name="nama" value="<?= htmlspecialchars($edit_trainer['nama'] ?? '') ?>" required class="form-control form-control-lg">
                </div>
                <div class="mb-3">
                    <label class="form-label">Spesialisasi</label>
                    <input type="text" name="spesialisasi" value="<?= htmlspecialchars($edit_trainer['spesialisasi'] ?? '') ?>" placeholder="Contoh: Bodybuilding, Yoga" class="form-control form-control-lg">
                </div>
                <div class="mb-4">
                    <label class="form-label">No. Telepon</label>
                    <input type="text" name="no_telepon" value="<?= htmlspecialchars($edit_trainer['no_telepon'] ?? '') ?>" placeholder="Contoh: 081234567890" class="form-control form-control-lg">
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-gradient ripple flex-fill">
                        <i class="fas fa-<?= $edit_trainer ? 'save' : 'plus' ?>"></i>
                        <?= $edit_trainer ? 'Simpan Perubahan' : 'Tambah' ?>
                    </button>
                    <?php if ($edit_trainer): ?>
                        <a href="trainer.php" class="btn btn-gradient-outline ripple">
                            <i class="fas fa-times"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <div class="premium-card p-4">
            <h5 class="fw-bold mb-4"><i class="fas fa-link me-2" style="color:var(--primary);"></i>Tugaskan ke Member</h5>
            <form method="POST" class="form-premium">
                <input type="hidden" name="action_type" value="assign_trainer">
                <div class="mb-3">
                    <label class="form-label">Member</label>
                    <select name="member_id" required class="form-select form-select-lg">
                        <option value="">-- Pilih Member --</option>
                        <?php $members->data_seek(0); while ($m = $members->fetch_assoc()): ?>
                            <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['nama']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="form-label">Trainer</label>
                    <select name="trainer_id" required class="form-select form-select-lg">
                        <option value="">-- Pilih Trainer --</option>
                        <?php $trainers->data_seek(0); while ($t = $trainers->fetch_assoc()): ?>
                            <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['nama']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-gradient ripple w-100" style="background:linear-gradient(135deg,var(--success),#16A34A);box-shadow:0 4px 14px rgba(34,197,94,0.3);">
                    <i class="fas fa-link"></i> Tugaskan
                </button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="premium-card p-4 mb-4">
            <h5 class="fw-bold mb-4"><i class="fas fa-list me-2" style="color:var(--primary);"></i>Daftar Trainer</h5>
            <?php if ($trainers->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table-premium">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Spesialisasi</th>
                                <th>No. Telepon</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $trainers->data_seek(0); while ($t = $trainers->fetch_assoc()): ?>
                                <tr>
                                    <td class="fw-semibold"><?= htmlspecialchars($t['nama']) ?></td>
                                    <td><?= htmlspecialchars($t['spesialisasi'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($t['no_telepon'] ?? '-') ?></td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="trainer.php?action=edit&id=<?= $t['id'] ?>" class="btn-action edit" title="Edit Trainer" data-tooltip="Edit">
                                                <i class="fas fa-pencil-alt"></i>
                                            </a>
                                            <form method="POST" onsubmit="return confirm('Yakin ingin menghapus trainer ini?')" class="d-inline">
                                                <input type="hidden" name="action_type" value="delete_trainer">
                                                <input type="hidden" name="id" value="<?= $t['id'] ?>">
                                                <button type="submit" class="btn-action delete" title="Hapus Trainer" data-tooltip="Hapus">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-4 text-secondary">
                    <i class="fas fa-dumbbell" style="font-size:48px;opacity:0.3;display:block;margin-bottom:12px;"></i>
                    <p class="mb-0">Belum ada trainer.</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="premium-card p-4">
            <h5 class="fw-bold mb-4"><i class="fas fa-tasks me-2" style="color:var(--primary);"></i>Penugasan Trainer</h5>
            <?php if ($assignments->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table-premium">
                        <thead>
                            <tr>
                                <th>Member</th>
                                <th>Trainer</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($a = $assignments->fetch_assoc()): ?>
                                <tr>
                                    <td class="fw-semibold"><?= htmlspecialchars($a['member_nama']) ?></td>
                                    <td><?= htmlspecialchars($a['trainer_nama']) ?></td>
                                    <td class="text-center">
                                        <form method="POST" onsubmit="return confirm('Lepaskan trainer dari member ini?')" class="d-inline">
                                            <input type="hidden" name="action_type" value="unassign_trainer">
                                            <input type="hidden" name="id" value="<?= $a['mt_id'] ?>">
                                            <button type="submit" class="btn-action delete" title="Lepaskan" data-tooltip="Lepaskan">
                                                <i class="fas fa-unlink"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-4 text-secondary">
                    <i class="fas fa-chain-broken" style="font-size:48px;opacity:0.3;display:block;margin-bottom:12px;"></i>
                    <p class="mb-0">Belum ada penugasan trainer.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'template/footer.php'; ?>
