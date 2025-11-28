<?php
include_once("templates/header.php");

if (empty($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$userName = $_SESSION["user_name"];
$userEmail = $_SESSION["user_email"];
?>

<section id="novo-chamado" class="container d-flex justify-content-center align-items-center">
    <div class="w-100" style="max-width: 600px;">
        <?php include_once("templates/alert.php"); ?>

        <h1>Editar Perfil</h1>

        <div class="w-100 border p-5 rounded ">
            <form action="config/authentication.php" method="post">
                <input type="hidden" name="type" value="edit">

                <div class="mb-3">
                    <label for="name" class="form-label">Nome</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        id="name"
                        value="<?= ($userName) ?>"
                        required />
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">E-mail</label>
                    <input
                        type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        value="<?= ($userEmail) ?>"
                        required />
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Nova senha (opcional)</label>
                    <input
                        type="password"
                        class="form-control"
                        id="password"
                        name="password"
                        placeholder="Digite sua nova senha" />
                </div>

                <button type="submit" class="btn btn-primary">Salvar alterações</button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</section>

<?php include_once("templates/footer.php"); ?>