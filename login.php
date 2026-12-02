<?php
function renderLoginError($message, $statusCode = 401)
{
    http_response_code($statusCode);
    header('Content-Type: text/html; charset=UTF-8');
    ?>
    <!DOCTYPE html>
    <html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Não foi possível entrar | Teste de login</title>
        <link rel="stylesheet" href="index.css">
    </head>
    <body>
        <main class="page-shell">
            <section class="message-card" aria-labelledby="page-title">
                <div class="message-icon" aria-hidden="true">!</div>
                <h1 id="page-title">Não foi possível entrar</h1>
                <p><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
                <a href="index.html">Voltar e tentar novamente</a>
            </section>
        </main>
    </body>
    </html>
    <?php
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

$usuario = isset($_POST['usuario']) ? $_POST['usuario'] : '';
$senha = isset($_POST['senha']) ? $_POST['senha'] : '';

if (!is_string($usuario) || !is_string($senha) || $usuario === '' || $senha === '') {
    renderLoginError('Preencha o usuário e a senha para continuar.');
    exit;
}

try {
    require_once 'conexao.php';

    $consulta = mysqli_prepare($con, 'SELECT usuario FROM funcionarios WHERE usuario = ? AND senha = ?');
    if (!$consulta) {
        renderLoginError('Não foi possível consultar os dados de acesso. Verifique a configuração do teste.', 500);
        exit;
    }

    mysqli_stmt_bind_param($consulta, 'ss', $usuario, $senha);
    mysqli_stmt_execute($consulta);
    mysqli_stmt_store_result($consulta);
    $acessoLiberado = mysqli_stmt_num_rows($consulta) > 0;
    mysqli_stmt_close($consulta);

    if ($acessoLiberado) {
        header('Location: inicio.html');
        exit;
    }

    renderLoginError('Usuário ou senha inválidos. Confira os dados cadastrados e tente novamente.');
} catch (mysqli_sql_exception $exception) {
    renderLoginError('Não foi possível conectar ao banco de dados do teste. Confira se o servidor e o banco estão ativos.', 500);
}
