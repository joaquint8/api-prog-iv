<?php 

namespace Src\Service\User;

use Src\Entity\User\User;
use Src\Infrastructure\Repository\User\UserRepository;
use Src\Entity\User\Exception\UserNotFoundException;

final readonly class UserFinderService {

    private UserRepository $repository; 

    public function __construct() {
        $this->repository = new UserRepository();
    }

    public function find(string $email, string $password): User { 

        $User = $this->repository->findByEmailAndPassword($email, $password);

        if ($User === null) {
            throw new UserNotFoundException($email);
        }

        return $User;
    }
}