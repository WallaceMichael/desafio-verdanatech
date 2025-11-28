<main class="container my-2">
    <h1>Bem-vindo, <?= $_SESSION["user_name"]; ?> 👋</h1>

    <div class="container h-100 ">
        <?php if (isset($chamado) && count($chamado) > 0): ?>
            <section class="my-4 ">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2>Chamados</h2>
                    <a href="chamado.php" class="btn btn-success">Novo chamado</a>
                </div>

                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-primary">
                        <tr>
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
                                <td><?= $item["title"] ?></td>
                                <td>
                                    <?php if ($item["status"] == "aberto"): ?>
                                        <span class="badge rounded-pill text-bg-success">Aberto</span>
                                    <?php elseif ($item["status"] == "em andamento"): ?>
                                        <span class="badge rounded-pill text-bg-warning">Em andamento</span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill text-bg-danger">Fechado</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= $item["created_at"] ?></td>
                                <td><?= $item["updated_at"] ?></td>
                                <td>
                                    <div class="d-flex justify-content-end gap-2">
                                        <a class="btn btn-primary" href="show.php?id=<?= $item["id"] ?>">
                                            <i class="fas fa-eye check-icon"></i> <!-- Visualizar-->
                                        </a>
                                        <a class="btn btn-warning" href="edit.php?id=<?= $item["id"] ?>">
                                            <i class="fa-solid fa-pen-to-square check-icon"></i> <!-- Editar-->
                                        </a>
                                        <form class="form-index" action="config/process.php" method="post">
                                            <input type="hidden" name="type" value="delete">
                                            <input type="hidden" name="id" value="<?= $item["id"] ?>">
                                            <button type="submit" class="btn btn-danger"><i class="fa-solid fa-trash check-icon"></i></button> <!-- Deletar-->
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </section>
        <?php else: ?>
            <p id="empty-list-text" class="d-flex flex-column align-items-center text-center">
                <img src="img/image 277.png" alt="Logo" class="mb-5" style="max-width: 350px;">

                <span class="d-flex align-items-center gap-2">
                    <span>Ainda não há chamados,</span>
                    <a href="chamado.php" class="btn btn-warning">Clique aqui para adicionar</a>
                </span>
            </p>
        <?php endif; ?>
    </div>
</main>