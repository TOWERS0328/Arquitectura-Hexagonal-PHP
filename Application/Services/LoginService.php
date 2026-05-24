<?php

declare(strict_types=1);

require_once __DIR__ . '/../Ports/In/LoginUseCase.php';
require_once __DIR__ . '/../Ports/Out/GetUserByEmailPort.php';
require_once __DIR__ . '/Dto/Commands/LoginCommand.php';
require_once __DIR__ . '/../../Domain/Models/UserModel.php';
require_once __DIR__ . '/../../Domain/ValueObjects/UserEmail.php';
require_once __DIR__ . '/../../Domain/Enums/UserStatusEnum.php';
require_once __DIR__ . '/../../Domain/Exceptions/InvalidCredentialsException.php';

final class LoginService implements LoginUseCase
{
    private GetUserByEmailPort $getUserByEmailPort;

    // recibe el puerto encargado de buscar usuarios por email
    public function __construct(GetUserByEmailPort $getUserByEmailPort)
    {
        $this->getUserByEmailPort = $getUserByEmailPort;
    }

    // ejecuta la logica de autenticacion del usuario
    public function execute(LoginCommand $command): UserModel
    {
        $email = new UserEmail($command->getEmail());

        // busca el usuario por correo
        $user = $this->getUserByEmailPort->getByEmail($email);

        // valida si el usuario existe y si la contraseña es correcta
        if (
            $user === null ||
            !$user->password()->verifyPlain($command->getPassword())
        ) {
            throw InvalidCredentialsException::becauseCredentialsAreInvalid();
        }

        // valida que el usuario este activo
        if ($user->status() !== UserStatusEnum::ACTIVE) {
            throw InvalidCredentialsException::becauseUserIsNotActive();
        }

        return $user;
    }
}