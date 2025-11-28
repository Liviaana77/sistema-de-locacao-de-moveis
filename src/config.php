<?php

if (!defined("HOST")) {

    define("HOST", "localhost");  
    define("USER", "root");       
    define("PASS", "");           
    define("BASE", "loja_moveis"); 
    define("PORT", 3306);         
}

$conn = new mysqli(HOST, USER, PASS, BASE, PORT);

if ($conn->connect_error) {
    die("<b>ERRO AO CONECTAR AO BANCO:</b> " . $conn->connect_error);
}

$conn->set_charset("utf8");
?>
