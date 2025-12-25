<?php
/**
 * Validation Configuration
 */

return [
    // Default validation rules
    'rules' => [
        'required' => 'Field :field wajib diisi',
        'email' => 'Field :field harus berupa email yang valid',
        'min' => 'Field :field minimal :param karakter',
        'max' => 'Field :field maksimal :param karakter',
        'numeric' => 'Field :field harus berupa angka',
        'alpha' => 'Field :field hanya boleh berisi huruf',
        'alphanumeric' => 'Field :field hanya boleh berisi huruf dan angka',
        'url' => 'Field :field harus berupa URL yang valid',
        'date' => 'Field :field harus berupa tanggal yang valid',
        'unique' => 'Field :field sudah digunakan',
        'match' => 'Field :field tidak cocok dengan :param',
        'file' => 'Field :field harus berupa file',
        'image' => 'Field :field harus berupa gambar',
        'mimes' => 'Field :field harus berformat :param',
        'max_size' => 'Ukuran file :field maksimal :param',
    ],
    
    // Custom validation messages
    'custom_messages' => [
        // Contoh:
        // 'email.required' => 'Email wajib diisi',
        // 'password.min' => 'Password minimal 8 karakter',
    ],
    
    // Auto trim input
    'auto_trim' => true,
    
    // Auto strip tags
    'auto_strip_tags' => false,
    
    // Stop on first error
    'stop_on_first_error' => false,
];

