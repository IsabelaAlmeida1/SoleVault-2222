<?php
require_once 'conexao.php';
session_start();

if (!empty($_SESSION['usuario_id'])) {
    header("Location: catalogo.php");
    exit;
}

$erro = '';
$email = '';
$cadastroOk = isset($_GET['cadastro']) && $_GET['cadastro'] === 'ok';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if (empty($email) || empty($senha)) {
        $erro = "Preencha o e-mail e a senha.";
    } else {
        $stmt = $pdo->prepare("SELECT id, nome, senha FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch();

        if ($usuario && password_verify($senha, $usuario['senha'])) {
            session_regenerate_id(true);
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];

            header("Location: catalogo.php");
            exit;
        } else {
            $erro = "E-mail ou senha incorretos.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#000000">
    <title>Login | SoleVault</title>
    <link rel="manifest" href="manifest.json">
    <link rel="icon" href="icon-192.png">
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <div class="container">
        <aside>
            <p class="tagline">Streetwear • Sneakers • Estilo</p>
        </aside>

        <main>
            <h1>SoleVault</h1>
            <p>Entre na sua conta para acessar o catálogo</p>

            <?php if ($cadastroOk): ?>
                <div class="alerta-sucesso" role="status">Cadastro realizado com sucesso! Faça login para continuar.</div>
            <?php endif; ?>

            <?php if (!empty($erro)): ?>
                <div class="alerta-erro" role="alert"><?= htmlspecialchars($erro) ?></div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <label for="email">E-mail</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="seu@email.com"
                    value="<?= htmlspecialchars($email) ?>"
                    required
                >
                <p></p>

                <label for="senha">Senha</label>
                <input
                    type="password"
                    id="senha"
                    name="senha"
                    placeholder="Digite sua senha"
                    required
                >
                <p></p>

                <button type="submit">Entrar</button>
            </form>

            <div class="area-instalacao">
                <button type="button" id="btnInstalar" hidden>Instalar aplicativo</button>
                <p id="mensagemInstalacao" hidden>App pronto para instalação no seu dispositivo.</p>
            </div>

            <p>Não tem uma conta? <a href="cadastro.php">Cadastre-se</a></p>
        </main>
    </div>

    <script>
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('./sw.js').catch(() => {});
        }

        let deferredPrompt = null;
        const btnInstalar = document.getElementById('btnInstalar');
        const msgInstalacao = document.getElementById('mensagemInstalacao');

        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredPrompt = e;
            btnInstalar.hidden = false;
            msgInstalacao.hidden = false;
        });

        btnInstalar.addEventListener('click', async () => {
            if (!deferredPrompt) return;
            deferredPrompt.prompt();
            await deferredPrompt.userChoice;
            deferredPrompt = null;
            btnInstalar.hidden = true;
            msgInstalacao.hidden = true;
        });
    </script>
</body>
</html>