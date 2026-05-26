<?php require __DIR__ . '/vendor/autoload.php'; $config = CONFIG; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($config['app_name']) ?> | Serviços</title>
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
  <h1>Nossos Serviços</h1>
  <p>No <?= htmlspecialchars($config['app_name']) ?> você encontra mais do que produtos — encontra soluções para todas as compras do dia a dia. Conheça as nossas áreas de atendimento e facilidades.</p>

  <div class="card-grid">
    <article class="card"><h3>Padaria e confeitaria</h3><p>Pães artesanais, bolos caseiros, doces e snacks prontos para levar. Tudo preparado com ingredientes selecionados todas as manhãs.</p></article>
    <article class="card"><h3>Hortifruti e frescos</h3><p>Frutas, verduras e legumes fresquinhos com reposição diária. Selecionamos os melhores itens para oferecer qualidade e sabor.</p></article>
    <article class="card"><h3>Mercearia completa</h3><p>Arroz, feijão, massas, enlatados e produtos de limpeza. Uma seção versátil para abastecer sua despensa com praticidade.</p></article>
    <article class="card"><h3>Bebidas e frios</h3><p>Refrigerantes, sucos, cervejas, frios e laticínios. Produtos refrigerados e congelados organizados para sua conveniência.</p></article>
    <article class="card"><h3>Entrega e retirada</h3><p>Pedido rápido via WhatsApp ou telefone, com retirada prática na loja e opções de entrega na região atendida.</p></article>
    <article class="card"><h3>Promoções semanais</h3><p>Ofertas especiais em alimentos, bebidas e higiene. Consulte nossas promoções atualizadas para economizar ainda mais.</p></article>
  </div>
</main>

<footer>
  <div class="container">© <?= date('Y') ?> <?= htmlspecialchars($config['app_name']) ?>. Todos os direitos reservados.</div>
</footer>
</body>
</html>
