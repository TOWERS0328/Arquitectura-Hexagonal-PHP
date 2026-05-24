<?php

require_once __DIR__ . '/EventDomain.php';
require_once __DIR__ . '/../Models/UserModel.php';

// evento que se dispara cuando un usuario es actualizado
class UserUpdatedDomainEvent extends DomainEvent
{
    private $user;

    // recibe el usuario actualizado
    public function __construct(UserModel $user)
    {
        parent::__construct('user.updated');

        $this->user = $user;
    }

    // retorna el usuario asociado al evento
    public function user()
    {
        return $this->user;
    }

    // retorna la informacion principal del evento
    public function payload()
    {
        return array(
            'id' => $this->user->id()->value(),
            'name' => $this->user->name()->value(),
            'email' => $this->user->email()->value(),
            'role' => $this->user->role(),
            'status' => $this->user->status()
        );
    }
}