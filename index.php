<?php
$file = 'passwords.json';
$data = json_decode(file_get_contents($file), true) ?? [];
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Gerenciador Simples de Senhas</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- CSS próprio -->
    <link href="assets/style.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">
    <div class="card shadow-lg">
        <div class="card-body">

            <h3 class="mb-4 text-center"> Gerenciador de Senhas</h3>

            <!-- FORMULÁRIO DE CADASTRO -->
            <form class="row g-3 mb-4" action="salvar.php" method="post">

                <div class="col-md-3">
                    <input type="text" name="service" class="form-control" placeholder="Serviço" required>
                </div>

                <div class="col-md-3">
                    <input type="text" name="user" class="form-control" placeholder="Usuário" required>
                </div>

                <div class="col-md-3">
                    <input type="text" name="password" class="form-control" placeholder="Senha" required>
                </div>

                <div class="col-md-2">
                    <input type="text" name="note" class="form-control" placeholder="Observação">
                </div>

                <div class="col-md-1 d-grid">
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>

            </form>

            <!-- TABELA -->
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>Serviço</th>
                            <th>Usuário</th>
                            <th>Senha</th>
                            <th>Observação</th>
                            <th style="width: 140px;">Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if (empty($data)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                Nenhuma senha cadastrada
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($data as $index => $item): ?>
                        <tr>

                            <td>
                                <span class="badge bg-primary">
                                    <?= htmlspecialchars($item['service']) ?>
                                </span>
                            </td>

                            <td><?= htmlspecialchars($item['user']) ?></td>

                            <!-- SENHA COM OLHINHO -->
                            <td>
                                <div class="input-group input-group-sm">
                                    <input
                                        type="password"
                                        class="form-control"
                                        id="password_<?= $index ?>"
                                        value="<?= htmlspecialchars($item['password']) ?>"
                                        readonly
                                    >
                                    <button
                                        class="btn btn-outline-secondary"
                                        type="button"
                                        onclick="togglePassword(<?= $index ?>)">
                                        <i class="bi bi-eye" id="icon_<?= $index ?>"></i>
                                    </button>
                                </div>
                            </td>

                            <td><?= htmlspecialchars($item['note'] ?? '') ?></td>

                            <!-- AÇÕES -->
                            <td class="text-center">

                                <!-- BOTÃO EDITAR -->
                                <button
                                    type="button"
                                    class="btn btn-sm btn-warning"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editModal_<?= $index ?>">
                                    <i class="bi bi-pencil"></i>
                                </button>

                                <!-- BOTÃO EXCLUIR -->
                                <a
                                    href="delete.php?id=<?= $index ?>"
                                    class="btn btn-sm btn-danger"
                                    onclick="return confirm('Deseja remover esta senha?')">
                                    <i class="bi bi-trash"></i>
                                </a>

                            </td>
                        </tr>

                        <!-- MODAL DE EDIÇÃO -->
                        <div class="modal fade" id="editModal_<?= $index ?>" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">

                                    <form action="editar.php" method="post">

                                        <div class="modal-header">
                                            <h5 class="modal-title">Editar Senha</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">

                                            <input type="hidden" name="id" value="<?= $index ?>">

                                            <div class="mb-2">
                                                <label class="form-label">Serviço</label>
                                                <input type="text" name="service" class="form-control"
                                                       value="<?= htmlspecialchars($item['service']) ?>" required>
                                            </div>

                                            <div class="mb-2">
                                                <label class="form-label">Usuário</label>
                                                <input type="text" name="user" class="form-control"
                                                       value="<?= htmlspecialchars($item['user']) ?>" required>
                                            </div>

                                            <div class="mb-2">
                                                <label class="form-label">Senha</label>
                                                <input type="text" name="password" class="form-control"
                                                       value="<?= htmlspecialchars($item['password']) ?>" required>
                                            </div>

                                            <div class="mb-2">
                                                <label class="form-label">Observação</label>
                                                <input type="text" name="note" class="form-control"
                                                       value="<?= htmlspecialchars($item['note'] ?? '') ?>">
                                            </div>

                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                Cancelar
                                            </button>
                                            <button type="submit" class="btn btn-success">
                                                Salvar Alterações
                                            </button>
                                        </div>

                                    </form>

                                </div>
                            </div>
                        </div>

                    <?php endforeach; ?>
                    </tbody>

                </table>
            </div>

        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
function togglePassword(index) {
    const input = document.getElementById('password_' + index);
    const icon = document.getElementById('icon_' + index);

    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
}
</script>

</body>
</html>
