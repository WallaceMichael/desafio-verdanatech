<?php 

include_once("templates/header.php");

$variavel_que_nao_faz_nada = "não faz nada";
?>
<?php include_once("templates/css.php"); ?>

<div>
  <section>
    <?php include_once("templates/alert.php"); ?>
    <section class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
      <div class="row shadow rounded overflow-hidden w-100" style="max-width: 1400px;">

        <div class=" col-md-4 bg-primary text-white d-flex flex-column justify-content-center align-items-center p-5 text-center">
          <img src="img/image 278.png" alt="Logo" class="mb-4" style="max-width: 200px;">

          <h2 class="fw-bold">Crie sua conta</h2>
          <p class="mb-4">Preencha seus dados.</p>

          <a href="register.php" class="btn btn-outline-light btn-lg px-4 mb-3">
            CADASTRE-SE
          </a>
        </div>

        <div class="col-md-8 bg-light d-flex flex-column justify-content-center align-items-center p-5 text-center">
          <?php include_once("templates/alert.php"); ?>

          <div class="d-flex flex-column" style="max-width: 450px; width: 100%; height: 600px;">
            <h2 class="fw-bold text-center">Bem-vindo de volta!</h2>
            <p class="text-muted text-center mb-4">Acesse sua conta agora mesmo.</p>
            <form action="config/authentication.php" method="post">
              <input type="hidden" name="type" value="login">

              <div class="form-group mb-3">
                <div class="input-group">
                  <span class="input-group-text bg-white"><i class="fa-solid fa-envelope"></i></span>
                  <input type="email" class="form-control" id="email" name="email" placeholder="Email" required>

                </div>
              </div>

              <div class="form-group mb-4">
                <div class="input-group">
                  <span class="input-group-text bg-white"><i class="fa-solid fa-lock"></i></span>
                  <input type="password" class="form-control" id="password" name="password" placeholder="Senha" required>
                </div>
              </div>

              <div class="d-grid">
                <button type="submit" class="btn bg-primary text-white btn-lg rounded-pill">
                  LOGIN
                </button>
              </div>

              <p class="text-center mt-3">
                Ainda não tem conta? <a href="register.php" class="text-decoration-none">Registre-se</a>
              </p>
            </form>
          </div>
        </div>
      </div>
    </section>
    <?php include_once("templates/footer.php");?>