<?php 

namespace Src\Service\User;

use Src\Entity\User\User;
use Src\Infrastructure\Repository\User\UserRepository;

final readonly class UserFinderService {
    private UserRepository $repository;

    public function __construct() {
        $this->repository = new UserRepository();
    }

    public function find(string $name, string $email, string $password): ?User
    {
    //Utiliza el Create de Entity, luego Insert de Repository
        $User = User::create($name, $email, $password, null, null);
        $this->repository->insert($User);
    }
}