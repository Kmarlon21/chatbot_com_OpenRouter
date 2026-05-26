<?php require __DIR__ . '/vendor/autoload.php'; $config = CONFIG; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($config['app_name']) ?> | Contato</title>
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
  <h1>Contato</h1>
  <div class="contact-grid">
    <section class="panel">
      <h2>Informações</h2>
      <p><strong>Telefone:</strong> (00) 0000-0000</p>
      <p><strong>E-mail:</strong> contato@mercadovida.com.br</p>
      <p><strong>Endereço:</strong> Rua Exemplo, 123 - Centro</p>
      <p><strong>Horário:</strong> Segunda a sábado, das 7h às 22h</p>

      <h3>Dados do visitante (opcional)</h3>
      <input id="visitor_name" type="text" placeholder="Seu nome">
      <br><br>
      <input id="visitor_phone" type="text" placeholder="Seu telefone">
      <br><br>
      <input id="visitor_email" type="email" placeholder="Seu e-mail">
      <br><br>
      <label for="mode"><strong>Modo do chatbot:</strong></label>
      <select id="mode">
        <option value="manual">Manual (respostas prontas)</option>
        <option value="ai">IA (OpenRouter)</option>
      </select>
      <br><br>
      <button class="btn" id="close-chat" type="button">Encerrar conversa</button>
    </section>

    <section class="panel chat-panel">
      <h2>Chatbot</h2>
      <div id="chat-box" class="chat-box"></div>
      <form id="chat-form" class="chat-form">
        <input id="message" type="text" placeholder="Digite sua mensagem..." required>
        <button class="btn" type="submit">Enviar</button>
      </form>
    </section>
  </div>
</main>

<footer>
  <div class="container">© <?= date('Y') ?> <?= htmlspecialchars($config['app_name']) ?>. Todos os direitos reservados.</div>
</footer>

<script src="assets/js/chatbot.js"></script>
</body>
</html>
