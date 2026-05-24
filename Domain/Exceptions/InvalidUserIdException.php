
<?php

class InvalidUserIdException extends InvalidArgumentException
{

    public static function becauseValueIsEmpty()
    {
        return new self('El Id del usuario no puede ser vació');
    }
}
