<?php require __DIR__ . '/vendor/autoload.php'; $config = CONFIG; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($config['app_name']) ?> | Home</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header>
  <div class="container">
    <nav>
      <div class="brand"><?= htmlspecialchars($config['app_name']) ?></div>
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="sobre.php">Sobre</a></li>
        <li><a href="servicos.php">Serviços</a></li>
        <li><a href="contato.php">Contato</a></li>
      </ul>
    </nav>
    <section class="hero">
      <h1>Seu mercado local com produtos frescos e atendimento rápido</h1>
      <p>Bem-vindo ao <?= htmlspecialchars($config['app_name']) ?>. Oferecemos alimentos, itens de limpeza e conveniência para o dia a dia com preço justo.</p>
      <a class="btn" href="contato.php">Falar no atendimento</a>
    </section>
  </div>
</header>

<main class="container">
  <h2>Destaques do mercado</h2>
  <div class="card-grid">
    <article class="card"><h3>Padaria fresca</h3><p>Pães e confeitaria preparados diariamente.</p></article>
    <article class="card"><h3>Hortifruti selecionado</h3><p>Frutas e verduras fresquinhas para sua família.</p></article>
    <article class="card"><h3>Ofertas diárias</h3><p>Promoções especiais em mercearia, bebidas e higiene.</p></article>
  </div>
</main>

<footer>
  <div class="container">© <?= date('Y') ?> <?= htmlspecialchars($config['app_name']) ?>. Todos os direitos reservados.</div>
</footer>
</body>
</html>
