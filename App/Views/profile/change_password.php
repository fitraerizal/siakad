<?php
// Extract variables
$user = $user ?? [];
?>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-0">Ganti Password</h2>
                <p class="text-muted">Ubah password akun Anda</p>
            </div>
            <div>
                <a href="<?= base_url('profile') ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">
                    <i class="bi bi-key me-2"></i>Form Ganti Password
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= base_url('profile/updatePassword') ?>" id="changePasswordForm">
                    <?= CSRF::field() ?>
                    
                    <div class="mb-3">
                        <label for="current_password" class="form-label">
                            <i class="bi bi-lock me-1"></i>Password Lama <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <input type="password" 
                                   class="form-control" 
                                   id="current_password" 
                                   name="current_password" 
                                   required>
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('current_password')">
                                <i class="bi bi-eye" id="toggle_current_password"></i>
                            </button>
                        </div>
                        <div class="form-text">Masukkan password lama Anda</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="new_password" class="form-label">
                            <i class="bi bi-key me-1"></i>Password Baru <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <input type="password" 
                                   class="form-control" 
                                   id="new_password" 
                                   name="new_password" 
                                   minlength="6" 
                                   required>
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('new_password')">
                                <i class="bi bi-eye" id="toggle_new_password"></i>
                            </button>
                        </div>
                        <div class="form-text">Password baru minimal 6 karakter</div>
                        <div class="password-strength mt-2">
                            <div class="progress" style="height: 5px;">
                                <div class="progress-bar" id="password-strength-bar" role="progressbar" style="width: 0%"></div>
                            </div>
                            <small id="password-strength-text" class="text-muted"></small>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">
                            <i class="bi bi-key-fill me-1"></i>Konfirmasi Password Baru <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <input type="password" 
                                   class="form-control" 
                                   id="confirm_password" 
                                   name="confirm_password" 
                                   minlength="6" 
                                   required>
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('confirm_password')">
                                <i class="bi bi-eye" id="toggle_confirm_password"></i>
                            </button>
                        </div>
                        <div class="form-text">Masukkan ulang password baru</div>
                        <div id="password-match" class="mt-2"></div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?= base_url('profile') ?>" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-2"></i>Batal
                        </a>
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-check-circle me-2"></i>Ubah Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0">
                    <i class="bi bi-info-circle me-2"></i>Tips Password
                </h6>
            </div>
            <div class="card-body">
                <p class="small text-muted">
                    <strong>Password yang kuat:</strong>
                </p>
                <ul class="small text-muted">
                    <li>Minimal 6 karakter</li>
                    <li>Lebih baik jika kombinasi huruf dan angka</li>
                    <li>Hindari menggunakan informasi pribadi</li>
                    <li>Jangan gunakan password yang sama dengan akun lain</li>
                    <li>Ganti password secara berkala</li>
                </ul>
                <hr>
                <p class="small text-muted mb-0">
                    <i class="bi bi-shield-check me-1"></i>
                    Password Anda dienkripsi dan aman.
                </p>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const toggle = document.getElementById('toggle_' + inputId);
    
    if (input.type === 'password') {
        input.type = 'text';
        toggle.classList.remove('bi-eye');
        toggle.classList.add('bi-eye-slash');
    } else {
        input.type = 'password';
        toggle.classList.remove('bi-eye-slash');
        toggle.classList.add('bi-eye');
    }
}

// Password strength checker
document.getElementById('new_password').addEventListener('input', function() {
    const password = this.value;
    const strengthBar = document.getElementById('password-strength-bar');
    const strengthText = document.getElementById('password-strength-text');
    
    let strength = 0;
    let text = '';
    let color = '';
    
    if (password.length >= 6) {
        strength += 25;
    }
    if (password.length >= 8) {
        strength += 25;
    }
    if (password.match(/[a-z]/) && password.match(/[A-Z]/)) {
        strength += 25;
    }
    if (password.match(/[0-9]/)) {
        strength += 25;
    }
    
    if (strength <= 25) {
        text = 'Lemah';
        color = 'bg-danger';
    } else if (strength <= 50) {
        text = 'Cukup';
        color = 'bg-warning';
    } else if (strength <= 75) {
        text = 'Baik';
        color = 'bg-info';
    } else {
        text = 'Sangat Kuat';
        color = 'bg-success';
    }
    
    strengthBar.style.width = strength + '%';
    strengthBar.className = 'progress-bar ' + color;
    strengthText.textContent = 'Kekuatan: ' + text;
});

// Password match checker
document.getElementById('confirm_password').addEventListener('input', function() {
    const newPassword = document.getElementById('new_password').value;
    const confirmPassword = this.value;
    const matchDiv = document.getElementById('password-match');
    
    if (confirmPassword === '') {
        matchDiv.innerHTML = '';
        return;
    }
    
    if (newPassword === confirmPassword) {
        matchDiv.innerHTML = '<small class="text-success"><i class="bi bi-check-circle me-1"></i>Password cocok</small>';
    } else {
        matchDiv.innerHTML = '<small class="text-danger"><i class="bi bi-x-circle me-1"></i>Password tidak cocok</small>';
    }
});

// Form validation
document.getElementById('changePasswordForm').addEventListener('submit', function(e) {
    const newPassword = document.getElementById('new_password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    
    if (newPassword !== confirmPassword) {
        e.preventDefault();
        alert('Password baru dan konfirmasi password tidak cocok!');
        return false;
    }
    
    if (newPassword.length < 6) {
        e.preventDefault();
        alert('Password baru minimal 6 karakter!');
        return false;
    }
});
</script>

