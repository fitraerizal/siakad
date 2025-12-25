<?php
/**
 * Log Configuration
 */

return [
    // Log driver (file, database, syslog)
    'driver' => 'file',
    
    // Log level (debug, info, notice, warning, error, critical, alert, emergency)
    'level' => 'debug',
    
    // Log file path
    'path' => ROOT . DS . 'storage' . DS . 'logs',
    
    // Log file name
    'filename' => 'app.log',
    
    // Log file format
    'format' => 'Y-m-d',
    
    // Max log file size (dalam bytes)
    'max_size' => 10485760, // 10MB
    
    // Max log files to keep
    'max_files' => 5,
    
    // Log format
    'log_format' => '[{date}] {level}: {message} {context}',
    
    // Date format
    'date_format' => 'Y-m-d H:i:s',
    
    // Enable/disable logging
    'enabled' => true,
    
    // Log channels
    'channels' => [
        'default' => [
            'driver' => 'file',
            'path' => ROOT . DS . 'storage' . DS . 'logs',
            'level' => 'debug',
        ],
        'error' => [
            'driver' => 'file',
            'path' => ROOT . DS . 'storage' . DS . 'logs',
            'level' => 'error',
            'filename' => 'error.log',
        ],
        'access' => [
            'driver' => 'file',
            'path' => ROOT . DS . 'storage' . DS . 'logs',
            'level' => 'info',
            'filename' => 'access.log',
        ],
    ],
];

