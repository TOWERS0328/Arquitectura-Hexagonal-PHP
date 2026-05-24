<?php

require_once __DIR__ . '/../Exceptions/InvalidUserPasswordException.php';

// value object encargado de manejar las contraseñas
class UserPassword
{
    private $value;

    // valida la contraseña recibida
    public function __construct($value)
    {
        $normalized = trim((string) $value);

        // valida que la contraseña no venga vacia
        if ($normalized === '') {
            throw InvalidUserPasswordException::becauseValueIsEmpty();
        }

        // valida la longitud minima
        if (strlen($normalized) < 8) {
            throw InvalidUserPasswordException::becauseLengthIsTooShort(8);
        }

        $this->value = $normalized;
    }

    // crea una contraseña hasheada desde texto plano
    public static function fromPlainText(string $password): self
    {
        $hashed = password_hash(trim($password), PASSWORD_BCRYPT);

        return new self($hashed);
    }

    // retorna el valor de la contraseña
    public function value()
    {
        return $this->value;
    }

    // compara dos contraseñas
    public function equals(UserPassword $other)
    {
        return $this->value === $other->value();
    }

    // convierte el objeto a string
    public function __toString()
    {
        return $this->value;
    }

    // verifica si la contraseña ingresada coincide con el hash
    public function verifyPlain(string $plainPassword): bool
    {
        return password_verify($plainPassword, $this->value);
    }

    // crea una instancia usando una contraseña ya hasheada
    public static function fromHash(string $hashedPassword): self
    {
        return new self($hashedPassword);
    }
}