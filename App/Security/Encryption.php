<?php
/**
 * Encryption Class
 * Menangani encryption dan decryption
 */

class Encryption
{
    private static $method = 'AES-256-CBC';
    
    /**
     * Get encryption key
     * @return string
     */
    private static function getKey()
    {
        $key = config('security.encryption_key', 'default-key');
        
        if ($key === 'your-secret-encryption-key-change-this-in-production') {
            throw new Exception('Please change encryption key in security config!');
        }
        
        return $key;
    }
    
    /**
     * Encrypt data
     * @param string $data Data
     * @return string
     */
    public static function encrypt($data)
    {
        $key = self::getKey();
        $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length(self::$method));
        $encrypted = openssl_encrypt($data, self::$method, $key, 0, $iv);
        
        if ($encrypted === false) {
            throw new Exception('Encryption failed');
        }
        
        return base64_encode($encrypted . '::' . $iv);
    }
    
    /**
     * Decrypt data
     * @param string $data Encrypted data
     * @return string|false
     */
    public static function decrypt($data)
    {
        $key = self::getKey();
        $parts = explode('::', base64_decode($data), 2);
        
        if (count($parts) !== 2) {
            return false;
        }
        
        list($encrypted, $iv) = $parts;
        $decrypted = openssl_decrypt($encrypted, self::$method, $key, 0, $iv);
        
        return $decrypted !== false ? $decrypted : false;
    }
    
    /**
     * Encrypt array
     * @param array $data Data array
     * @return string
     */
    public static function encryptArray($data)
    {
        return self::encrypt(json_encode($data));
    }
    
    /**
     * Decrypt to array
     * @param string $data Encrypted data
     * @return array|false
     */
    public static function decryptArray($data)
    {
        $decrypted = self::decrypt($data);
        if ($decrypted === false) {
            return false;
        }
        
        $array = json_decode($decrypted, true);
        return json_last_error() === JSON_ERROR_NONE ? $array : false;
    }
}

