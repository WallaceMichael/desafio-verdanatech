<?php include_once("templates/header.php"); ?>

<?php
$titulo = $_POST['title'] ?? '';
$descricao  = $_POST['description'] ?? '';
$status = $_POST['status'] ?? '';
?>

<section id="novo-chamado" class="container d-flex justify-content-center align-items-center">
  <div class="w-100" style="max-width: 600px;">
    <?php include_once("templates/back-btn.html"); ?>
    <h1 class="d-flex align-items-center gap-5">
      <i class="fa-solid fa-ticket fa-lg icon"></i>
      Criar Chamado
    </h1>
    <form action="config/process.php" method="post">
      <input type="hidden" name="type" value="create">
      <div class="mb-3">
        <label for="title" class="form-label">Título</label>
        <input
          type="text"
          class="form-control"
          id="title"
          name="title"
          placeholder="Exemplo: Internet lenta"
          required />
      </div>

      <div class="mb-3">
        <label for="status" class="form-label">Status</label>
        <select class="form-select" id="status" name="status">
          <option value="Aberto" selected>Aberto</option>
          <option value="Em andamento">Em andamento</option>
          <option value="Fechado">Fechado</option>
        </select>
      </div>

      <div class="mb-3">
        <label for="description" class="form-label">Descrição</label>
        <textarea
          name="description"
          id="description"
          class="form-control"
          rows="4"
          placeholder="Descreva o problema"></textarea>
      </div>

      <button type="submit" class="btn btn-success ">Novo chamado</button>
    </form>

  </div>
</section>



<?php include_once("templates/footer.php"); ?>