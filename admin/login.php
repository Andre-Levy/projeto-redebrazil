
<?php
session_start();

require_once __DIR__ . '/../config/conexao.php';

// Se já estiver autenticado, direciona para o painel.
if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

// Cria o token de segurança do formulário.
if (empty($_SESSION['csrf_login'])) {
    $_SESSION['csrf_login'] = bin2hex(random_bytes(32));
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $token = $_POST['csrf_token'] ?? '';

    if (
        !hash_equals($_SESSION['csrf_login'], $token) ||
        $email === '' ||
        $senha === ''
    ) {
        $erro = 'E-mail ou senha inválidos.';
    } else {

        try {
            $sql = "SELECT id, nome, email, senha
                    FROM administradores
                    WHERE email = :email
                    LIMIT 1";

            $stmt = $pdo->prepare($sql);
            $stmt->execute(['email' => $email]);

            $admin = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($admin && password_verify($senha, $admin['senha'])) {

                session_regenerate_id(true);

                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_nome'] = $admin['nome'];
                $_SESSION['admin_email'] = $admin['email'];

                unset($_SESSION['csrf_login']);

                header('Location: dashboard.php');
                exit;

            } else {
                $erro = 'E-mail ou senha inválidos.';
            }

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $erro = 'Não foi possível realizar o login. Tente novamente.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login administrativo | RedeBrazil</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            font-family: 'Poppins', sans-serif;
            background:
                radial-gradient(circle at top right, #347493 0%, transparent 40%),
                linear-gradient(135deg, #003C5D, #061D2D);
        }

        .login-container {
            width: 100%;
            max-width: 440px;
            padding: 45px 40px;
            background: #FFFFFF;
            border-radius: 22px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.25);
        }

        .login-logo {
            display: block;
            width: 190px;
            max-width: 100%;
            margin: 0 auto 35px;
            object-fit: contain;
        }

        .login-header {
            text-align: center;
            margin-bottom: 32px;
        }

        .login-header h1 {
            color: #003C5D;
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .login-header p {
            color: #71808A;
            font-size: 13px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #263D4B;
            font-size: 13px;
            font-weight: 600;
        }

        .form-group input {
            width: 100%;
            height: 52px;
            padding: 0 16px;
            border: 1px solid #DCE4E9;
            border-radius: 10px;
            outline: none;
            font-family: inherit;
            font-size: 13px;
            transition: 0.3s;
        }

        .form-group input:focus {
            border-color: #347493;
            box-shadow: 0 0 0 3px rgba(52, 116, 147, 0.12);
        }

        .login-error {
            padding: 12px 14px;
            margin-bottom: 20px;
            color: #A52A2A;
            background: #FFF0F0;
            border-radius: 8px;
            font-size: 12px;
            text-align: center;
        }

        .login-button {
            width: 100%;
            height: 52px;
            margin-top: 8px;
            border: none;
            border-radius: 10px;
            background: #003C5D;
            color: #FFFFFF;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-button:hover {
            background: #347493;
            transform: translateY(-2px);
        }

        .login-footer {
            margin-top: 28px;
            color: #9AA6AD;
            font-size: 11px;
            text-align: center;
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 35px 25px;
            }
        }
    </style>
</head>

<body>

    <main class="login-container">

        <img
            src="../assets/logo1-azul.png"
            alt="RedeBrazil"
            class="login-logo"
        >

        <div class="login-header">
            <h1>Bem-vindo!</h1>
            <p>Acesse o painel administrativo</p>
        </div>

        <?php if ($erro): ?>
            <div class="login-error">
                <?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_login'], ENT_QUOTES, 'UTF-8') ?>"
            >

            <div class="form-group">
                <label for="email">E-mail</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Digite seu e-mail"
                    autocomplete="username"
                    required
                >
            </div>

            <div class="form-group">
                <label for="senha">Senha</label>

                <input
                    type="password"
                    id="senha"
                    name="senha"
                    placeholder="Digite sua senha"
                    autocomplete="current-password"
                    required
                >
            </div>

            <button type="submit" class="login-button">
                Entrar no painel
            </button>

        </form>

        <div class="login-footer">
            © <?= date('Y') ?> RedeBrazil. Todos os direitos reservados.
        </div>

    </main>

</body>
</html>
