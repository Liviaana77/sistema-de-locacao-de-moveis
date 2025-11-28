<?php
include("config.php");
$id = intval($_GET["id"]);

$sql = "SELECT * FROM movel WHERE id_movel={$id}";
$res = $conn->query($sql);
$row = $res->fetch_object();
?>

<h1>Editar Móvel</h1>

<form action="?page=salvar-movel" method="POST">
<input type="hidden" name="acao" value="editar">
<input type="hidden" name="id_movel" value="<?= $row->id_movel ?>">

<div class="mb-3">
<label>Nome</label>
<input type="text" name="nome_movel" value="<?= $row->nome_movel ?>" class="form-control">
</div>

<div class="mb-3">
<label>Modelo</label>
<input type="text" name="modelo_movel" value="<?= $row->modelo_movel ?>" class="form-control">
</div>

<div class="mb-3">
<label>Cor</label>
<input type="text" name="cor_movel" value="<?= $row->cor_movel ?>" class="form-control">
</div>

<div class="mb-3">
<label>Tipo</label>
<input type="text" name="tipo_movel" value="<?= $row->tipo_movel ?>" class="form-control">
</div>

<div class="mb-3">
<label>ID da Marca</label>
<input type="number" name="marca_id_marca" value="<?= $row->marca_id_marca ?>" class="form-control">
</div>

<button class="btn btn-success">Salvar alterações</button>
</form>
