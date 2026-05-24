<?php

declare(strict_types=1);

require_once __DIR__ . '/../Ports/In/CreateUserUseCase.php';
require_once __DIR__ . '/../Ports/Out/SaveUserPort.php';
require_once __DIR__ . '/../Ports/Out/GetUserByEmailPort.php';
require_once __DIR__ . '/Mappers/UserApplicationMapper.php';
require_once __DIR__ . '/../../Domain/Exceptions/UserAlreadyExistsException.php';
require_once __DIR__ . '/../../Domain/ValueObjects/UserEmail.php';

final class CreateUserService implements CreateUserUseCase
{
    private SaveUserPort $saveUserPort;
    private GetUserByEmailPort $getUserByEmailPort;

    // recibe los puertos necesarios para guardar y buscar usuarios
    public function __construct(
        SaveUserPort $saveUserPort,
        GetUserByEmailPort $getUserByEmailPort
    ) {
        $this->saveUserPort = $saveUserPort;
        $this->getUserByEmailPort = $getUserByEmailPort;
    }

    // ejecuta la logica principal para crear un usuario
    public function execute(CreateUserCommand $command): UserModel
    {
        $email = new UserEmail($command->getEmail());

        // valida si ya existe un usuario con el mismo correo
        $existingUser = $this->getUserByEmailPort->getByEmail($email);

        if ($existingUser !== null) {
            throw UserAlreadyExistsException::becauseEmailAlreadyExists(
                $email->value()
            );
        }

        // convierte el command en un modelo de dominio
        $user = UserApplicationMapper::fromCreateCommandToModel($command);

        // guarda el usuario en persistencia
        return $this->saveUserPort->save($user);
    }
}