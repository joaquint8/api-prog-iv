<?php 

namespace Src\Infrastructure\Repository\User;

use Src\Entity\User\User;

interface UserRepositoryInterface {
    
    public function insert(User $User): void;

    public function delete(User $User): void;

    public function update(User $User): void;
    
    /** @return User[] */
    public function search(): array;

    /** @return User[] */
    public function searchDeleted(): array;
    
    public function find(int $id): ?User;

    public function findDeleted(int $id): ?User;
    
    public function restore(User $author): void;
}