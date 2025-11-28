<?php include_once("templates/header.php");?>

<!-- Sidebar -->
<aside class="sidebar">
    <div class="logo mb-4">
        <img src="img/logo.svg" alt="Logo" style="max-width: 100px;">
    </div>
    <nav>
        <a href="#">Lorem</a>
        <a href="#" class="active">Meus chamados</a>
        <a href="#">Lorem</a>
        <a href="#">Lorem</a>
    </nav>
</aside>

<!-- Conteúdo principal -->
<main class="main-content">
    <div class="content-wrapper">
        <?php if (isset($chamado) && count($chamado) > 0): ?>
            <section class="my-4 rounded-3 bg-white p-4 shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h4 fw-bold">Chamados</h2>
                    <a href="chamado.php" class="btn btn-success">+ Novo chamado</a>
                </div>

                <table class="table table-hover align-middle shadow-sm">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Título</th>
                            <th>Status</th>
                            <th>Criado em</th>
                            <th>Atualizado em</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($chamado as $item): ?>
                            <tr>
                                <td class="fw-bold"><?= $item["id"] ?></td>
                                <td><?= $item["title"] ?></td>
                                <td>
                                    <?php if ($item["status"] == "aberto"): ?>
                                        <span class="badge rounded-pill bg-success">Aberto</span>
                                    <?php elseif ($item["status"] == "em andamento"): ?>
                                        <span class="badge rounded-pill bg-warning text-dark">Em andamento</span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill bg-danger">Fechado</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= $item["created_at"] ?></td>
                                <td><?= $item["updated_at"] ?></td>
                                <td>
                                    <div class="d-flex justify-content-end gap-2">
                                        <a class="btn btn-sm btn-primary" href="show.php?id=<?= $item["id"] ?>">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a class="btn btn-sm btn-warning" href="edit.php?id=<?= $item["id"] ?>">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <form class="form-index d-inline" action="config/process.php" method="post">
                                            <input type="hidden" name="type" value="delete">
                                            <input type="hidden" name="id" value="<?= $item["id"] ?>">
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </section>
        <?php else: ?>
            <div id="empty-list-text" class="d-flex flex-column align-items-center text-center p-5 bg-white rounded-3 shadow-sm">
                <img src="img/image 277.png" alt="Logo" class="mb-4" style="max-width: 250px;">
                <p class="mb-3">Ainda não há chamados</p>
                <a href="chamado.php" class="btn btn-warning">+ Adicionar chamado</a>
            </div>
        <?php endif; ?>
    </div>

</main>
