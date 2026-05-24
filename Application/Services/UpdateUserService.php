<?php

declare(strict_types=1);

require_once __DIR__ . '/../Ports/In/UpdateUserUseCase.php';
require_once __DIR__ . '/../Ports/Out/UpdateUserPort.php';
require_once __DIR__ . '/../Ports/Out/GetUserByIdPort.php';
require_once __DIR__ . '/../Ports/Out/GetUserByEmailPort.php';
require_once __DIR__ . '/Mappers/UserApplicationMapper.php';
require_once __DIR__ . '/../../Domain/Exceptions/UserAlreadyExistsException.php';
require_once __DIR__ . '/../../Domain/Exceptions/UserNotFoundException.php';
require_once __DIR__ . '/../../Domain/Models/UserModel.php';
require_once __DIR__ . '/../../Domain/ValueObjects/UserId.php';
require_once __DIR__ . '/../../Domain/ValueObjects/UserName.php';
require_once __DIR__ . '/../../Domain/ValueObjects/UserEmail.php';
require_once __DIR__ . '/../../Domain/ValueObjects/UserPassword.php';

final class UpdateUserService implements UpdateUserUseCase
{
    private UpdateUserPort $updateUserPort;
    private GetUserByIdPort $getUserByIdPort;
    private GetUserByEmailPort $getUserByEmailPort;

    // recibe los puertos necesarios para actualizar usuarios
    public function __construct(
        UpdateUserPort $updateUserPort,
        GetUserByIdPort $getUserByIdPort,
        GetUserByEmailPort $getUserByEmailPort
    ) {
        $this->updateUserPort = $updateUserPort;
        $this->getUserByIdPort = $getUserByIdPort;
        $this->getUserByEmailPort = $getUserByEmailPort;
    }

    // ejecuta la logica para actualizar usuarios
    public function execute(UpdateUserCommand $command): UserModel
    {
        $userId = new UserId($command->getId());

        // busca el usuario actual
        $currentUser = $this->getUserByIdPort->getById($userId);

        // valida si el usuario existe
        if ($currentUser === null) {
            throw UserNotFoundException::becauseIdWasNotFound(
                $userId->value()
            );
        }

        $newEmail = new UserEmail($command->getEmail());

        // valida que el correo no este siendo usado por otro usuario
        $userWithSameEmail = $this->getUserByEmailPort->getByEmail($newEmail);

        if (
            $userWithSameEmail !== null &&
            !$userWithSameEmail->id()->equals($userId)
        ) {
            throw UserAlreadyExistsException::becauseEmailAlreadyExists(
                $newEmail->value()
            );
        }

        // si la contraseña viene vacia mantiene la actual
        $password = ($command->getPassword() !== '')
            ? UserPassword::fromPlainText($command->getPassword())
            : $currentUser->password();

        // crea el modelo actualizado
        $userToUpdate = new UserModel(
            $userId,
            new UserName($command->getName()),
            new UserEmail($command->getEmail()),
            $password,
            $command->getRole(),
            $command->getStatus()
        );

        // actualiza el usuario
        return $this->updateUserPort->update($userToUpdate);
    }
}