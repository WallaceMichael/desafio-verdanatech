<?php include_once("templates/header.php"); ?>

<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#userModal">
    <i class="fa-solid fa-circle-user icon-user "></i>
</button>

<div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      
      <div class="modal-header">
        <h5 class="modal-title" id="userModalLabel">Opções de Usuário</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>

      
      <div class="modal-body d-flex flex-column gap-3">
        <a href="edit-register.php" class="btn btn-outline-primary w-100">
          <i class="fa-solid fa-user-pen"></i> Editar Usuário
        </a>
        <a href="logout.php" class="btn btn-outline-danger w-100">
          <i class="fa-solid fa-right-from-bracket"></i> Sair
        </a>
      </div>

    </div>
  </div>
</div>


