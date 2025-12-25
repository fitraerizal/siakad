<?php
/**
 * Login Controller
 * Menangani authentication dan login
 */

class LoginController extends Controller
{
    private $userModel;
    
    public function __construct()
    {
        parent::__construct();
        $this->userModel = $this->model('User');
    }
    
    /**
     * Tampilkan halaman login
     */
    public function index()
    {
        // Jika sudah login, redirect ke dashboard
        if (Auth::check()) {
            $this->redirect('dashboard');
            return;
        }
        
        $data = [
            'title' => 'Login - SIAKAD SMP Negeri 1 Wangi-Wangi Selatan',
            'error' => $this->getFlash('error'),
            'success' => $this->getFlash('success')
        ];
        
        $this->view->setLayout('auth');
        $this->view('auth/login', $data);
    }
    
    /**
     * Proses login
     */
    public function process()
    {
        if (!$this->isPost()) {
            $this->redirect('login');
            return;
        }
        
        // Validate CSRF token
        if (!CSRF::validate()) {
            $this->setFlash('error', 'Token CSRF tidak valid');
            $this->redirect('login');
            return;
        }
        
        // Get input
        $loginType = $_POST['login_type'] ?? 'user'; // 'admin' atau 'user'
        $identifier = trim($_POST['identifier'] ?? ''); // username atau nomor_hp (jangan sanitize terlalu agresif)
        $password = $_POST['password'] ?? '';
        $remember = isset($_POST['remember']);
        
        // Sanitize identifier berdasarkan type
        if ($loginType === 'admin') {
            // Username: hanya trim, tidak hapus karakter khusus
            $identifier = trim($identifier);
        } else {
            // Nomor HP: hanya angka
            $identifier = preg_replace('/[^0-9]/', '', $identifier);
        }
        
        // Validate input
        $validator = new Validator([
            'identifier' => $identifier,
            'password' => $password
        ]);
        
        $validator->setRules([
            'identifier' => 'required',
            'password' => 'required'
        ]);
        
        if (!$validator->validate()) {
            $this->setFlash('error', $validator->firstError());
            $this->redirect('login');
            return;
        }
        
        // Check rate limiting
        $rateLimit = RateLimiter::checkAttempts($identifier);
        if (!$rateLimit['allowed']) {
            $this->setFlash('error', $rateLimit['message']);
            $this->redirect('login');
            return;
        }
        
        // Find user berdasarkan login type
        if ($loginType === 'admin') {
            // Admin menggunakan username
            $user = $this->userModel->findByUsername($identifier);
            $errorMessage = 'Username atau password salah';
        } else {
            // User biasa menggunakan nomor HP sebagai username
            // Cari berdasarkan username (yang berisi nomor HP) atau nomor_hp (untuk backward compatibility)
            $user = $this->userModel->findByUsername($identifier);
            if (!$user) {
                // Fallback: cari berdasarkan nomor_hp untuk data lama
                $user = $this->userModel->findByNomorHp($identifier);
            }
            $errorMessage = 'Nomor HP atau password salah';
        }
        
        if (!$user) {
            RateLimiter::recordAttempt($identifier);
            $remaining = RateLimiter::getRemainingAttempts($identifier);
            $this->setFlash('error', $errorMessage . '. Sisa percobaan: ' . $remaining);
            $this->redirect('login');
            return;
        }
        
        // Verify password
        if (!$this->userModel->verifyPassword($password, $user['password'])) {
            RateLimiter::recordAttempt($identifier);
            $remaining = RateLimiter::getRemainingAttempts($identifier);
            $this->setFlash('error', $errorMessage . '. Sisa percobaan: ' . $remaining);
            $this->redirect('login');
            return;
        }
        
        // Validasi login type sesuai dengan jenis user
        if ($loginType === 'admin' && $user['jenis_user'] !== 'admin') {
            $this->setFlash('error', 'Username ini bukan untuk admin. Gunakan nomor HP untuk login.');
            $this->redirect('login');
            return;
        }
        
        if ($loginType === 'user' && $user['jenis_user'] === 'admin') {
            $this->setFlash('error', 'Admin harus login menggunakan username.');
            $this->redirect('login');
            return;
        }
        
        // Check jika user aktif
        if (!$this->userModel->isActive($user['id'])) {
            $this->setFlash('error', 'Akun Anda tidak aktif. Silakan hubungi administrator.');
            $this->redirect('login');
            return;
        }
        
        // Get user roles
        $roles = $this->userModel->getRoles($user['id']);
        
        if (empty($roles)) {
            $this->setFlash('error', 'User tidak memiliki role. Silakan hubungi administrator.');
            $this->redirect('login');
            return;
        }
        
        // Prepare user data untuk session
        $userData = [
            'id' => $user['id'],
            'username' => $user['username'] ?? null,
            'nomor_hp' => $user['nomor_hp'] ?? null,
            'nama' => $user['nama'],
            'jenis_user' => $user['jenis_user'], // admin, guru, kepala_sekolah, staf
            'roles' => $roles, // Array of roles
            'email' => $user['email'] ?? '',
            'avatar' => $user['avatar'] ?? ''
        ];
        
        // Login user
        Auth::login($user['id'], $userData, $remember);
        
        // Clear rate limit attempts
        RateLimiter::clearAttempts($identifier);
        
        // Update last login
        $this->userModel->updateLastLogin($user['id']);
        
        // Redirect berdasarkan role utama
        $this->redirect('dashboard');
    }
    
    /**
     * Logout
     */
    public function logout()
    {
        Auth::logout();
        $this->setFlash('success', 'Anda telah berhasil logout');
        $this->redirect('login');
    }
}

