<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projeto Verdanatech</title>
</head>
<body>
<?php include_once("templates/header.php");?>
    <?php include_once("templates/alert.php");?>
    <?php 
    if(!empty($_SESSION["user_id"])){
        include_once("templates/main.php");

    }else{
        include_once("login.php");
    }
    ?>
    <?php include_once("templates/footer.php");?>
</body>
</html>