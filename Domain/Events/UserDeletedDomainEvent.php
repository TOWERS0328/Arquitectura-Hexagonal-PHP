<?php

require_once __DIR__ . '/EventDomain.php';
require_once __DIR__ . '/../ValueObjects/UserId.php';

// evento que se dispara cuando un usuario es eliminado
class UserDeletedDomainEvent extends DomainEvent
{
    private $userId;

    // recibe el id del usuario eliminado
    public function __construct(UserId $userId)
    {
        parent::__construct('user.deleted');

        $this->userId = $userId;
    }

    // retorna el id del usuario
    public function userId()
    {
        return $this->userId;
    }

    // retorna la informacion principal del evento
    public function payload()
    {
        return array(
            'id' => $this->userId->value()
        );
    }
}