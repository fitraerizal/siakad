<?php
/**
 * View Class
 * Menangani rendering view
 */

class View
{
    private $viewPath;
    private $layout = 'default';
    
    public function __construct()
    {
        $this->viewPath = APP . DS . 'Views';
    }
    
    /**
     * Render view
     * @param string $view Nama view (tanpa .php)
     * @param array $data Data yang akan dikirim ke view
     * @param bool $useLayout Apakah menggunakan layout
     */
    public function render($view, $data = [], $useLayout = true)
    {
        // Extract data menjadi variables
        extract($data);
        
        // Path view file
        $viewFile = $this->viewPath . DS . str_replace('/', DS, $view) . '.php';
        
        if (!file_exists($viewFile)) {
            die("View {$view} tidak ditemukan");
        }
        
        // Start output buffering
        ob_start();
        
        // Include view file
        include $viewFile;
        
        // Get content
        $content = ob_get_clean();
        
        // Jika menggunakan layout
        if ($useLayout) {
            $layoutFile = $this->viewPath . DS . 'layouts' . DS . $this->layout . '.php';
            
            if (file_exists($layoutFile)) {
                // Include layout dengan content
                include $layoutFile;
            } else {
                // Jika layout tidak ada, langsung output content
                echo $content;
            }
        } else {
            echo $content;
        }
    }
    
    /**
     * Set layout
     * @param string $layout Nama layout
     */
    public function setLayout($layout)
    {
        $this->layout = $layout;
    }
    
    /**
     * Render partial view
     * @param string $partial Nama partial view
     * @param array $data Data yang akan dikirim ke partial
     */
    public function partial($partial, $data = [])
    {
        extract($data);
        $partialFile = $this->viewPath . DS . 'partials' . DS . str_replace('/', DS, $partial) . '.php';
        
        if (file_exists($partialFile)) {
            include $partialFile;
        } else {
            die("Partial {$partial} tidak ditemukan");
        }
    }
    
    /**
     * Escape HTML
     * @param string $string String yang akan di-escape
     * @return string
     */
    public function escape($string)
    {
        return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
    }
    
    /**
     * Get flash message
     * @param string $key Key flash message
     * @return string|null
     */
    public function flash($key)
    {
        if (isset($_SESSION['flash'][$key])) {
            $message = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]);
            return $message;
        }
        return null;
    }
}

