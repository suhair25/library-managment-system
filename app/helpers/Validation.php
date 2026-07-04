<?php
/**
 * Input validation helper
 */

class Validation
{
    private array $errors = [];

    /**
     * Validate required fields
     */
    public function required(array $data, array $fields): self
    {
        foreach ($fields as $field) {
            if (!isset($data[$field]) || trim((string) $data[$field]) === '') {
                $this->errors[$field] = ucfirst(str_replace('_', ' ', $field)) . ' is required.';
            }
        }
        return $this;
    }

    /**
     * Validate email format
     */
    public function email(string $value, string $field = 'email'): self
    {
        if ($value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = 'Invalid email format.';
        }
        return $this;
    }

    /**
     * Validate minimum length
     */
    public function minLength(string $value, int $min, string $field): self
    {
        if (strlen($value) < $min) {
            $this->errors[$field] = ucfirst(str_replace('_', ' ', $field)) . " must be at least {$min} characters.";
        }
        return $this;
    }

    /**
     * Validate numeric and minimum value
     */
    public function numericMin(mixed $value, float $min, string $field): self
    {
        if (!is_numeric($value) || (float) $value < $min) {
            $this->errors[$field] = ucfirst(str_replace('_', ' ', $field)) . " must be at least {$min}.";
        }
        return $this;
    }

    /**
     * Validate date format
     */
    public function date(string $value, string $field): self
    {
        if ($value !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            $this->errors[$field] = 'Invalid date format.';
        }
        return $this;
    }

    public function fails(): bool
    {
        return !empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function firstError(): string
    {
        return reset($this->errors) ?: 'Validation failed.';
    }
}
