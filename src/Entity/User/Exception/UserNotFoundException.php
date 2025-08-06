<?php 

namespace Src\Entity\User\Exception;

use Exception;

final class UserNotFoundException extends Exception {
    public function __construct(int $id, string $customMessage = "") {
        $message = $customMessage ?: "No se pudo encontrar el usuario correspondiente. Id: ".$id;
        parent::__construct($message);
    }
}