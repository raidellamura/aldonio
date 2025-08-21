<?php
require_once 'conex.php';

function buscarCategorias() {
    $conn = conectarBanco();
    $sql = "SELECT * FROM categoria";

    $result = $conn->query($sql);

    $categoria = [];
  
        while ($row = $result->fetch_assoc()) {
            $categoria[] = $row;
        }
    
    $conn->close();
    return $categoria;
}

function cadastrarProduto($nome, $preco, $categoria_id) {
    global $mysqli; // se você estiver usando mysqli
    $stmt = $mysqli->prepare("INSERT INTO produtos (nome_produto, preco, categoria_id) VALUES (?, ?, ?)");
    $stmt->bind_param("sdi", $nome, $preco, $categoria_id);
    $stmt->execute();
    $stmt->close();
}



