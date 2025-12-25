<?php
/**
 * Email Configuration
 */

return [
    // Mail driver (smtp, sendmail, mail)
    'driver' => 'smtp',
    
    // SMTP Configuration
    'smtp' => [
        'host' => 'smtp.gmail.com',
        'port' => 587,
        'encryption' => 'tls', // tls atau ssl
        'username' => '',
        'password' => '',
        'timeout' => 30,
    ],
    
    // From address
    'from' => [
        'address' => 'noreply@siakad.local',
        'name' => 'SIAKAD System',
    ],
    
    // Reply to address
    'reply_to' => [
        'address' => 'noreply@siakad.local',
        'name' => 'SIAKAD System',
    ],
    
    // Sendmail path (untuk sendmail driver)
    'sendmail' => '/usr/sbin/sendmail -bs',
    
    // Charset
    'charset' => 'UTF-8',
    
    // Content type
    'content_type' => 'text/html', // text/html atau text/plain
    
    // Email queue (jika menggunakan queue)
    'queue' => false,
];

