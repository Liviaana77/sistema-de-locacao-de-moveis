<h1>Listar Móveis</h1>
<?php
include("config.php");

$sql = "SELECT * FROM movel ORDER BY nome_movel";
$res = $conn->query($sql);

echo "<h1>Lista de Móveis</h1>";
echo "<table class='table table-striped'>";
echo "<tr><th>ID</th><th>Nome</th><th>Modelo</th><th>Cor</th><th>Tipo</th><th>Marca</th><th>Ações</th></tr>";

if ($res->num_rows > 0) {
    while ($row = $res->fetch_object()) {
        echo "<tr>
                <td>{$row->id_movel}</td>
                <td>{$row->nome_movel}</td>
                <td>{$row->modelo_movel}</td>
                <td>{$row->cor_movel}</td>
                <td>{$row->tipo_movel}</td>
                <td>{$row->marca_id_marca}</td>
                <td>
                    <a href='?page=editar-movel&id={$row->id_movel}' class='btn btn-warning btn-sm'>Editar</a>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='7'>Nenhum móvel cadastrado</td></tr>";
}
echo "</table>";
