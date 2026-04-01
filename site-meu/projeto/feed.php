<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit;
}

if (!isset($_SESSION["posts"])) {
    $_SESSION["posts"] = [];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $texto = trim($_POST["post"]);

    if (!empty($texto)) {
        $_SESSION["posts"][] = [
            "usuario" => $_SESSION["usuario"],
            "texto" => $texto,
            "curtidas" => 0
        ];
    }
}

if (isset($_GET["curtir"])) {
    $i = $_GET["curtir"];
    $_SESSION["posts"][$i]["curtidas"]++;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>PokéSocial</title>
<link rel="stylesheet" href="css/estilo.css">
</head>
<body>

<nav class="menu">
    <img src="img/logo.png" class="logo">
    <button>Início</button>
    <button>Pesquisa</button>
    <button>Nova Postagem</button>
    <button>Perfil</button>
</nav>

<main class="conteudo">

<section class="perfil">
    <img src="img/perfil.png" class="foto-perfil">
    <div>
        <h2><?= $_SESSION["usuario"] ?></h2>
        <span>@usuario</span>
    </div>
    <button class="editar">Editar Perfil</button>
</section>

<section class="postar">
    <form method="POST">
        <input type="text" name="post" placeholder="Qual Pokémon você escolheu hoje?">
        <button type="submit">Postar</button>
    </form>
</section>

<section class="feed">

<?php foreach ($_SESSION["posts"] as $index => $post): ?>

<div class="postagem">
    <img src="img/perfil.png" class="mini-perfil">
    <div>
        <strong><?= $post["usuario"] ?></strong>
        <p><?= $post["texto"] ?></p>

        <div class="acoes">
            ❤️ <?= $post["curtidas"] ?> curtidas
            <a href="?curtir=<?= $index ?>">Curtir</a>
        </div>
    </div>
</div>

<?php endforeach; ?>

</section>

</main>

</body>
</html>