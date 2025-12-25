<?php
// Get current user data
$currentUser = Auth::user();
$userRoles = Auth::roles();
$jenisUser = $currentUser['jenis_user'] ?? '';
$currentPage = $page ?? '';

// Menu items berdasarkan jenis user dan roles
$menuItems = [];

// Menu untuk semua user
$menuItems['main'] = [
    [
        'url' => base_url('dashboard'),
        'icon' => 'bi-speedometer2',
        'label' => 'Dashboard',
        'page' => 'dashboard'
    ]
];

// Menu untuk Admin
if ($jenisUser === 'admin' || Auth::hasRole('admin')) {
    $menuItems['admin'] = [
        [
            'url' => base_url('users'),
            'icon' => 'bi-people',
            'label' => 'Manajemen User',
            'page' => 'users'
        ],
        [
            'url' => base_url('roles'),
            'icon' => 'bi-shield-check',
            'label' => 'Manajemen Role',
            'page' => 'roles'
        ],
        [
            'url' => base_url('classes'),
            'icon' => 'bi-bookmark',
            'label' => 'Manajemen Kelas',
            'page' => 'classes'
        ],
        [
            'url' => base_url('students'),
            'icon' => 'bi-person-badge',
            'label' => 'Manajemen Siswa',
            'page' => 'students'
        ],
        [
            'url' => base_url('subjects'),
            'icon' => 'bi-book',
            'label' => 'Manajemen Mata Pelajaran',
            'page' => 'subjects'
        ],
        [
            'url' => base_url('teachers'),
            'icon' => 'bi-person-badge',
            'label' => 'Manajemen Guru',
            'page' => 'teachers'
        ],
        [
            'url' => base_url('settings'),
            'icon' => 'bi-gear',
            'label' => 'Pengaturan',
            'page' => 'settings'
        ]
    ];
}

// Menu untuk Kepala Sekolah
if ($jenisUser === 'kepala_sekolah' || Auth::hasRole('kepala_sekolah')) {
    $menuItems['kepala_sekolah'] = [
        [
            'url' => base_url('reports'),
            'icon' => 'bi-file-earmark-text',
            'label' => 'Laporan',
            'page' => 'reports'
        ]
    ];
}

// Menu untuk Guru berdasarkan roles
if ($jenisUser === 'guru') {
    $guruMenus = [];
    
    // Guru BK
    if (Auth::hasRole('guru_bk')) {
        $guruMenus[] = [
            'url' => base_url('bimbingan-konseling'),
            'icon' => 'bi-heart',
            'label' => 'Bimbingan Konseling',
            'page' => 'bimbingan-konseling'
        ];
    }
    
    // Guru Mapel
    if (Auth::hasRole('guru_mapel')) {
        $guruMenus[] = [
            'url' => base_url('gurumapel'),
            'icon' => 'bi-book',
            'label' => 'Mata Pelajaran',
            'page' => 'mata-pelajaran'
        ];
        $guruMenus[] = [
            'url' => base_url('nilai'),
            'icon' => 'bi-clipboard-data',
            'label' => 'Nilai',
            'page' => 'nilai'
        ];
    }
    
    // Guru Wali / Wali Kelas
    if (Auth::hasRole(['guru_wali', 'wali_kelas'])) {
        $guruMenus[] = [
            'url' => base_url('kelas'),
            'icon' => 'bi-people-fill',
            'label' => 'Kelas',
            'page' => 'kelas'
        ];
        $guruMenus[] = [
            'url' => base_url('siswa'),
            'icon' => 'bi-person-badge',
            'label' => 'Siswa',
            'page' => 'siswa'
        ];
    }
    
    // Wakil Kepala Sekolah Bidang Kurikulum
    if (Auth::hasRole('wakil_kepala_sekolah_bidang_kurikulum')) {
        // Menu accordion Kurikulum
        $guruMenus[] = [
            'type' => 'accordion',
            'label' => 'Kurikulum',
            'icon' => 'bi-book',
            'page' => 'kurikulum', // Untuk menentukan active state
            'items' => [
                [
                    'url' => base_url('kurikulum'),
                    'icon' => 'bi-journal-text',
                    'label' => 'Data Mengajar',
                    'page' => 'kurikulum'
                ],
                [
                    'url' => base_url('matapelajarankurikulum'),
                    'icon' => 'bi-book-half',
                    'label' => 'Kelola Mata Pelajaran',
                    'page' => 'mata-pelajaran-kurikulum'
                ],
                [
                    'url' => base_url('manajemenkurikulum'),
                    'icon' => 'bi-journal-bookmark',
                    'label' => 'Manajemen Kurikulum',
                    'page' => 'manajemen-kurikulum'
                ],
                [
                    'url' => base_url('jadwal'),
                    'icon' => 'bi-calendar-week',
                    'label' => 'Jadwal Pelajaran',
                    'page' => 'jadwal'
                ],
                [
                    'url' => base_url('piket'),
                    'icon' => 'bi-calendar-check',
                    'label' => 'Jadwal Piket',
                    'page' => 'piket'
                ]
            ]
        ];
    }
    
    // Wakil Kepala Sekolah Bidang Kesiswaan
    if (Auth::hasRole('wakil_kepala_sekolah_bidang_kesiswaan')) {
        $guruMenus[] = [
            'url' => base_url('kesiswaan'),
            'icon' => 'bi-person-check',
            'label' => 'Kesiswaan',
            'page' => 'kesiswaan'
        ];
    }
    
    if (!empty($guruMenus)) {
        $menuItems['guru'] = $guruMenus;
    }
}

// Menu untuk Staf
if ($jenisUser === 'staf') {
    $stafMenus = [];
    
    // Staf TU
    if (Auth::hasRole('staf_tu')) {
        $stafMenus[] = [
            'url' => base_url('tata-usaha'),
            'icon' => 'bi-folder',
            'label' => 'Tata Usaha',
            'page' => 'tata-usaha'
        ];
        $stafMenus[] = [
            'url' => base_url('surat'),
            'icon' => 'bi-envelope',
            'label' => 'Surat',
            'page' => 'surat'
        ];
    }
    
    if (!empty($stafMenus)) {
        $menuItems['staf'] = $stafMenus;
    }
}

// Menu Laporan (untuk Admin dan Kepala Sekolah)
if (Auth::hasRole(['admin', 'kepala_sekolah'])) {
    if (!isset($menuItems['laporan'])) {
        $menuItems['laporan'] = [
            [
                'url' => base_url('reports'),
                'icon' => 'bi-file-earmark-text',
                'label' => 'Laporan',
                'page' => 'reports'
            ]
        ];
    }
}

// Menu Presensi untuk user non-admin
if ($jenisUser !== 'admin') {
    $menuItems['presensi'] = [
        [
            'url' => base_url('absensi/riwayat'),
            'icon' => 'bi-calendar-check',
            'label' => 'Riwayat Presensi',
            'page' => 'absensi'
        ]
    ];
}

// Menu untuk semua user (bawah)
$menuItems['user'] = [
    [
        'url' => base_url('profile'),
        'icon' => 'bi-person',
        'label' => 'Profil',
        'page' => 'profile'
    ],
    [
        'url' => base_url('login/logout'),
        'icon' => 'bi-box-arrow-right',
        'label' => 'Logout',
        'page' => 'logout'
    ]
];
?>

<?php 
// Determine if this is mobile menu
$isMobile = isset($isMobileMenu) && $isMobileMenu;
?>
<nav class="nav flex-column <?= $isMobile ? '' : 'mt-4' ?>">
    <!-- Main Menu -->
    <?php if (isset($menuItems['main'])): ?>
        <?php foreach ($menuItems['main'] as $item): ?>
            <?php if (isset($item['url']) && isset($item['label'])): ?>
                <a class="nav-link <?= $currentPage === ($item['page'] ?? '') ? 'active' : '' ?>" 
                   href="<?= $item['url'] ?>">
                    <?php if (!empty($item['icon'])): ?>
                        <i class="bi <?= $item['icon'] ?>"></i>
                    <?php endif; ?>
                    <?= $item['label'] ?>
                </a>
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endif; ?>
    
    <!-- Admin Menu -->
    <?php if (isset($menuItems['admin'])): ?>
        <div class="menu-section">
            <div class="menu-section-title">Administrasi</div>
            <?php foreach ($menuItems['admin'] as $item): ?>
                <?php if (isset($item['url']) && isset($item['label'])): ?>
                    <a class="nav-link <?= $currentPage === ($item['page'] ?? '') ? 'active' : '' ?>" 
                       href="<?= $item['url'] ?>">
                        <?php if (!empty($item['icon'])): ?>
                            <i class="bi <?= $item['icon'] ?>"></i>
                        <?php endif; ?>
                        <?= $item['label'] ?>
                    </a>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <!-- Kepala Sekolah Menu -->
    <?php if (isset($menuItems['kepala_sekolah'])): ?>
        <div class="menu-section">
            <div class="menu-section-title">Kepala Sekolah</div>
            <?php foreach ($menuItems['kepala_sekolah'] as $item): ?>
                <?php if (isset($item['url']) && isset($item['label'])): ?>
                    <a class="nav-link <?= $currentPage === ($item['page'] ?? '') ? 'active' : '' ?>" 
                       href="<?= $item['url'] ?>">
                        <?php if (!empty($item['icon'])): ?>
                            <i class="bi <?= $item['icon'] ?>"></i>
                        <?php endif; ?>
                        <?= $item['label'] ?>
                    </a>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <!-- Guru Menu -->
    <?php if (isset($menuItems['guru'])): ?>
        <div class="menu-section">
            <div class="menu-section-title">Guru</div>
            <?php foreach ($menuItems['guru'] as $item): ?>
                <?php if (isset($item['type']) && $item['type'] === 'accordion'): ?>
                    <!-- Accordion Menu (Kurikulum) -->
                    <?php
                    // Check if any submenu item is active
                    $hasActiveSubmenu = false;
                    foreach ($item['items'] as $subItem) {
                        if ($currentPage === $subItem['page']) {
                            $hasActiveSubmenu = true;
                            break;
                        }
                    }
                    $accordionId = 'accordion-' . strtolower(str_replace(' ', '-', $item['label']));
                    $collapseId = 'collapse-' . strtolower(str_replace(' ', '-', $item['label']));
                    ?>
                    <div class="accordion-menu-item">
                        <button class="nav-link accordion-toggle <?= $hasActiveSubmenu ? 'active' : '' ?>" 
                                type="button"
                                data-bs-toggle="collapse" 
                                data-bs-target="#<?= $collapseId ?>" 
                                aria-expanded="<?= $hasActiveSubmenu ? 'true' : 'false' ?>" 
                                aria-controls="<?= $collapseId ?>">
                            <i class="bi <?= $item['icon'] ?? 'bi-book' ?>"></i><?= $item['label'] ?>
                            <i class="bi bi-chevron-down accordion-arrow ms-auto"></i>
                        </button>
                        <div class="collapse <?= $hasActiveSubmenu ? 'show' : '' ?> accordion-submenu" id="<?= $collapseId ?>">
                            <?php foreach ($item['items'] as $subItem): ?>
                                <?php if (isset($subItem['url']) && isset($subItem['label'])): ?>
                                    <a class="nav-link submenu-link <?= $currentPage === ($subItem['page'] ?? '') ? 'active' : '' ?>" 
                                       href="<?= $subItem['url'] ?>">
                                        <?php if (!empty($subItem['icon'])): ?>
                                            <i class="bi <?= $subItem['icon'] ?>"></i>
                                        <?php endif; ?>
                                        <?= $subItem['label'] ?>
                                    </a>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Regular Menu Item -->
                    <?php if (isset($item['url']) && isset($item['label'])): ?>
                        <a class="nav-link <?= $currentPage === ($item['page'] ?? '') ? 'active' : '' ?>" 
                           href="<?= $item['url'] ?>">
                            <?php if (!empty($item['icon'])): ?>
                                <i class="bi <?= $item['icon'] ?>"></i>
                            <?php endif; ?>
                            <?= $item['label'] ?>
                        </a>
                    <?php endif; ?>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <!-- Staf Menu -->
    <?php if (isset($menuItems['staf'])): ?>
        <div class="menu-section">
            <div class="menu-section-title">Staf</div>
            <?php foreach ($menuItems['staf'] as $item): ?>
                <?php if (isset($item['url']) && isset($item['label'])): ?>
                    <a class="nav-link <?= $currentPage === ($item['page'] ?? '') ? 'active' : '' ?>" 
                       href="<?= $item['url'] ?>">
                        <?php if (!empty($item['icon'])): ?>
                            <i class="bi <?= $item['icon'] ?>"></i>
                        <?php endif; ?>
                        <?= $item['label'] ?>
                    </a>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <!-- Laporan Menu (jika belum ada di section lain) -->
    <?php if (isset($menuItems['laporan']) && !isset($menuItems['kepala_sekolah'])): ?>
        <div class="menu-section">
            <div class="menu-section-title">Laporan</div>
            <?php foreach ($menuItems['laporan'] as $item): ?>
                <?php if (isset($item['url']) && isset($item['label'])): ?>
                    <a class="nav-link <?= $currentPage === ($item['page'] ?? '') ? 'active' : '' ?>" 
                       href="<?= $item['url'] ?>">
                        <?php if (!empty($item['icon'])): ?>
                            <i class="bi <?= $item['icon'] ?>"></i>
                        <?php endif; ?>
                        <?= $item['label'] ?>
                    </a>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <!-- Presensi Menu (untuk user non-admin) -->
    <?php if (isset($menuItems['presensi'])): ?>
        <div class="menu-section">
            <div class="menu-section-title">Presensi</div>
            <?php foreach ($menuItems['presensi'] as $item): ?>
                <?php if (isset($item['url']) && isset($item['label'])): ?>
                    <a class="nav-link <?= $currentPage === ($item['page'] ?? '') ? 'active' : '' ?>" 
                       href="<?= $item['url'] ?>">
                        <?php if (!empty($item['icon'])): ?>
                            <i class="bi <?= $item['icon'] ?>"></i>
                        <?php endif; ?>
                        <?= $item['label'] ?>
                    </a>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <!-- Separator -->
    <hr class="text-white opacity-25 my-3">
    
    <!-- User Menu -->
    <?php if (isset($menuItems['user'])): ?>
        <?php foreach ($menuItems['user'] as $item): ?>
            <?php if (isset($item['url']) && isset($item['label'])): ?>
                <a class="nav-link <?= $currentPage === ($item['page'] ?? '') ? 'active' : '' ?>" 
                   href="<?= $item['url'] ?>">
                    <?php if (!empty($item['icon'])): ?>
                        <i class="bi <?= $item['icon'] ?>"></i>
                    <?php endif; ?>
                    <?= $item['label'] ?>
                </a>
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endif; ?>
</nav>

