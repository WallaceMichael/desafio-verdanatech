<?php include_once("templates/header.php");?>

<?php include_once("templates/css.php"); ?>

<section class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="row shadow rounded overflow-hidden w-100" style="max-width: 1400px;">

        
        <div class=" col-md-4 bg-primary text-white d-flex flex-column justify-content-center align-items-center p-5 text-center" >
            <img src="img/3700_6_10 1.png" alt="Logo" class="mb-4" style="max-width: 180px;">
            
            <h2 class="fw-bold">Já tem conta?</h2>
            <p class="mb-4">Acesse sua conta agora mesmo.</p>

            <a href="login.php" class="btn btn-outline-light btn-lg px-4 mb-3">
                ENTRAR
            </a>
        </div>

        
        <div class="col-md-8 bg-light d-flex flex-column justify-content-center align-items-center p-5 text-center">
            <?php include_once("templates/alert.php"); ?>

            <div class="d-flex flex-column" style="max-width: 450px; width: 100%; height: 600px;">
                <h2 class="fw-bold text-center">Crie sua conta</h2>
                <p class="text-muted text-center mb-4">Preencha seus dados</p>

                <form action="config/authentication.php" method="post">
                    <input type="hidden" name="type" value="register">

                    <div class="form-group mb-3">
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fa-solid fa-user"></i></span>
                            <input type="text" class="form-control" id="name" name="name" placeholder="Nome" required>
                        </div>
                    </div>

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
                            CADASTRAR
                        </button>
                    </div>

                    <p class="text-center mt-3">
                        Já tem conta? <a href="login.php" class="text-decoration-none">Faça login</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</section>
<?php include_once("templates/footer.php");?>






