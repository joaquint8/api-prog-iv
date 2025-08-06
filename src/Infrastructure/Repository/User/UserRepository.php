<?php 

namespace Src\Infrastructure\Repository\User;

use Src\Infrastructure\PDO\PDOManager;
use Src\Entity\User\User;
use DateTime;

final readonly class UserRepository extends PDOManager implements UserRepositoryInterface {
    public function find(int $id): ?User //puede retornar un objeto User o null
    {
        $query = <<<OBTENER_CATEGORIAS_POR_ID
                        SELECT 
                            *
                        FROM
                            User U
                        WHERE
                            U.id = :id
                        AND
                            U.deleted = 0
                    OBTENER_CATEGORIAS_POR_ID;

        $parameters = [
            "id" => $id,
        ];

        $result = $this->execute($query, $parameters);

        return $this->toUser($result[0] ?? null);
    }

    public function findDeleted(int $id): ?User
    {
        $query = <<<OBTENER_CATEGORIAS_ELIMINADAS_POR_ID
                        SELECT 
                            *
                        FROM
                            User C
                        WHERE
                            C.id = :id
                        AND
                            C.deleted = 1
                    OBTENER_CATEGORIAS_ELIMINADAS_POR_ID;

        $parameters = [
            "id" => $id,
        ];

        $result = $this->execute($query, $parameters);

        return $this->toUser($result[0] ?? null);
    }

    /** @return User[] */
    public function search(): array{

        $query = <<<OBTENER_CATEGORIAS
                        SELECT
                            *
                        FROM
                            User C
                        WHERE
                            C.deleted = 0
                    OBTENER_CATEGORIAS;
        
        $results = $this->execute($query);//Método heredado de PDOManager.Retorna un array asociativo con los resultados

        $User = [];
        foreach($results as $result) { //Convierte cada resultado en un objeto User
            $User[] = $this->toUser($result);
        }

        return $User;
    }

    /** @return User[] */
    public function searchDeleted(): array
    {
        $query = <<<OBTENER_CATEGORIAS_ELIMINADAS
                        SELECT
                            *
                        FROM
                            User C
                        WHERE
                            C.deleted = 1
                    OBTENER_CATEGORIAS_ELIMINADAS;
        
        $results = $this->execute($query);

        $User = [];
        foreach($results as $result) {
            $User[] = $this->toUser($result);
        }

        return $User;
    }

    //Agregar categorias
    public function insert(User $User): void
    {
        $query = "INSERT INTO user (name, email, password) VALUES (:name, :email, :password)";

        $parameters = [//se pasan los datos del objeto instanciado con getters
            "name" => $User->name(),
            "email" => $User->email(),
            "password" => $User->password(),
            
        ];

        $this->execute($query, $parameters);
    }

    public function update(User $User): void
    {
        $query = <<<ACTUALIZAR_CATEGORIA
                    UPDATE
                        User
                    SET
                        id = :id,
                        name = :name,
                        description = :description,
                        deleted = :deleted
                    WHERE
                        id = :id
                ACTUALIZAR_CATEGORIA;
        
        $parameters = [//se pasan los datos de User con getters
            "id" => $User->id(),
            "name" => $User->name(),
            "description" => $User->description(),
            "deleted" => $User->isDeleted()
        ];

        $this->execute($query, $parameters);
    }

    public function delete(User $User): void
    {
        $query = <<<ELIMINAR_CATEGORIA
                        DELETE FROM User
                        WHERE id = :id AND deleted = 1
                    ELIMINAR_CATEGORIA;

        $parameters = [
            "id" => $User->id()
        ];

        $this->execute($query, $parameters);
    }

    public function restore(User $User): void
    {
        $query = <<<RESTAURAR_CATEGORIA
                        UPDATE User
                        SET deleted = 0
                        WHERE id = :id AND deleted = 1
                    RESTAURAR_CATEGORIA;

        $parameters = [
            "id" => $User->id()
        ];

        $this->execute($query, $parameters);
    }
    



    //probando

    public function findByEmailAndPassword(string $email, string $password): ?User
    {
        $query = <<<OBTENER_USUARIO_POR_EMAIL
                        SELECT 
                            *
                        FROM
                            User U
                        WHERE
                            U.email = :email
                        AND
                            U.password = :password
                    OBTENER_USUARIO_POR_EMAIL;

        $parameters = [
            "email" => $email,
            "password" => $password
        ];

        $result = $this->execute($query, $parameters);

        return $this->toUser($result[0] ?? null);
    }


    //Convierte arrays DB → Objetos User
    private function toUser(?array $primitive): ?User {
        if ($primitive === null) {
            return null;
        }

        return new User(
            $primitive["id"],
            $primitive["name"],
            $primitive["email"],
            $primitive["password"],
            $primitive["token"],
            new DateTime($primitive["token_expiration_date"])
        );
    }
}