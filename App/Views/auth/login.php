<?php
// Extract variables
$error = $error ?? null;
$success = $success ?? null;
$loginType = old('login_type', 'user'); // Default 'user'
?>

<?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show tw-shadow-lg" role="alert">
        <div class="d-flex align-items-center">
            <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
            <span class="flex-grow-1"><?= htmlspecialchars($error) ?></span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success alert-dismissible fade show tw-shadow-lg" role="alert">
        <div class="d-flex align-items-center">
            <i class="bi bi-check-circle-fill me-2 fs-5"></i>
            <span class="flex-grow-1"><?= htmlspecialchars($success) ?></span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
<?php endif; ?>

<form action="<?= base_url('login/process') ?>" method="POST" id="loginForm" class="tw-space-y-4">
    <?= CSRF::field() ?>
    
    <!-- Login Type Selection -->
    <div class="mb-4">
        <label class="form-label fw-semibold tw-text-gray-700 tw-mb-2">
            <i class="bi bi-person-badge-fill me-2 tw-text-purple-600"></i>Jenis Login
        </label>
        <div class="btn-group w-100" role="group">
            <input type="radio" class="btn-check" name="login_type" id="login_user" value="user" <?= $loginType === 'user' ? 'checked' : '' ?>>
            <label class="btn btn-outline-primary" for="login_user">
                <i class="bi bi-person-fill me-2"></i>User (Nomor HP)
            </label>
            
            <input type="radio" class="btn-check" name="login_type" id="login_admin" value="admin" <?= $loginType === 'admin' ? 'checked' : '' ?>>
            <label class="btn btn-outline-primary" for="login_admin">
                <i class="bi bi-shield-lock-fill me-2"></i>Admin (Username)
            </label>
        </div>
    </div>
    
    <!-- Identifier Field (Username atau Nomor HP) -->
    <div class="mb-4" id="identifierField">
        <label for="identifier" class="form-label fw-semibold tw-text-gray-700 tw-mb-2" id="identifierLabel">
            <i class="bi bi-phone-fill me-2 tw-text-purple-600"></i>Nomor HP
        </label>
        <div class="input-group input-group-lg">
            <span class="input-group-text bg-white border-end-0" id="identifierIcon">
                <i class="bi bi-telephone-fill tw-text-gray-400"></i>
            </span>
            <input 
                type="text" 
                class="form-control border-start-0 tw-shadow-sm focus:tw-ring-2 focus:tw-ring-purple-500 focus:tw-border-purple-500" 
                id="identifier" 
                name="identifier" 
                placeholder="08xxxxxxxxxx"
                value="<?= old('identifier', '') ?>"
                required
                autofocus
                autocomplete="off"
            >
        </div>
        <small class="text-muted tw-text-xs tw-mt-1 tw-block" id="identifierHelp">
            <i class="bi bi-info-circle me-1"></i>Gunakan nomor HP sebagai username
        </small>
    </div>
    
    <!-- Password Field -->
    <div class="mb-4">
        <label for="password" class="form-label fw-semibold tw-text-gray-700 tw-mb-2">
            <i class="bi bi-lock-fill me-2 tw-text-purple-600"></i>Password
        </label>
        <div class="input-group input-group-lg">
            <span class="input-group-text bg-white border-end-0">
                <i class="bi bi-key-fill tw-text-gray-400"></i>
            </span>
            <input 
                type="password" 
                class="form-control border-start-0 border-end-0 tw-shadow-sm focus:tw-ring-2 focus:tw-ring-purple-500 focus:tw-border-purple-500" 
                id="password" 
                name="password" 
                placeholder="Masukkan password Anda"
                required
                autocomplete="current-password"
            >
            <button 
                class="btn btn-outline-secondary border-start-0 tw-transition-all tw-duration-300" 
                type="button" 
                id="togglePassword"
                title="Tampilkan/Sembunyikan Password"
            >
                <i class="bi bi-eye" id="eyeIcon"></i>
            </button>
        </div>
    </div>
    
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div class="form-check">
            <input 
                type="checkbox" 
                class="form-check-input tw-cursor-pointer" 
                id="remember" 
                name="remember"
                style="accent-color: #667eea;"
            >
            <label class="form-check-label tw-cursor-pointer tw-text-gray-600" for="remember">
                Ingat saya
            </label>
        </div>
    </div>
    
    <div class="d-grid mb-3">
        <button type="submit" class="btn btn-primary btn-lg fw-semibold tw-py-3 tw-shadow-lg hover:tw-shadow-xl tw-transition-all tw-duration-300">
            <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
        </button>
    </div>
    
    <div class="text-center">
        <small class="text-muted tw-text-xs">
            <i class="bi bi-shield-check me-1"></i>
            Sistem Informasi Akademik SMP Negeri 1 Wangi-Wangi Selatan
        </small>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const loginUser = document.getElementById('login_user');
    const loginAdmin = document.getElementById('login_admin');
    const identifierField = document.getElementById('identifier');
    const identifierLabel = document.getElementById('identifierLabel');
    const identifierIcon = document.getElementById('identifierIcon');
    const identifierHelp = document.getElementById('identifierHelp');
    
    // Toggle login type
    function updateLoginType() {
        const isAdmin = loginAdmin.checked;
        
        if (isAdmin) {
            // Admin mode - Username
            identifierLabel.innerHTML = '<i class="bi bi-person-fill me-2 tw-text-purple-600"></i>Username';
            identifierIcon.innerHTML = '<i class="bi bi-person-badge-fill tw-text-gray-400"></i>';
            identifierField.placeholder = 'Masukkan username';
            identifierField.setAttribute('autocomplete', 'username');
            identifierHelp.innerHTML = '<i class="bi bi-info-circle me-1"></i>Gunakan username untuk login sebagai admin';
            
            // Remove number-only restriction
            identifierField.removeEventListener('input', formatNomorHp);
        } else {
            // User mode - Nomor HP
            identifierLabel.innerHTML = '<i class="bi bi-phone-fill me-2 tw-text-purple-600"></i>Nomor HP';
            identifierIcon.innerHTML = '<i class="bi bi-telephone-fill tw-text-gray-400"></i>';
            identifierField.placeholder = '08xxxxxxxxxx';
            identifierField.setAttribute('autocomplete', 'tel');
            identifierHelp.innerHTML = '<i class="bi bi-info-circle me-1"></i>Gunakan nomor HP sebagai username';
            
            // Add number-only restriction
            identifierField.addEventListener('input', formatNomorHp);
        }
        
        // Clear field
        identifierField.value = '';
        identifierField.focus();
    }
    
    // Format nomor HP (only numbers, max 13 digits)
    function formatNomorHp(e) {
        let value = e.target.value.replace(/[^0-9]/g, '');
        if (value.length > 13) {
            value = value.substring(0, 13);
        }
        e.target.value = value;
    }
    
    // Event listeners untuk login type
    loginUser.addEventListener('change', updateLoginType);
    loginAdmin.addEventListener('change', updateLoginType);
    
    // Initialize
    updateLoginType();
    
    // Toggle password visibility
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');
    
    if (togglePassword) {
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Update icon dengan animasi
            eyeIcon.style.transition = 'transform 0.3s ease';
            eyeIcon.style.transform = 'scale(0.8)';
            
            setTimeout(() => {
                if (type === 'password') {
                    eyeIcon.classList.remove('bi-eye-fill');
                    eyeIcon.classList.add('bi-eye');
                } else {
                    eyeIcon.classList.remove('bi-eye');
                    eyeIcon.classList.add('bi-eye-fill');
                }
                eyeIcon.style.transform = 'scale(1)';
            }, 150);
        });
    }
    
    // Add focus effect to inputs
    [identifierField, passwordInput].forEach(input => {
        if (input) {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.02)';
                this.parentElement.style.transition = 'transform 0.2s ease';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });
        }
    });
    
    // Form validation dengan visual feedback
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            const identifier = identifierField.value.trim();
            const password = passwordInput.value;
            const isAdmin = loginAdmin.checked;
            
            if (!identifier) {
                e.preventDefault();
                identifierField.classList.add('is-invalid');
                return false;
            }
            
            // Validasi khusus untuk nomor HP (user mode)
            if (!isAdmin && (identifier.length < 10 || identifier.length > 13)) {
                e.preventDefault();
                identifierField.classList.add('is-invalid');
                identifierHelp.textContent = 'Nomor HP harus 10-13 digit';
                identifierHelp.classList.add('text-danger');
                return false;
            }
            
            if (!password || password.length < 6) {
                e.preventDefault();
                passwordInput.classList.add('is-invalid');
                return false;
            }
        });
    }
    
    // Remove invalid class on input
    [identifierField, passwordInput].forEach(input => {
        if (input) {
            input.addEventListener('input', function() {
                this.classList.remove('is-invalid');
                if (this === identifierField) {
                    identifierHelp.classList.remove('text-danger');
                }
            });
        }
    });
    
    // Auto dismiss alerts dengan animasi
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(() => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }, 500);
        }, 5000);
    });
    
    // Add loading state pada submit button
    if (loginForm) {
        loginForm.addEventListener('submit', function() {
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';
            }
        });
    }
});
</script>
