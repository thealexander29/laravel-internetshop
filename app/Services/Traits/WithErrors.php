<?php

namespace App\Services\Traits;

trait WithErrors
{
    private array $errors = [];

    public function addError(string $key, string $message): void
    {
        $this->errors[$key][] = $message;
    }

    public function getError(): string
    {
        foreach ($this->getErrors() as $errorGroup) {
            return reset($errorGroup) ?? '';
        }
        return '';
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}
