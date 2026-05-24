<?php
require_once __DIR__ . '/../Exceptions/InvalidUserPasswordException.php';
class UserPassword
{
private $value;
public function __construct($value)
{
$normalized = trim((string) $value);
if ($normalized === '') {
throw InvalidUserPasswordException::becauseValueIsEmpty();
}
if (strlen($normalized) < 8) {
throw InvalidUserPasswordException::becauseLengthIsTooShort(8);
}
$this->value = $normalized;
}
public static function fromPlainText(string $password): self
    {
        $hashed = password_hash(trim($password), PASSWORD_BCRYPT);
        return new self($hashed);
    }

    public function value() { return $this->value; }

    public function equals(UserPassword $other)
    {
        return $this->value === $other->value();
    }

    public function __toString()
    {
        return $this->value;
    }
public function verifyPlain(string $plainPassword): bool
{
    return password_verify($plainPassword, $this->value);
}
public static function fromHash(string $hashedPassword): self
{
    return new self($hashedPassword);
}
}