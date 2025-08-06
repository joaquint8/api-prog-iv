<?php 

final readonly class LoginRoutes {
    public static function getRoutes(): array {
        return [
            [
                // "name" => "login",
                // "url" => "/login",
                // "controller" => "User/UserPostController.php",
                // "method" => "POST",
                // "parameters" => [
                //     [
                //         "name" => "name",
                //         "type" => "string"
                //     ],
                //     [
                //         "name" => "email",
                //         "type" => "string"
                //     ],
                //     [
                //         "name" => "password",
                //         "type" => "string"
                //     ]
                // ]

                "name" => "User_post",
                "url" => "/User",
                "controller" => "User/UserPostController.php",
                "method" => "POST"
            ]
        ];
    }
}
