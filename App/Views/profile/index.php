<?php
// Extract variables
$user = $user ?? [];
$userRoles = $userRoles ?? [];
?>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-0">Profil Saya</h2>
                <p class="text-muted">Kelola informasi profil Anda</p>
            </div>
            <div>
                <a href="<?= base_url('profile/edit') ?>" class="btn btn-primary">
                    <i class="bi bi-pencil-square me-2"></i>Edit Profil
                </a>
                <a href="<?= base_url('profile/changePassword') ?>" class="btn btn-outline-secondary">
                    <i class="bi bi-key me-2"></i>Ganti Password
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Profile Card -->
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="bi bi-person-circle me-2"></i>Informasi Profil
                </h5>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-4 text-center">
                        <div class="profile-avatar-large mb-3">
                            <?= strtoupper(substr($user['nama'] ?? 'U', 0, 1)) ?>
                        </div>
                        <h5 class="mb-1"><?= htmlspecialchars($user['nama'] ?? '-') ?></h5>
                        <p class="text-muted mb-0">
                            <span class="badge bg-primary">
                                <?= ucfirst(str_replace('_', ' ', $user['jenis_user'] ?? '-')) ?>
                            </span>
                        </p>
                    </div>
                    <div class="col-md-8">
                        <table class="table table-borderless">
                            <tr>
                                <td width="35%"><strong><i class="bi bi-person me-2"></i>Nama Lengkap:</strong></td>
                                <td><?= htmlspecialchars($user['nama'] ?? '-') ?></td>
                            </tr>
                            <tr>
                                <td><strong><i class="bi bi-at me-2"></i>Username:</strong></td>
                                <td>
                                    <?php if ($user['jenis_user'] === 'admin'): ?>
                                        <?= htmlspecialchars($user['username'] ?? '-') ?>
                                    <?php else: ?>
                                        <?= htmlspecialchars($user['nomor_hp'] ?? '-') ?>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <td><strong><i class="bi bi-envelope me-2"></i>Email:</strong></td>
                                <td><?= htmlspecialchars($user['email'] ?? '-') ?></td>
                            </tr>
                            <?php if ($user['jenis_user'] !== 'admin'): ?>
                            <tr>
                                <td><strong><i class="bi bi-phone me-2"></i>Nomor HP:</strong></td>
                                <td><?= htmlspecialchars($user['nomor_hp'] ?? '-') ?></td>
                            </tr>
                            <?php endif; ?>
                            <tr>
                                <td><strong><i class="bi bi-shield-check me-2"></i>Status:</strong></td>
                                <td>
                                    <?php if (($user['status'] ?? '') === 'aktif'): ?>
                                        <span class="badge bg-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Tidak Aktif</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <td><strong><i class="bi bi-tags me-2"></i>Roles:</strong></td>
                                <td>
                                    <?php if (!empty($userRoles)): ?>
                                        <?php foreach ($userRoles as $role): ?>
                                            <span class="badge bg-info me-1">
                                                <?= ucfirst(str_replace('_', ' ', $role)) ?>
                                            </span>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <td><strong><i class="bi bi-calendar-plus me-2"></i>Bergabung:</strong></td>
                                <td><?= $user['created_at'] ? date('d/m/Y', strtotime($user['created_at'])) : '-' ?></td>
                            </tr>
                            <?php if (!empty($user['last_login'])): ?>
                            <tr>
                                <td><strong><i class="bi bi-clock-history me-2"></i>Login Terakhir:</strong></td>
                                <td><?= date('d/m/Y H:i:s', strtotime($user['last_login'])) ?></td>
                            </tr>
                            <?php endif; ?>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <!-- Quick Actions -->
        <div class="card mb-3">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0">
                    <i class="bi bi-lightning-fill me-2"></i>Quick Actions
                </h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="<?= base_url('profile/edit') ?>" class="btn btn-outline-primary">
                        <i class="bi bi-pencil-square me-2"></i>Edit Profil
                    </a>
                    <a href="<?= base_url('profile/changePassword') ?>" class="btn btn-outline-warning">
                        <i class="bi bi-key me-2"></i>Ganti Password
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Security Info -->
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h6 class="mb-0">
                    <i class="bi bi-shield-lock me-2"></i>Keamanan
                </h6>
            </div>
            <div class="card-body">
                <div class="mb-2">
                    <small class="text-muted d-block">Password terakhir diubah:</small>
                    <strong><?= !empty($user['updated_at']) ? date('d/m/Y', strtotime($user['updated_at'])) : '-' ?></strong>
                </div>
                <div class="mb-2">
                    <small class="text-muted d-block">IP Terakhir:</small>
                    <strong><?= htmlspecialchars($user['last_login_ip'] ?? '-') ?></strong>
                </div>
                <hr>
                <small class="text-muted">
                    <i class="bi bi-info-circle me-1"></i>
                    Pastikan password Anda kuat dan tidak dibagikan kepada siapa pun.
                </small>
            </div>
        </div>
    </div>
</div>

<style>
.profile-avatar-large {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
    font-weight: bold;
    margin: 0 auto;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}
</style>

