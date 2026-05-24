<?php

require_once __DIR__ . '/../Exceptions/InvalidUserIdException.php';

// value object encargado de manejar el id del usuario
class UserId
{
    private $value;

    // valida que el id recibido no venga vacio
    public function __construct($value)
    {
        $normalized = trim((string) $value);

        if ($normalized === '') {
            throw InvalidUserIdException::becauseValueIsEmpty();
        }

        $this->value = $normalized;
    }

    // retorna el valor del id
    public function value()
    {
        return $this->value;
    }

    // compara dos ids
    public function equals(UserId $other)
    {
        return $this->value === $other->value();
    }

    // convierte el objeto a string
    public function __toString()
    {
        return $this->value;
    }
}