<?php
include_once("templates/header.php");
include_once("templates/alert.php");

$id = $_GET["id"] ?? null;
$chamado = null;

if (!empty($id)) {
    $query = "SELECT * FROM chamado WHERE id = :id";
    $stmt->bindValue(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    $chamado = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<div class="container my-4">
    <?php if ($chamado): ?>
        <section class="show-section">
            <h1><?= $chamado["title"] ?></h1>
            <h4 class="show-p"><strong>Descrição: </strong><?= $chamado["description"] ?></h4>
            <p class="show-p"><strong>Status: </strong> <?= $chamado["status"] ?></p>
            <p><strong>Criado em: </strong> <?= $chamado["created_at"] ?></p>
            <p><strong>Atualizado em: </strong> <?= $chamado["updated_at"] ?></p>
        </section>

        <?php include_once("templates/back-btn.html"); ?>
    <?php else: ?>
        <p id="empty-list-text" class="d-flex flex-column align-items-center text-center">
            <img src="img/image 277.png" alt="Logo" class="mb-5" style="max-width: 350px;">

            <span class="d-flex align-items-center gap-2">
                <span>Chamado não encontrado.</span>
                <a href="index.php" class="btn btn-warning">Voltar</a>
            </span>
        </p>
    <?php endif; ?>
</div>

<?php
include_once("templates/footer.php");
?>