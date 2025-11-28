<?php
require_once(dirname(__DIR__) . "/templates/css.php");
include_once(dirname(__DIR__) . "/config/process.php");
include_once(dirname(__DIR__) . "/config/connection.php");
?>
<header>

    <?php if (!empty($_SESSION["user_id"])) { ?>
        <nav class="container navbar navbar-expand-lg navbar-dark bg-primary">
            <a class="navbar-brand" href="index.php">
                <img src="img/logo.svg" alt="Logo">
            </a>

            <div class="ms-auto p-4">
                <div class="navbar-nav d-flex align-items-center gap-2">
                    <?php if (!empty($_SESSION["user_id"])) { ?>
                        <a class="nav-link" id="home-link" href="index.php">Chamados</a>
                        <a class="nav-link" href="chamado.php">Criar Chamado</a>
                        <?php include_once("modal.php"); ?>
                        
                    <?php } else { ?>
                        <a class="btn btn btn-outline-light" href="login.php">Entrar</a>
                        <a class="btn btn btn-outline-light" href="register.php">Cadastrar</a>
                    <?php } ?>
                </div>
            </div>
        </nav>
        
    <?php } else { ?>

    <?php } ?>



</header>