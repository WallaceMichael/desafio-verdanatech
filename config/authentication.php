<?php
session_start();

include_once("connection.php");
include_once("url.php");

$data = $_POST;

$redirect = "../index.php";
$msg = null;

if (!empty($data)) {
    // registrar user
    if ($data["type"] === "register") {
        $name = $data["name"];
        $email = trim($data["email"]);
        $password_hashed = password_hash($data["password"], PASSWORD_DEFAULT);

        // Verifica se o user já existe
        $check = $connection->prepare("SELECT id FROM usuarios WHERE email = :email");
        $check->execute([":email" => $email]);
        $existeUser = $check->fetch(PDO::FETCH_ASSOC);

        if ($existeUser) {
            $msg = "Usuário já cadastrado com este email! \u{274C}";
        } else {
            $query = "INSERT INTO usuarios (name, email, password) VALUES (:name, :email, :password)";
            $stmt = $connection->prepare($query);

            $data_params = [
                ":name" => $name,
                ":email" => $email,
                ":password" => $password_hashed
            ];

            try {
                $stmt->execute($data_params);
                $msg = "Usuário registrado com sucesso! \u{2705}";
            } catch (PDOException $e) {
                $msg = "Erro ao registrar usuário. \u{274C}";
            }
        }

        $redirect = "../register.php";

    // login user
    } elseif ($data["type"] == "login") {
        $email = trim($data["email"]);
        $password_input = $data["password"];

        $stmt = $connection->prepare("SELECT * FROM usuarios WHERE email = :email");
        $stmt->execute([":email" => $email]);
        $user = $stmt->fetch();
 
        if ($user && password_verify($password_input, $user["password"])) {
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["name"];
            $_SESSION["user_email"] = $user["email"]; 

            $msg = "Login realizado com sucesso! \u{2705}";
        } else {
            $msg = "Email ou senha inválidos! \u{274C}";
        }

    // editar user
    } elseif ($data["type"] == "edit" && !empty($_SESSION["user_id"])) {
        $userId = $_SESSION["user_id"];
        $name = trim($data["name"]);
        $email = trim($data["email"]);


        if (!empty($data["password"])) {
            $password_hashed = password_hash($data["password"], PASSWORD_DEFAULT);
            $query = "UPDATE usuarios SET name = :name, email = :email, password = :password WHERE id = :id";
            $params = [
                ":name" => $name,
                ":email" => $email,
                ":password" => $password_hashed,
                ":id" => $userId
            ];
        } else {
            $query = "UPDATE usuarios SET name = :name, email = :email WHERE id = :id";
            $params = [
                ":name" => $name,
                ":email" => $email,
                ":id" => $userId
            ];
        }

        try {
            $stmt = $connection->prepare($query);
            $stmt->execute($params);

            $_SESSION["user_name"] = $name;
            $_SESSION["user_email"] = $email;

            $msg = "Usuário atualizado com sucesso! \u{2705}";
        } catch (PDOException $e) {
            $msg = "Erro ao atualizar usuário. \u{274C}";
        }

        $redirect = "../edit-register.php";
    }
}

// Redirecionamento
if (!is_null($msg)) {
    $_SESSION["msg"] = $msg;
}

header("Location: " . $redirect);
exit;

$connection = null;
