<?php
session_start();

$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = filter_input(INPUT_POST, "email", FILTER_SANITIZE_EMAIL);
    $senha = $_POST["senha"];

    $email_correto = "admin@email.com";
    $senha_correta = "123456";

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = "E-mail inválido!";
    } elseif ($email === $email_correto && $senha === $senha_correta) {
        $_SESSION["usuario"] = "Ash Ketchum";
        header("Location: feed.php");
        exit;
    } else {
        $erro = "E-mail ou senha incorretos!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Login</title>
</head>
<body>

<h2>Login</h2>

<form method="POST">
    <input type="text" name="email" placeholder="Email" required><br><br>
    <input type="password" name="senha" placeholder="Senha" required><br><br>
    <button type="submit">Entrar</button>
</form>

<p style="color:red;"><?php echo $erro; ?></p>

<a href="cadastro.php">Criar conta</a>

</body>
</html>