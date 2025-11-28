<?php

include "config.php"; 

$sql = "
    SELECT 
        locacao.id_locacao,
        locacao.data_locacao,
        locacao.valor_locacao,
        cliente.nome_cliente AS cliente,
        movel.nome_movel AS movel
    FROM locacao
    LEFT JOIN cliente ON cliente.id_cliente = locacao.cliente_id_cliente
    LEFT JOIN movel ON movel.id_movel = locacao.movel_id_movel
    ORDER BY locacao.id_locacao DESC
";

// executa e verifica erro
$result = $conn->query($sql);
if ($result === false) {

    die("Erro na consulta: " . $conn->error);
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Listar Locações</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <!-- Bootstrap CDN simples -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h1 class="mb-3">Listar Locações</h1>

    <?php if ($result->num_rows > 0): ?>
        <p>Encontrou <strong><?= $result->num_rows ?></strong> resultado(s)</p>

        <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Data da Locação</th>
                    <th>Valor</th>
                    <th>Cliente</th>
                    <th>Móvel</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($linha = $result->fetch_object()): ?>
                <tr>
                    <td><?= htmlspecialchars($linha->id_locacao) ?></td>

                    <td>
                        <?= !empty($linha->data_locacao) ? htmlspecialchars($linha->data_locacao) : "-" ?>
                    </td>

                    <td>
                        <?php
                        $valor = $linha->valor_locacao;
                        echo !is_null($valor) ? 'R$ ' . number_format($valor, 2, ',', '.') : '-';
                        ?>
                    </td>

                    <td><?= !empty($linha->cliente) ? htmlspecialchars($linha->cliente) : "Cliente não encontrado" ?></td>

                    <td><?= !empty($linha->movel) ? htmlspecialchars($linha->movel) : "Móvel não encontrado" ?></td>

                    <td>
                        <a href="editar-locacao.php?id=<?= urlencode($linha->id_locacao) ?>" class="btn btn-sm btn-success">Editar</a>
                        <a href="excluir-locacao.php?id=<?= urlencode($linha->id_locacao) ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Tem certeza que deseja excluir esta locação?')">
                           Excluir
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
        </div>

    <?php else: ?>
        <div class="alert alert-info">Nenhuma locação encontrada.</div>
    <?php endif; ?>

    <!-- link para cadastrar se desejar -->
    <a href="cadastrar-locacao.php" class="btn btn-primary mt-2">Cadastrar nova locação</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>