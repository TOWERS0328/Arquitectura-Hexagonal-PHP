<?php

require_once __DIR__ . '/../Exceptions/InvalidUserNameException.php';

// value object encargado de manejar el nombre del usuario
class UserName
{
    private $value;

    // valida el nombre recibido
    public function __construct($value)
    {
        $normalized = trim((string) $value);

        // valida que el nombre no venga vacio
        if ($normalized === '') {
            throw InvalidUserNameException::becauseValueIsEmpty();
        }

        // valida la longitud minima del nombre
        if (mb_strlen($normalized) < 3) {
            throw InvalidUserNameException::becauseLengthIsTooShort(3);
        }

        $this->value = $normalized;
    }

    // retorna el valor del nombre
    public function value()
    {
        return $this->value;
    }

    // compara dos nombres
    public function equals(UserName $other)
    {
        return $this->value === $other->value();
    }

    // convierte el objeto a string
    public function __toString()
    {
        return $this->value;
    }
}