<?php

require_once __DIR__ . '/../Exceptions/InvalidUserEmailException.php';

// value object encargado de manejar y validar emails
class UserEmail
{
    private $value;

    // valida y normaliza el correo recibido
    public function __construct($value)
    {
        $normalized = trim((string) $value);

        // valida que el correo no venga vacio
        if ($normalized === '') {
            throw InvalidUserEmailException::becauseValueIsEmpty();
        }

        // valida el formato del email
        if (!filter_var($normalized, FILTER_VALIDATE_EMAIL)) {
            throw InvalidUserEmailException::becauseFormatIsInvalid(
                $normalized
            );
        }

        // guarda el correo en minusculas para evitar diferencias
        $this->value = strtolower($normalized);
    }

    // retorna el valor del email
    public function value()
    {
        return $this->value;
    }

    // compara dos emails
    public function equals(UserEmail $other)
    {
        return $this->value === $other->value();
    }

    // convierte el objeto a string
    public function __toString()
    {
        return $this->value;
    }
}