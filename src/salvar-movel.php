<?php
include("config.php");

if (!isset($_REQUEST['acao'])) {
    echo "<script>alert('Ação inválida!'); location.href='?page=home';</script>";
    exit;
}

switch ($_REQUEST['acao']) {

    case 'cadastrar':
        $nome   = trim($_POST['nome_movel']);
        $modelo = trim($_POST['modelo_movel']);
        $cor    = trim($_POST['cor_movel']);
        $tipo   = trim($_POST['tipo_movel']);
        $marca  = isset($_POST['marca_id_marca']) ? intval($_POST['marca_id_marca']) : 0;

        // Confere se a marca existe no banco
        $check = $conn->query("SELECT id_marca FROM marca WHERE id_marca = {$marca}");

        if ($check->num_rows == 0) {
            echo "<script>alert('A marca selecionada não existe!'); history.back();</script>";
            exit;
        }

        $sql = "INSERT INTO movel 
                (nome_movel, modelo_movel, cor_movel, tipo_movel, marca_id_marca)
                VALUES ('{$nome}', '{$modelo}', '{$cor}', '{$tipo}', {$marca})";

        if ($conn->query($sql)) {
            echo "<script>alert('Móvel cadastrado com sucesso!'); location.href='?page=listar-movel';</script>";
        } else {
            echo "<script>alert('Erro ao cadastrar: {$conn->error}'); history.back();</script>";
        }
        break;

    case 'editar':
        $id     = intval($_POST['id_movel']);
        $nome   = trim($_POST['nome_movel']);
        $modelo = trim($_POST['modelo_movel']);
        $cor    = trim($_POST['cor_movel']);
        $tipo   = trim($_POST['tipo_movel']);
        $marca  = intval($_POST['marca_id_marca']);

        $sql = "UPDATE movel SET 
                nome_movel='{$nome}',
                modelo_movel='{$modelo}',
                cor_movel='{$cor}',
                tipo_movel='{$tipo}',
                marca_id_marca={$marca}
                WHERE id_movel={$id}";

        if ($conn->query($sql)) {
            echo "<script>alert('Móvel atualizado com sucesso!'); location.href='?page=listar-movel';</script>";
        } else {
            echo "<script>alert('Erro ao editar: {$conn->error}'); history.back();</script>";
        }
        break;

    case 'excluir':
        $id = intval($_REQUEST['id_movel']);
        $sql = "DELETE FROM movel WHERE id_movel={$id}";

        if ($conn->query($sql)) {
            echo "<script>alert('Móvel excluído com sucesso!'); location.href='?page=listar-movel';</script>";
        } else {
            echo "<script>alert('Erro ao excluir: {$conn->error}'); history.back();</script>";
        }
        break;

    default:
        echo "<script>alert('Ação desconhecida!'); location.href='?page=home';</script>";
}
