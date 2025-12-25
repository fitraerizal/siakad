<?php
/**
 * Validator Class
 * Menangani validasi input
 */

class Validator
{
    private $data = [];
    private $errors = [];
    private $rules = [];
    
    public function __construct($data = [])
    {
        $this->data = $data;
    }
    
    /**
     * Set data untuk validasi
     * @param array $data Data
     * @return $this
     */
    public function setData($data)
    {
        $this->data = $data;
        return $this;
    }
    
    /**
     * Set rules untuk validasi
     * @param array $rules Rules
     * @return $this
     */
    public function setRules($rules)
    {
        $this->rules = $rules;
        return $this;
    }
    
    /**
     * Validate data
     * @return bool
     */
    public function validate()
    {
        $this->errors = [];
        
        foreach ($this->rules as $field => $ruleString) {
            $rules = explode('|', $ruleString);
            $value = $this->getValue($field);
            
            foreach ($rules as $rule) {
                $ruleParts = explode(':', $rule);
                $ruleName = $ruleParts[0];
                $ruleParam = isset($ruleParts[1]) ? $ruleParts[1] : null;
                
                if (!$this->validateRule($field, $value, $ruleName, $ruleParam)) {
                    break; // Stop pada error pertama jika stop_on_first_error enabled
                }
            }
        }
        
        return empty($this->errors);
    }
    
    /**
     * Validate single rule
     * @param string $field Field name
     * @param mixed $value Field value
     * @param string $ruleName Rule name
     * @param mixed $ruleParam Rule parameter
     * @return bool
     */
    private function validateRule($field, $value, $ruleName, $ruleParam)
    {
        switch ($ruleName) {
            case 'required':
                if (empty($value) && $value !== '0') {
                    $this->addError($field, 'required');
                    return false;
                }
                break;
                
            case 'email':
                if (!empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->addError($field, 'email');
                    return false;
                }
                break;
                
            case 'min':
                if (!empty($value) && strlen($value) < (int)$ruleParam) {
                    $this->addError($field, 'min', ['param' => $ruleParam]);
                    return false;
                }
                break;
                
            case 'max':
                if (!empty($value) && strlen($value) > (int)$ruleParam) {
                    $this->addError($field, 'max', ['param' => $ruleParam]);
                    return false;
                }
                break;
                
            case 'numeric':
                if (!empty($value) && !is_numeric($value)) {
                    $this->addError($field, 'numeric');
                    return false;
                }
                break;
                
            case 'alpha':
                if (!empty($value) && !ctype_alpha(str_replace(' ', '', $value))) {
                    $this->addError($field, 'alpha');
                    return false;
                }
                break;
                
            case 'alphanumeric':
                if (!empty($value) && !ctype_alnum(str_replace([' ', '-', '_'], '', $value))) {
                    $this->addError($field, 'alphanumeric');
                    return false;
                }
                break;
                
            case 'url':
                if (!empty($value) && !filter_var($value, FILTER_VALIDATE_URL)) {
                    $this->addError($field, 'url');
                    return false;
                }
                break;
                
            case 'date':
                if (!empty($value) && strtotime($value) === false) {
                    $this->addError($field, 'date');
                    return false;
                }
                break;
                
            case 'match':
                $matchField = $ruleParam;
                $matchValue = $this->getValue($matchField);
                if ($value !== $matchValue) {
                    $this->addError($field, 'match', ['param' => $matchField]);
                    return false;
                }
                break;
                
            case 'in':
                $allowed = explode(',', $ruleParam);
                $allowed = array_map('trim', $allowed);
                if (!empty($value) && !in_array($value, $allowed)) {
                    $this->addError($field, 'in');
                    return false;
                }
                break;
        }
        
        return true;
    }
    
    /**
     * Get value dari data
     * @param string $field Field name
     * @return mixed
     */
    private function getValue($field)
    {
        return $this->data[$field] ?? null;
    }
    
    /**
     * Add error
     * @param string $field Field name
     * @param string $rule Rule name
     * @param array $params Additional parameters
     */
    private function addError($field, $rule, $params = [])
    {
        $message = config("validation.rules.{$rule}", "Field :field tidak valid");
        $message = str_replace(':field', $field, $message);
        
        if (isset($params['param'])) {
            $message = str_replace(':param', $params['param'], $message);
        }
        
        // Check custom message
        $customKey = "{$field}.{$rule}";
        if (config("validation.custom_messages.{$customKey}")) {
            $message = config("validation.custom_messages.{$customKey}");
        }
        
        $this->errors[$field] = $message;
    }
    
    /**
     * Get errors
     * @return array
     */
    public function errors()
    {
        return $this->errors;
    }
    
    /**
     * Get first error
     * @return string|null
     */
    public function firstError()
    {
        return !empty($this->errors) ? reset($this->errors) : null;
    }
    
    /**
     * Get error untuk field tertentu
     * @param string $field Field name
     * @return string|null
     */
    public function error($field)
    {
        return $this->errors[$field] ?? null;
    }
    
    /**
     * Check jika field memiliki error
     * @param string $field Field name
     * @return bool
     */
    public function hasError($field)
    {
        return isset($this->errors[$field]);
    }
}

