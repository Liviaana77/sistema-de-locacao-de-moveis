<?php
if (!isset($conn)) include("config.php");

switch ($_REQUEST['acao']) {

    case 'cadastrar':
        $locacao = $_POST['data_locacao'];
        $valor = $_POST['valor_locacao'];
        $cliente = intval($_POST['cliente_id_cliente']);
        $movel = intval($_POST['movel_id_movel']);

        if ($cliente <= 0) {
            echo "<script>alert('Selecione um cliente válido!'); location.href='?page=cadastrar-locacao';</script>";
            exit;
        }

        if ($movel <= 0) {
            echo "<script>alert('Selecione um móvel válido!'); location.href='?page=cadastrar-locacao';</script>";
            exit;
        }

        $sql = "INSERT INTO locacao 
                (data_locacao, valor_locacao, cliente_id_cliente, movel_id_movel)
                VALUES ('{$locacao}', '{$valor}', '{$cliente}', '{$movel}')";

        if ($conn->query($sql)) {
            echo "<script>alert('Locação cadastrada com sucesso!'); location.href='?page=listar-locacao';</script>";
        } else {
            echo "<script>alert('Erro ao cadastrar: {$conn->error}'); history.back();</script>";
        }
        break;


    case 'editar':
        $id = intval($_POST['id_locacao']);
        $locacao = $_POST['data_locacao'];
        $valor = $_POST['valor_locacao'];
        $cliente = intval($_POST['cliente_id_cliente']);
        $movel = intval($_POST['movel_id_movel']);

        $sql = "UPDATE locacao SET
                data_locacao='{$locacao}',
                valor_locacao='{$valor}',
                cliente_id_cliente='{$cliente}',
                movel_id_movel='{$movel}'
                WHERE id_locacao={$id}";

        if ($conn->query($sql)) {
            echo "<script>alert('Locação editada com sucesso!'); location.href='?page=listar-locacao';</script>";
        } else {
            echo "<script>alert('Erro ao editar: {$conn->error}'); history.back();</script>";
        }
        break;


    case 'excluir':
        $id = intval($_REQUEST['id_locacao']);

        $sql = "DELETE FROM locacao WHERE id_locacao={$id}";

        if ($conn->query($sql)) {
            echo "<script>alert('Locação excluída com sucesso!'); location.href='?page=listar-locacao';</script>";
        } else {
            echo "<script>alert('Erro ao excluir: {$conn->error}'); history.back();</script>";
        }
        break;

} 
?>
