<?php
/**
 * Base Controller Class
 * Semua controller harus extends class ini
 */

class Controller
{
    protected $view;
    
    public function __construct()
    {
        $this->view = new View();
    }
    
    /**
     * Load model
     * @param string $model Nama model
     * @return object Instance model
     */
    protected function model($model)
    {
        $modelFile = APP . DS . 'Models' . DS . ucfirst($model) . '.php';
        
        if (file_exists($modelFile)) {
            require_once $modelFile;
            $modelClass = ucfirst($model);
            if (class_exists($modelClass)) {
                return new $modelClass();
            }
        }
        
        die("Model {$model} tidak ditemukan");
    }
    
    /**
     * Load view
     * @param string $view Nama view
     * @param array $data Data yang akan dikirim ke view
     */
    protected function view($view, $data = [])
    {
        $this->view->render($view, $data);
    }
    
    /**
     * Redirect ke URL
     * @param string $url URL tujuan
     */
    protected function redirect($url)
    {
        header("Location: " . BASE_URL . "/" . ltrim($url, '/'));
        exit();
    }
    
    /**
     * Set flash message
     * @param string $key Key flash message
     * @param string $message Pesan
     */
    protected function setFlash($key, $message)
    {
        $_SESSION['flash'][$key] = $message;
    }
    
    /**
     * Get flash message
     * @param string $key Key flash message
     * @return string|null Pesan atau null
     */
    protected function getFlash($key)
    {
        if (isset($_SESSION['flash'][$key])) {
            $message = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]);
            return $message;
        }
        return null;
    }
    
    /**
     * Check jika request adalah POST
     * @return bool
     */
    protected function isPost()
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }
    
    /**
     * Check jika request adalah GET
     * @return bool
     */
    protected function isGet()
    {
        return $_SERVER['REQUEST_METHOD'] === 'GET';
    }
    
    /**
     * Get POST data
     * @param string|null $key Key data (null untuk semua)
     * @return mixed
     */
    protected function post($key = null)
    {
        if ($key === null) {
            return $_POST;
        }
        return isset($_POST[$key]) ? $_POST[$key] : null;
    }
    
    /**
     * Get GET data
     * @param string|null $key Key data (null untuk semua)
     * @return mixed
     */
    protected function get($key = null)
    {
        if ($key === null) {
            return $_GET;
        }
        return isset($_GET[$key]) ? $_GET[$key] : null;
    }
}

