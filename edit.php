<?php include_once("templates/header.php");

$titulo = $_POST['title'] ?? '';
$descricao  = $_POST['description'] ?? '';
$status = $_POST['status'] ?? '';


if (empty($_SESSION["user_id"])) {
  header("Location: login.php");
  exit;
}
?>


<section id="novo-chamado" class="container d-flex justify-content-center align-items-center">
  <div class="w-100" style="max-width: 600px;">
    <?php include_once("templates/back-btn.html"); ?>
    <h1>Editar Chamado</h1>

    <form action="config/process.php" method="post">
      <input type="hidden" name="type" value="edit">
      <input type="hidden" name="id" value="<?= $chamado["id"] ?>">

      <div class="mb-3">
        <label for="title" class="form-label">Título</label>
        <input
          type="text"
          class="form-control"
          id="title"
          name="title"
          placeholder="Exemplo: Internet lenta"
          required
          value="<?= $chamado["title"] ?>" />
      </div>

      <div class="mb-3">
        <label for="status" class="form-label">Status</label>
        <select class="form-select" id="status" name="status">
          <option value="Aberto" <?= (strtolower($chamado["status"]) === "aberto") ? "selected" : "" ?>>Aberto</option>
          <option value="Em andamento" <?= (strtolower($chamado["status"]) === "em andamento") ? "selected" : "" ?>>Em andamento</option>
          <option value="Fechado" <?= (strtolower($chamado["status"]) === "fechado") ? "selected" : "" ?>>Fechado</option>

        </select>
      </div>

      <div class="mb-3">
        <label for="description" class="form-label">Descrição</label>
        <textarea
          name="description"
          id="description"
          class="form-control"
          rows="4"
          placeholder="Descreva o problema"><?= $chamado["title"] ?></textarea>
      </div>

      <button type="submit" class="btn btn-warning">Atualizar</button>
    </form>
  </div >
</section>







<?php include_once("templates/footer.php"); ?>