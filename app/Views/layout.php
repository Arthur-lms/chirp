<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Chirp</title>
  <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<header>
  <a class="brand" href="/">Chirp</a>
  <?php if ($u = $_SESSION['user'] ?? null): ?>
  <nav>
    <a href="/">Início</a>
    <a href="/people">Pessoas</a>
    <a href="/u/<?= e($u['username']) ?>">Perfil</a>
    <form method="post" action="/logout"><?= csrf_field() ?><button class="link">Sair</button></form>
  </nav>
  <?php endif ?>
</header>
<main>
  <?php foreach ($_SESSION['flash'] ?? [] as [$type, $msg]): ?>
    <p class="flash <?= e($type) ?>"><?= e($msg) ?></p>
  <?php endforeach; unset($_SESSION['flash']); ?>
  <?= $content ?>
</main>
</body>
</html>
