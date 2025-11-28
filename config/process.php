<?php

session_start();

include_once("connection.php");

$data = $_POST;

$redirect = "../index.php";

//Modificações no banco

if (!empty($data)) {


    //criar chamado
    if ($data["type"] === "create") {

        $title = $data["title"];
        $description = $data["description"];
        $status = $data["status"];


        $query = "INSERT INTO chamado (title, description, status) VALUES (:title, :description, :status)";

        $stmt = $connection->prepare($query);

        $stmt->bindParam(":title", $title);
        $stmt->bindParam(":description", $description);
        $stmt->bindParam(":status", $status);
        


        try {
            
            $stmt->execute();
            $_SESSION["msg"] = "Chamado criado com sucesso! \u{2705}";
            

        } catch (PDOException $e) {
            // erro na conexão
            $error = $e->getMessage();

            echo "Erro: $error";
        }

        //editar chamado
    }else if ($data["type"] === "edit"){

        $title = $data["title"];
        $description = $data["description"];
        $status = $data["status"];
        $id = $data["id"];

        $query = "UPDATE chamado SET title = :title, description = :description, status = :status WHERE id = :id";

        $stmt = $connection->prepare($query);

        $stmt->bindParam(":title", $title);
        $stmt->bindParam(":description", $description);
        $stmt->bindParam(":status", $status);
        $stmt->bindParam(":id", $id);

        try {
            
            $stmt->execute();
            $_SESSION["msg"] = "Chamado Atualizado com sucesso! \u{2705}";
            

        } catch (PDOException $e) {
            // erro na conexão
            $error = $e->getMessage();

            echo "Erro: $error";
        }
        //deletar chamado
    } else if ($data["type"] === "delete"){

        $id = $data["id"];

        $query = "DELETE FROM chamado WHERE id = :id";

        $stmt = $connection->prepare($query);

        $stmt->bindParam(":id", $id);


        try {
            
            $stmt->execute();
            $_SESSION["msg"] = "Chamado Deletado com sucesso! \u{274C}";
            

        } catch (PDOException $e) {
            // erro na conexão
            $error = $e->getMessage();

            echo "Erro: $error";
        }
    }

    header("Location: " . $redirect); exit;

    // Seleção de dados

} else {

    $id ;

    if (!empty($_GET)) {
        $id = $_GET["id"];
    }

    if (!empty($id)) {

        // Retorna o dado de um chamado


        $query = "SELECT * FROM chamado WHERE  id = :id ";

        $stmt = $connection->prepare($query);

        $stmt->bindParam(":id", $id);

        $stmt->execute();

        $chamado = $stmt->fetch();
    } else {

        // Retorna todos os chamados
        $chamado = [];

        $query = "SELECT * FROM chamado";

        $stmt = $connection->prepare($query);

        $stmt->execute();
        
        $chamado = $stmt->fetchAll();
    }
}

$connection = null;

?>
