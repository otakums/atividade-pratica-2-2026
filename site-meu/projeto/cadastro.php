<?php
$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"];
    $username = $_POST["username"];
    $email = filter_input(INPUT_POST, "email", FILTER_SANITIZE_EMAIL);
    $senha = $_POST["senha"];
    $confirmar = $_POST["confirmar"];
    $data = $_POST["data"];
    $genero = $_POST["genero"];

    if (empty($nome) || empty($username) || empty($email) || empty($senha) || empty($confirmar) || empty($data) || empty($genero)) {
        $erro = "Preencha todos os campos!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = "Email inválido!";
    } elseif (!preg_match("/^(?=.*[A-Z])(?=.*[0-9]).{6,}$/", $senha)) {
        $erro = "Senha deve ter no mínimo 6 caracteres, 1 maiúscula e 1 número!";
    } elseif ($senha !== $confirmar) {
        $erro = "Senhas não coincidem!";
    } else {
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cadastro</title>
</head>
<body>

<h2>Cadastro</h2>

<form method="POST">

<input type="text" name="nome" placeholder="Nome completo" value="<?= $_POST['nome'] ?? '' ?>"><br><br>

<input type="text" name="username" placeholder="Username" value="<?= $_POST['username'] ?? '' ?>"><br><br>

<input type="text" name="email" placeholder="Email" value="<?= $_POST['email'] ?? '' ?>"><br><br>

<input type="password" name="senha" placeholder="Senha"><br><br>

<input type="password" name="confirmar" placeholder="Confirmar Senha"><br><br>

<input type="date" name="data" value="<?= $_POST['data'] ?? '' ?>"><br><br>

<select name="genero">
    <option value="">Selecione</option>
    <option value="M">Masculino</option>
    <option value="F">Feminino</option>
    <option value="O">Outro</option>
</select><br><br>

<button type="submit">Cadastrar</button>

<p style="color:red;"><?= $erro ?></p>

</form>

</body>
</html>