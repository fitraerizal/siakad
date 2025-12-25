<?php
/**
 * Form Helper Functions
 */

if (!function_exists('form_open')) {
    /**
     * Open form tag
     * @param string $action Form action
     * @param array $attributes Form attributes
     * @return string
     */
    function form_open($action = '', $attributes = [])
    {
        $defaults = [
            'method' => 'post',
            'action' => base_url($action),
        ];
        
        $attributes = array_merge($defaults, $attributes);
        
        $attr = '';
        foreach ($attributes as $key => $value) {
            if ($key !== 'method' && $key !== 'action') {
                $attr .= ' ' . $key . '="' . htmlspecialchars($value) . '"';
            }
        }
        
        $method = strtolower($attributes['method']);
        $action = htmlspecialchars($attributes['action']);
        
        $form = '<form action="' . $action . '" method="' . $method . '"' . $attr . '>';
        
        // Add CSRF token jika method POST
        if ($method === 'post') {
            $form .= csrf_field();
        }
        
        return $form;
    }
}

if (!function_exists('form_close')) {
    /**
     * Close form tag
     * @return string
     */
    function form_close()
    {
        return '</form>';
    }
}

if (!function_exists('form_input')) {
    /**
     * Generate input field
     * @param array $data Input data
     * @return string
     */
    function form_input($data = [])
    {
        $defaults = [
            'type' => 'text',
            'name' => '',
            'value' => old($data['name'] ?? '', $data['value'] ?? ''),
            'id' => $data['name'] ?? '',
            'class' => 'form-control',
        ];
        
        $data = array_merge($defaults, $data);
        
        $attributes = '';
        foreach ($data as $key => $value) {
            if ($key !== 'value') {
                $attributes .= ' ' . $key . '="' . htmlspecialchars($value) . '"';
            }
        }
        
        return '<input value="' . htmlspecialchars($data['value']) . '"' . $attributes . '>';
    }
}

if (!function_exists('form_textarea')) {
    /**
     * Generate textarea field
     * @param array $data Textarea data
     * @return string
     */
    function form_textarea($data = [])
    {
        $defaults = [
            'name' => '',
            'value' => old($data['name'] ?? '', $data['value'] ?? ''),
            'id' => $data['name'] ?? '',
            'class' => 'form-control',
            'rows' => 5,
        ];
        
        $data = array_merge($defaults, $data);
        $value = $data['value'];
        unset($data['value']);
        
        $attributes = '';
        foreach ($data as $key => $val) {
            $attributes .= ' ' . $key . '="' . htmlspecialchars($val) . '"';
        }
        
        return '<textarea' . $attributes . '>' . htmlspecialchars($value) . '</textarea>';
    }
}

if (!function_exists('form_select')) {
    /**
     * Generate select dropdown
     * @param array $data Select data
     * @param array $options Options array
     * @return string
     */
    function form_select($data = [], $options = [])
    {
        $defaults = [
            'name' => '',
            'selected' => old($data['name'] ?? '', $data['selected'] ?? ''),
            'id' => $data['name'] ?? '',
            'class' => 'form-control',
        ];
        
        $data = array_merge($defaults, $data);
        $selected = $data['selected'];
        unset($data['selected']);
        
        $attributes = '';
        foreach ($data as $key => $value) {
            $attributes .= ' ' . $key . '="' . htmlspecialchars($value) . '"';
        }
        
        $html = '<select' . $attributes . '>';
        
        foreach ($options as $value => $label) {
            $isSelected = ($value == $selected) ? ' selected' : '';
            $html .= '<option value="' . htmlspecialchars($value) . '"' . $isSelected . '>' . htmlspecialchars($label) . '</option>';
        }
        
        $html .= '</select>';
        
        return $html;
    }
}

if (!function_exists('form_checkbox')) {
    /**
     * Generate checkbox
     * @param array $data Checkbox data
     * @return string
     */
    function form_checkbox($data = [])
    {
        $defaults = [
            'name' => '',
            'value' => '1',
            'checked' => old($data['name'] ?? '') == ($data['value'] ?? '1'),
            'id' => $data['name'] ?? '',
            'class' => 'form-check-input',
        ];
        
        $data = array_merge($defaults, $data);
        $checked = $data['checked'] ? ' checked' : '';
        unset($data['checked']);
        
        $attributes = '';
        foreach ($data as $key => $value) {
            $attributes .= ' ' . $key . '="' . htmlspecialchars($value) . '"';
        }
        
        return '<input type="checkbox"' . $attributes . $checked . '>';
    }
}

if (!function_exists('form_radio')) {
    /**
     * Generate radio button
     * @param array $data Radio data
     * @return string
     */
    function form_radio($data = [])
    {
        $defaults = [
            'name' => '',
            'value' => '',
            'checked' => old($data['name'] ?? '') == ($data['value'] ?? ''),
            'id' => ($data['name'] ?? '') . '_' . ($data['value'] ?? ''),
            'class' => 'form-check-input',
        ];
        
        $data = array_merge($defaults, $data);
        $checked = $data['checked'] ? ' checked' : '';
        unset($data['checked']);
        
        $attributes = '';
        foreach ($data as $key => $value) {
            $attributes .= ' ' . $key . '="' . htmlspecialchars($value) . '"';
        }
        
        return '<input type="radio"' . $attributes . $checked . '>';
    }
}

if (!function_exists('form_label')) {
    /**
     * Generate label
     * @param string $text Label text
     * @param string $for For attribute
     * @param array $attributes Additional attributes
     * @return string
     */
    function form_label($text, $for = '', $attributes = [])
    {
        $attr = '';
        if ($for) {
            $attr .= ' for="' . htmlspecialchars($for) . '"';
        }
        
        foreach ($attributes as $key => $value) {
            $attr .= ' ' . $key . '="' . htmlspecialchars($value) . '"';
        }
        
        return '<label' . $attr . '>' . htmlspecialchars($text) . '</label>';
    }
}

if (!function_exists('form_submit')) {
    /**
     * Generate submit button
     * @param string $value Button value
     * @param array $attributes Button attributes
     * @return string
     */
    function form_submit($value = 'Submit', $attributes = [])
    {
        $defaults = [
            'type' => 'submit',
            'class' => 'btn btn-primary',
        ];
        
        $attributes = array_merge($defaults, $attributes);
        $attributes['value'] = $value;
        
        $attr = '';
        foreach ($attributes as $key => $val) {
            $attr .= ' ' . $key . '="' . htmlspecialchars($val) . '"';
        }
        
        return '<input' . $attr . '>';
    }
}

if (!function_exists('csrf_field')) {
    /**
     * Generate CSRF token field
     * @return string
     */
    function csrf_field()
    {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        
        return '<input type="hidden" name="csrf_token" value="' . $_SESSION['csrf_token'] . '">';
    }
}

if (!function_exists('csrf_token')) {
    /**
     * Get CSRF token
     * @return string
     */
    function csrf_token()
    {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        
        return $_SESSION['csrf_token'];
    }
}

