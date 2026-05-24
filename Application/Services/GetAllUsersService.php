<?php

declare(strict_types=1);

require_once __DIR__ . '/../Ports/In/GetAllUsersUseCase.php';
require_once __DIR__ . '/../Ports/Out/GetAllUsersPort.php';

final class GetAllUsersService implements GetAllUsersUseCase
{
    private GetAllUsersPort $getAllUsersPort;

    // recibe el puerto encargado de obtener los usuarios
    public function __construct(GetAllUsersPort $getAllUsersPort)
    {
        $this->getAllUsersPort = $getAllUsersPort;
    }

    /** @return UserModel[] */

    // ejecuta la consulta para listar todos los usuarios
    public function execute(GetAllUsersQuery $query): array
    {
        return $this->getAllUsersPort->getAll();
    }
}