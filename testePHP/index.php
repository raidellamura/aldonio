<?php
include 'funcoes.php';

$categorias = buscarCategorias();

$produtos = [];
$totalProdutos = 0;
$mediaPreco = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'cadastrar') {
    $nome = $_POST['nome_produto'] ?? '';
    $preco = floatval(str_replace(',', '.', $_POST['preco'] ?? 0));
    $categoria_id = intval($_POST['categoria_id_novo'] ?? 0);

    if ($nome && $preco > 0 && $categoria_id > 0) {
        cadastrarProduto($nome, $preco, $categoria_id);
        echo "<p>Produto cadastrado com sucesso!</p>";
    } else {
        echo "<p>Preencha todos os campos corretamente.</p>";
    }
}

// Buscar produtos por categoria
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['categoria_id'])) {
    $produtos = buscarProdutosPorCategoria($_POST['categoria_id']);
    $totalProdutos = count($produtos);

    if ($totalProdutos > 0) {
        $soma = 0;
        foreach ($produtos as $p) {
            $soma += $p['preco'];
        }
        $mediaPreco = $soma / $totalProdutos;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loja de Cosméticos</title>
</head>
<body>
    <h1>Loja de Cosméticos</h1>


    <h2>Buscar por Categoria com Filtro</h2>
    <form method="post">
        <select name="categoria_id">
            <?php foreach ($categorias as $cat): ?>
                <option value="<?= $cat['categoria_id'] ?>">
                    <?= htmlspecialchars($cat['categoria_nome']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Buscar</button>
    </form>

    <?php if (!empty($produtos)): ?>
        <h3>Produtos Encontrados</h3>
        <p>Total de produtos: <?= $totalProdutos ?></p>
        <p>Preço médio: R$ <?= number_format($mediaPreco, 2, ',', '.') ?></p>

        <table border="1" cellpadding="5" cellspacing="0">
            <tr>
                <th>Produto</th>
                <th>Preço</th>
                <th>Categoria</th>
            </tr>
            <?php foreach ($produtos as $umprodutoporvez): ?>
                <tr>
                    <td><?= htmlspecialchars($umprodutoporvez['nome_produto']) ?></td>
                    <td>R$ <?= number_format($umprodutoporvez['preco'], 2, ',', '.') ?></td>
                    <td><?= htmlspecialchars($umprodutoporvez['nome_categoria']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <p>Nenhum produto encontrado para esta categoria.</p>
    <?php endif; ?>

    <h2>Cadastrar Novo Produto</h2>
    <form method="post">
        <input type="hidden" name="acao" value="cadastrar">
        <label>Nome do Produto:</label><br>
        <input type="text" name="nome_produto" required><br><br>

        <label>Preço (ex: 49,90):</label><br>
        <input type="text" name="preco" required><br><br>

        <label>Categoria:</label><br>
        <select name="categoria_id_novo" required>
            <?php foreach ($categorias as $cat): ?>
                <option value="<?= $cat['categoria_id'] ?>">
                    <?= htmlspecialchars($cat['categoria_nome']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <button type="submit">Cadastrar Produto</button>
    </form>
</body>
</html>
