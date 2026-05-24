<?php

declare(strict_types=1);

require_once __DIR__ . '/../Ports/In/DeleteUserUseCase.php';
require_once __DIR__ . '/../Ports/Out/DeleteUserPort.php';
require_once __DIR__ . '/../Ports/Out/GetUserByIdPort.php';
require_once __DIR__ . '/Mappers/UserApplicationMapper.php';
require_once __DIR__ . '/../../Domain/Exceptions/UserNotFoundException.php';

final class DeleteUserService implements DeleteUserUseCase
{
    private DeleteUserPort $deleteUserPort;
    private GetUserByIdPort $getUserByIdPort;

    // recibe los puertos necesarios para buscar y eliminar usuarios
    public function __construct(
        DeleteUserPort $deleteUserPort,
        GetUserByIdPort $getUserByIdPort
    ) {
        $this->deleteUserPort = $deleteUserPort;
        $this->getUserByIdPort = $getUserByIdPort;
    }

    // ejecuta la logica para eliminar un usuario
    public function execute(DeleteUserCommand $command): void
    {
        // convierte el command en un userId
        $userId = UserApplicationMapper::fromDeleteCommandToUserId($command);

        // busca si el usuario existe antes de eliminarlo
        $existingUser = $this->getUserByIdPort->getById($userId);

        if ($existingUser === null) {
            throw UserNotFoundException::becauseIdWasNotFound(
                $userId->value()
            );
        }

        // elimina el usuario
        $this->deleteUserPort->delete($userId);
    }
}