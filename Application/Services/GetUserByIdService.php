<?php

declare(strict_types=1);

require_once __DIR__ . '/../Ports/In/GetUserByIdUseCase.php';
require_once __DIR__ . '/../Ports/Out/GetUserByIdPort.php';
require_once __DIR__ . '/Mappers/UserApplicationMapper.php';
require_once __DIR__ . '/../../Domain/Exceptions/UserNotFoundException.php';

final class GetUserByIdService implements GetUserByIdUseCase
{
    private GetUserByIdPort $getUserByIdPort;

    // recibe el puerto encargado de buscar usuarios por id
    public function __construct(GetUserByIdPort $getUserByIdPort)
    {
        $this->getUserByIdPort = $getUserByIdPort;
    }

    // ejecuta la busqueda de un usuario por su id
    public function execute(GetUserByIdQuery $query): UserModel
    {
        // convierte el query en un userId
        $userId = UserApplicationMapper::fromGetUserByIdQueryToUserId($query);

        // busca el usuario en persistencia
        $user = $this->getUserByIdPort->getById($userId);

        // valida si el usuario existe
        if ($user === null) {
            throw UserNotFoundException::becauseIdWasNotFound(
                $userId->value()
            );
        }

        return $user;
    }
}