<?php
/**
 * HTML Helper Functions
 */

if (!function_exists('link_tag')) {
    /**
     * Generate link tag
     * @param string $href Href
     * @param array $attributes Attributes
     * @return string
     */
    function link_tag($href, $attributes = [])
    {
        $defaults = [
            'rel' => 'stylesheet',
            'type' => 'text/css',
        ];
        
        $attributes = array_merge($defaults, $attributes);
        $attributes['href'] = asset($href);
        
        $attr = '';
        foreach ($attributes as $key => $value) {
            $attr .= ' ' . $key . '="' . htmlspecialchars($value) . '"';
        }
        
        return '<link' . $attr . '>';
    }
}

if (!function_exists('script_tag')) {
    /**
     * Generate script tag
     * @param string $src Source
     * @param array $attributes Attributes
     * @return string
     */
    function script_tag($src, $attributes = [])
    {
        $defaults = [
            'type' => 'text/javascript',
        ];
        
        $attributes = array_merge($defaults, $attributes);
        $attributes['src'] = asset($src);
        
        $attr = '';
        foreach ($attributes as $key => $value) {
            $attr .= ' ' . $key . '="' . htmlspecialchars($value) . '"';
        }
        
        return '<script' . $attr . '></script>';
    }
}

if (!function_exists('img_tag')) {
    /**
     * Generate image tag
     * @param string $src Source
     * @param string $alt Alt text
     * @param array $attributes Attributes
     * @return string
     */
    function img_tag($src, $alt = '', $attributes = [])
    {
        $attributes['src'] = asset($src);
        $attributes['alt'] = $alt;
        
        $attr = '';
        foreach ($attributes as $key => $value) {
            $attr .= ' ' . $key . '="' . htmlspecialchars($value) . '"';
        }
        
        return '<img' . $attr . '>';
    }
}

if (!function_exists('anchor')) {
    /**
     * Generate anchor tag
     * @param string $text Link text
     * @param string $url URL
     * @param array $attributes Attributes
     * @return string
     */
    function anchor($text, $url = '', $attributes = [])
    {
        if (empty($url)) {
            $url = '#';
        } else {
            $url = base_url($url);
        }
        
        $attributes['href'] = $url;
        
        $attr = '';
        foreach ($attributes as $key => $value) {
            $attr .= ' ' . $key . '="' . htmlspecialchars($value) . '"';
        }
        
        return '<a' . $attr . '>' . htmlspecialchars($text) . '</a>';
    }
}

if (!function_exists('meta_tag')) {
    /**
     * Generate meta tag
     * @param string $name Name atau property
     * @param string $content Content
     * @param string $type Type (name, property, http-equiv)
     * @return string
     */
    function meta_tag($name, $content, $type = 'name')
    {
        $attr = $type . '="' . htmlspecialchars($name) . '" content="' . htmlspecialchars($content) . '"';
        return '<meta ' . $attr . '>';
    }
}

