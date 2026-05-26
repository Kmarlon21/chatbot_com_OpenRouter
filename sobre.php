<?php require __DIR__ . '/vendor/autoload.php'; $config = CONFIG; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($config['app_name']) ?> | Sobre</title>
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
  </div>
</header>

<main class="container">
  <h1>Quem Somos</h1>
  <p>O <?= htmlspecialchars($config['app_name']) ?> nasceu para transformar a experiência de compra do bairro. Reunimos itens frescos, mercearia completa e atendimento ágil em um ambiente acolhedor e seguro.</p>
  <p>Queremos ser o mercado da sua família, com seleção de produtos de qualidade, promoções semanais e opções que facilitam o dia a dia. Valorizamos o relacionamento com clientes locais e o compromisso com a comunidade.</p>

  <div class="card-grid">
    <article class="card"><h3>Missão</h3><p>Atender nossa região com produtos frescos, serviços práticos e preços justos, sempre com carinho e responsabilidade.</p></article>
    <article class="card"><h3>Visão</h3><p>Ser o mercado preferido na região, reconhecido pela variedade, conveniência e experiência positiva de compra.</p></article>
    <article class="card"><h3>Valores</h3><p>Transparência, respeito, variedade, sustentabilidade e atenção às necessidades de cada cliente.</p></article>
    <article class="card"><h3>Compromisso Local</h3><p>Priorizamos pequenos produtores, damos preferência a fornecedores da região e buscamos reduzir o desperdício todos os dias.</p></article>
  </div>
</main>

<footer>
  <div class="container">© <?= date('Y') ?> <?= htmlspecialchars($config['app_name']) ?>. Todos os direitos reservados.</div>
</footer>
</body>
</html>
