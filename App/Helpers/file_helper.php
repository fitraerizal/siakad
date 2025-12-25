<?php
/**
 * File Helper Functions
 */

if (!function_exists('upload_file')) {
    /**
     * Upload file
     * @param array $file File data ($_FILES['name'])
     * @param string $destination Destination path
     * @param array $allowedTypes Allowed file types
     * @return array|false
     */
    function upload_file($file, $destination = null, $allowedTypes = null)
    {
        if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            return false;
        }
        
        if ($destination === null) {
            $destination = config('path.uploads', ROOT . DS . 'public' . DS . 'uploads');
        }
        
        if (!is_dir($destination)) {
            mkdir($destination, 0755, true);
        }
        
        if ($allowedTypes === null) {
            $allowedTypes = array_merge(
                config('security.allowed_upload_types.image', []),
                config('security.allowed_upload_types.document', []),
                config('security.allowed_upload_types.archive', [])
            );
        }
        
        $maxSize = config('security.max_upload_size', 5242880); // 5MB
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        // Validate file type
        if (!in_array($extension, $allowedTypes)) {
            return ['error' => 'File type not allowed'];
        }
        
        // Validate file size
        if ($file['size'] > $maxSize) {
            return ['error' => 'File size exceeds maximum allowed size'];
        }
        
        // Generate unique filename
        $filename = uniqid() . '_' . time() . '.' . $extension;
        $filepath = $destination . DS . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            return [
                'success' => true,
                'filename' => $filename,
                'original_name' => $file['name'],
                'path' => $filepath,
                'size' => $file['size'],
                'type' => $file['type'],
            ];
        }
        
        return ['error' => 'Failed to upload file'];
    }
}

if (!function_exists('delete_file')) {
    /**
     * Delete file
     * @param string $filepath File path
     * @return bool
     */
    function delete_file($filepath)
    {
        if (file_exists($filepath) && is_file($filepath)) {
            return unlink($filepath);
        }
        return false;
    }
}

if (!function_exists('file_size')) {
    /**
     * Get human readable file size
     * @param int $bytes Bytes
     * @param int $precision Precision
     * @return string
     */
    function file_size($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }
}

if (!function_exists('get_file_extension')) {
    /**
     * Get file extension
     * @param string $filename Filename
     * @return string
     */
    function get_file_extension($filename)
    {
        return strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    }
}

if (!function_exists('is_image')) {
    /**
     * Check jika file adalah gambar
     * @param string $filepath File path
     * @return bool
     */
    function is_image($filepath)
    {
        $imageTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'];
        $extension = get_file_extension($filepath);
        return in_array($extension, $imageTypes);
    }
}

