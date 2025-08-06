<?php 

namespace Src\Entity\User;

use DateTime;

final class User {

    public function __construct(
        private readonly ?int $id,
        private string $name,
        private string $email,
        private string $password,
        private ?string $token,
        private ?DateTime $token_expiration_date,
        //private bool $deleted
    ) {
    }

    public static function create(string $name, string $email,string $password, ?string $token,?DateTime $token_expiration_date): self
    {
        return new self(null, $name, $email, $password, null, null);
    }

    public function modify(string $name, string $email, string $password, string $token, ?DateTime $token_expiration_date): void
    {
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
        $this->token = $token;
        $this->token_expiration_date = $token_expiration_date;
    }

    // Cambia Estado 'DELETED'
    // public function delete(): void
    // {
    //     $this->deleted = true;
    // }

    // Consulta Estado 'DELETED'
    // public function isDeleted(): int
    // {
    //     return $this->deleted ? 1 : 0;
    // }

    public function id(): ?int
    {
        return $this->id;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function email(): string
    {
        return $this->email;
    }

    public function password(): string
    {
        return $this->password;
    }

    public function token(): string
    {
        return $this->token;
    }

    public function tokenExpirationDate(): ?DateTime
    {
        return $this->token_expiration_date;
    }
}
