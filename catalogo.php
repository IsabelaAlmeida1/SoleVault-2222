<?php
session_start();

if (empty($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$pesquisa  = trim($_GET['buscar'] ?? '');
$categoria = $_GET['categoria'] ?? '';
$tamanho   = $_GET['tamanho'] ?? '';
$marcas    = $_GET['marcas'] ?? '';

$produtos = [
    [
        'titulo'    => 'Tênis',
        'nome'      => 'Tênis Hocks Puff - Brilhante',
        'marca'     => 'Hocks',
        'categoria' => 'tenis',
        'preco'     => '379,90',
        'tamanho'   => 'Tamanho: 39',
        'tamanhos'  => ['36/39'],
        'imagem'    => 'https://s.hocks.com.br/gallery/tenis-hocks-puff-brilhante-04-1407010629.jpg?format=webp',
        'alt'       => 'Tênis Hocks Puff - Brilhante',
    ],
    [
        'titulo'    => 'Camisa',
        'nome'      => 'Camisa Oversized streetwear Jesus Christ',
        'marca'     => 'Blacknine',
        'categoria' => 'roupas',
        'preco'     => '96,90',
        'tamanho'   => 'Tamanho: M',
        'tamanhos'  => ['M'],
        'imagem'    => 'https://blacknine.cdn.magazord.com.br/img/2025/08/produto/12120/frente-zoom-2025-08-16t202633-702.png?ims=fit-in/425x635/filters:fill(white)',
        'alt'       => 'Camisa Oversized Blacknine',
    ],
];

$produtosFiltrados = array_filter($produtos, function (array $produto) use ($pesquisa, $categoria, $tamanho, $marcas): bool {
    if ($pesquisa !== '') {
        $textoBusca = $produto['titulo'] . ' ' . $produto['nome'] . ' ' . $produto['marca'];
        if (stripos($textoBusca, $pesquisa) === false) {
            return false;
        }
    }

    if ($categoria !== '' && $produto['categoria'] !== $categoria) {
        return false;
    }

    if ($tamanho !== '' && !in_array($tamanho, $produto['tamanhos'], true)) {
        return false;
    }

    if ($marcas !== '' && $produto['marca'] !== $marcas) {
        return false;
    }

    return true;
});
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#000000">
    <title>Catálogo | SoleVault</title>
    <link rel="manifest" href="manifest.json">
    <link rel="icon" href="icon-192.png">
    <link rel="stylesheet" href="catalogo.css">
</head>
<body>

    <header>
        <div class="header-barra">
            <h1>Catálogo de Produtos</h1>
            <div class="usuario-info">
                <span>Olá, <?= htmlspecialchars($_SESSION['usuario_nome'] ?? 'Usuário') ?></span>
                <a class="btn-sair" href="logout.php">Sair da conta</a>
            </div>
        </div>
    </header>

    <main>

        <form method="GET" action="catalogo.php">

            <input
                type="text"
                name="buscar"
                placeholder="Buscar por nome ou marca..."
                value="<?= htmlspecialchars($pesquisa) ?>"
            >

            <button type="submit">Pesquisar</button>

            <label for="categoria">Categoria:</label>

            <select id="categoria" name="categoria">
                <option value="">Todos</option>
                <option value="tenis" <?= $categoria === 'tenis' ? 'selected' : '' ?>>Tênis</option>
                <option value="roupas" <?= $categoria === 'roupas' ? 'selected' : '' ?>>Roupas</option>
            </select>

            <label for="tamanho">Tamanho:</label>

            <select id="tamanho" name="tamanho">
                <option value="">Todos</option>
                <option value="36/39" <?= $tamanho === '36/39' ? 'selected' : '' ?>>Tamanho 36/39</option>
                <option value="32/35" <?= $tamanho === '32/35' ? 'selected' : '' ?>>Tamanho 32/35</option>
                <option value="M" <?= $tamanho === 'M' ? 'selected' : '' ?>>M</option>
            </select>

            <label for="marcas">Marcas:</label>

            <select id="marcas" name="marcas">
                <option value="">Todos</option>
                <option value="Blacknine" <?= $marcas === 'Blacknine' ? 'selected' : '' ?>>Blacknine</option>
                <option value="Hocks" <?= $marcas === 'Hocks' ? 'selected' : '' ?>>Hocks</option>
            </select>

        </form>

        <section>

            <h2>Produtos Disponíveis</h2>

            <?php if (empty($produtosFiltrados)): ?>
                <p class="sem-resultados">Nenhum produto encontrado para os filtros selecionados.</p>
            <?php else: ?>
                <?php foreach ($produtosFiltrados as $produto): ?>
                    <article class="produto">
                        <h3><?= htmlspecialchars($produto['titulo']) ?></h3>
                        <img
                            src="<?= htmlspecialchars($produto['imagem']) ?>"
                            alt="<?= htmlspecialchars($produto['alt']) ?>"
                        >
                        <p><?= htmlspecialchars($produto['nome']) ?></p>
                        <p>Marca: <?= htmlspecialchars($produto['marca']) ?></p>
                        <p>Preço: <?= htmlspecialchars($produto['preco']) ?></p>
                        <p><?= htmlspecialchars($produto['tamanho']) ?></p>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>

        </section>

    </main>

    <script>
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('./sw.js').catch(() => {});
        }
    </script>
</body>
</html>