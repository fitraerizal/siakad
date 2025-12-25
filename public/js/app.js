// Mobile Menu Toggle - Close menu ketika menu item diklik
document.addEventListener('DOMContentLoaded', function() {
    // Close mobile menu ketika menu item diklik (menggunakan event delegation)
    // HANYA untuk mobile sidebar, bukan desktop sidebar
    const mobileSidebar = document.getElementById('mobileSidebar');
    
    if (mobileSidebar) {
        // Handle penutupan menu untuk link biasa dan submenu link (HANYA di mobile)
        mobileSidebar.addEventListener('click', function(e) {
            // Skip jika klik pada accordion toggle atau elemen di dalamnya (biarkan Bootstrap handle)
            const isAccordionToggle = e.target.closest('.accordion-toggle');
            const isAccordionArrow = e.target.closest('.accordion-arrow');
            const isAccordionSubmenu = e.target.closest('.accordion-submenu');
            
            if (isAccordionToggle || isAccordionArrow || isAccordionSubmenu) {
                // Biarkan Bootstrap collapse handle accordion
                e.stopPropagation();
                return;
            }
            
            const clickedLink = e.target.closest('.nav-link');
            
            // Hanya tutup menu jika klik pada submenu link (bukan accordion toggle atau button)
            if (clickedLink && clickedLink.classList.contains('submenu-link') && clickedLink.href && clickedLink.href !== '#' && clickedLink.href !== 'javascript:void(0);') {
                // Close Bootstrap collapse setelah delay kecil untuk navigasi
                setTimeout(function() {
                    if (typeof bootstrap !== 'undefined') {
                        try {
                            const bsCollapse = bootstrap.Collapse.getInstance(mobileSidebar);
                            if (bsCollapse) {
                                bsCollapse.hide();
                            }
                        } catch (e) {
                            // Fallback: langsung hide menggunakan class
                            mobileSidebar.classList.remove('show');
                            mobileSidebar.style.display = 'none';
                        }
                    } else {
                        // Fallback jika Bootstrap belum load
                        mobileSidebar.classList.remove('show');
                        mobileSidebar.style.display = 'none';
                    }
                }, 150);
            }
            
            // Tutup menu jika klik pada link biasa (bukan accordion toggle atau button)
            if (clickedLink && !clickedLink.classList.contains('accordion-toggle') && !clickedLink.classList.contains('submenu-link') && clickedLink.tagName === 'A' && clickedLink.href && clickedLink.href !== '#' && clickedLink.href !== 'javascript:void(0);') {
                setTimeout(function() {
                    if (typeof bootstrap !== 'undefined') {
                        try {
                            const bsCollapse = bootstrap.Collapse.getInstance(mobileSidebar);
                            if (bsCollapse) {
                                bsCollapse.hide();
                            }
                        } catch (e) {
                            mobileSidebar.classList.remove('show');
                            mobileSidebar.style.display = 'none';
                        }
                    } else {
                        mobileSidebar.classList.remove('show');
                        mobileSidebar.style.display = 'none';
                    }
                }, 150);
            }
        });
    }
    
    // Smooth scroll untuk anchor links (skip accordion toggle dan collapse elements)
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        // Skip jika ini adalah accordion toggle, button, atau di dalam accordion menu
        if (anchor.closest('.accordion-menu-item') || 
            anchor.classList.contains('accordion-toggle') ||
            anchor.tagName === 'BUTTON') {
            return;
        }
        
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href !== '#' && href.length > 1) {
                const target = document.querySelector(href);
                // Skip jika target adalah accordion submenu atau collapse element
                if (target && 
                    !target.classList.contains('accordion-submenu') && 
                    !target.classList.contains('collapse') &&
                    !target.closest('.accordion-menu-item')) {
                    e.preventDefault();
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });
    
    // Handle tab change dengan URL parameter
    const tabs = document.querySelectorAll('[data-bs-toggle="tab"]');
    
    tabs.forEach(tab => {
        tab.addEventListener('shown.bs.tab', function(e) {
            const target = e.target.getAttribute('data-bs-target');
            if (target) {
                const tabName = target.replace('#', '');
                const url = new URL(window.location);
                url.searchParams.set('tab', tabName);
                window.history.pushState({}, '', url);
            }
        });
    });
    
    // Auto format nomor HP (hanya angka)
    const nomorHpInputs = document.querySelectorAll('input[name="nomor_hp"]');
    nomorHpInputs.forEach(input => {
        input.addEventListener('input', function(e) {
            e.target.value = e.target.value.replace(/[^0-9]/g, '');
        });
    });
    
    // Password confirmation validation
    const passwordInputs = document.querySelectorAll('input[name="password"]');
    const confirmPasswordInputs = document.querySelectorAll('input[name="confirm_password"]');
    
    passwordInputs.forEach((passwordInput, index) => {
        const confirmInput = confirmPasswordInputs[index];
        if (confirmInput) {
            confirmInput.addEventListener('input', function() {
                if (passwordInput.value && passwordInput.value !== confirmInput.value) {
                    confirmInput.setCustomValidity('Password tidak cocok');
                } else {
                    confirmInput.setCustomValidity('');
                }
            });
        }
    });
    
    // Logo preview
    const logoInputs = document.querySelectorAll('input[type="file"][name="logo_sekolah"]');
    logoInputs.forEach(input => {
        input.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('logo-preview');
                    if (preview) {
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    });
    
    // Auto format nama role ke snake_case
    const namaRoleInputs = document.querySelectorAll('input[name="nama_role"]');
    namaRoleInputs.forEach(input => {
        input.addEventListener('input', function(e) {
            let value = e.target.value;
            value = value.toLowerCase();
            value = value.replace(/\s+/g, '_');
            value = value.replace(/[^a-z0-9_]/g, '');
            e.target.value = value;
        });
    });
    
    // Toggle fields berdasarkan jenis user
    const jenisUserSelects = document.querySelectorAll('select[name="jenis_user"]');
    jenisUserSelects.forEach(select => {
        select.addEventListener('change', function() {
            const value = this.value;
            const adminFields = document.getElementById('adminFields');
            const userFields = document.getElementById('userFields');
            const usernameField = document.getElementById('username');
            const nomorHpField = document.getElementById('nomor_hp');
            
            if (value === 'admin') {
                if (adminFields) adminFields.style.display = 'block';
                if (userFields) userFields.style.display = 'none';
                if (usernameField) usernameField.required = true;
                if (nomorHpField) nomorHpField.required = false;
            } else if (value) {
                if (adminFields) adminFields.style.display = 'none';
                if (userFields) userFields.style.display = 'block';
                if (usernameField) usernameField.required = false;
                if (nomorHpField) nomorHpField.required = true;
            } else {
                if (adminFields) adminFields.style.display = 'none';
                if (userFields) userFields.style.display = 'none';
                if (usernameField) usernameField.required = false;
                if (nomorHpField) nomorHpField.required = false;
            }
        });
    });
    
    // Auto-dismiss alerts
    const alerts = document.querySelectorAll('.alert[data-auto-dismiss]');
    alerts.forEach(alert => {
        const delay = parseInt(alert.getAttribute('data-auto-dismiss')) || 5000;
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, delay);
    });
});

// Helper functions
function deleteUser(id, name) {
    if (confirm('Apakah Anda yakin ingin menghapus user "' + name + '"?\n\nTindakan ini tidak dapat dibatalkan!')) {
        const form = document.getElementById('deleteForm');
        if (form) {
            form.action = baseUrl + 'users/delete/' + id;
            form.submit();
        }
    }
}

function deleteRole(id, name) {
    if (confirm('Apakah Anda yakin ingin menghapus role "' + name + '"?\n\nTindakan ini tidak dapat dibatalkan!')) {
        const form = document.getElementById('deleteForm');
        if (form) {
            form.action = baseUrl + 'roles/delete/' + id;
            form.submit();
        }
    }
}

// Base URL helper (didefinisikan di header)
if (typeof baseUrl === 'undefined') {
    var baseUrl = '/';
}
