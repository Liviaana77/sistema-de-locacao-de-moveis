<?php 
if (!isset($conn)) include("config.php"); 
?>

<h1>Cadastrar Móvel</h1>

<form action="?page=salvar-movel" method="POST">
    <input type="hidden" name="acao" value="cadastrar">

    <div class="mb-3">
        <label>Nome do móvel</label>
        <input type="text" name="nome_movel" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Modelo do móvel</label>
        <input type="text" name="modelo_movel" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Cor do móvel</label>
        <input type="text" name="cor_movel" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Tipo do móvel</label>
        <input type="text" name="tipo_movel" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Marca do móvel</label>
        <select name="marca_id_marca" class="form-control" required>
            <option value="">Selecione uma marca</option>

            <?php
            $sql = "SELECT id_marca, nome_marca FROM marca ORDER BY nome_marca";
            $res = $conn->query($sql);

            while ($row = $res->fetch_object()) {
                echo "<option value='{$row->id_marca}'>{$row->nome_marca}</option>";
            }
            ?>
        </select>
    </div>

    <button type="submit" class="btn btn-success">Cadastrar</button>
</form>
