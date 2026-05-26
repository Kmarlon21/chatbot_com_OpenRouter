/*
  chatbot.js
  ------------------------------------------------------------------
  Arquivo responsável pelo comportamento do chat na página de contato.

  O que este script faz:
  1) Lê a conversa atual salva no navegador (localStorage)
  2) Mostra mensagens na tela
  3) Envia mensagens do usuário para o PHP (backend)
  4) Recebe resposta do bot/IA e exibe no chat
  5) Permite encerrar a conversa
*/

console.log('Chatbot script carregado.'); // Log para confirmar que o script foi incluído

// Recupera do navegador o ID da conversa atual (se existir).
// Se não existir, começa com 0 (sem conversa ativa).
let conversationId = Number(localStorage.getItem('conversation_id') || 0);

// Captura elementos HTML que vamos usar no JavaScript.
const chatBox = document.getElementById('chat-box');
const chatForm = document.getElementById('chat-form');
const messageInput = document.getElementById('message');
const modeSelect = document.getElementById('mode');
const closeBtn = document.getElementById('close-chat');

/**
 * Mostra uma mensagem no chat.
 * @param {string} sender - Quem enviou: user, bot ou ai
 * @param {string} text - Texto da mensagem
 */
function addMessage(sender, text) {
  // Cria um bloco de mensagem na tela
  const div = document.createElement('div');

  // Define classes CSS para estilizar a mensagem
  // Exemplo: "message user" ou "message bot"
  div.className = `message ${sender}`;

  // textContent evita interpretação de HTML e aumenta segurança
  div.textContent = text;

  // Insere a mensagem no final da caixa do chat
  chatBox.appendChild(div);

  // Faz a rolagem automática para sempre mostrar a última mensagem
  chatBox.scrollTop = chatBox.scrollHeight;
}

/**
 * Carrega o histórico da conversa no banco.
 * Esse histórico é buscado no backend e desenhado novamente no chat.
 */
async function loadHistory() {
  // Se não há conversa ativa, não há histórico para carregar
  if (!conversationId) return;

  try {
    // Chamada ao endpoint que retorna mensagens da conversa
    const response = await fetch(`backend/get_messages.php?conversation_id=${conversationId}`);
    const data = await response.json();

    // Limpa a área atual antes de desenhar o histórico
    chatBox.innerHTML = '';

    // Adiciona cada mensagem retornada pelo backend
    data.messages.forEach((msg) => addMessage(msg.sender, msg.message));
  } catch (error) {
    // Caso aconteça falha de rede/servidor
    addMessage('bot', 'Não foi possível carregar o histórico.');
  }
}

/*
  Escuta o envio do formulário do chat.
  Esse é o fluxo principal quando o usuário escreve uma mensagem.
*/
chatForm?.addEventListener('submit', async (event) => {
  // Evita recarregar a página ao enviar o formulário
  event.preventDefault();

  // Captura e limpa espaços extras do texto digitado
  const message = messageInput.value.trim();

  // Não envia mensagem vazia
  if (!message) return;

  // Mostra a mensagem do usuário imediatamente (feedback rápido)
  addMessage('user', message);

  // Limpa o campo de digitação
  messageInput.value = '';

  /*
    Monta o objeto que será enviado ao PHP.
    Esse objeto contém:
    - mensagem
    - modo do chatbot (manual/ai)
    - id da conversa (se já existir)
    - dados opcionais do visitante
  */
  const payload = {
    message,
    mode: modeSelect.value,
    conversation_id: conversationId,
    visitor_name: document.getElementById('visitor_name').value,
    visitor_phone: document.getElementById('visitor_phone').value,
    visitor_email: document.getElementById('visitor_email').value,
  };

  try {
    // Envia a mensagem para o backend processar e gerar resposta
    const response = await fetch('backend/chatbot_response.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload),
    });

    // Converte a resposta do servidor para objeto JS
    const data = await response.json();

    // Se o backend retornar erro de validação, exibe no chat
    if (data.error) {
      addMessage('bot', data.error);
      return;
    }

    // Salva/consolida o ID da conversa retornado pelo backend
    conversationId = data.conversation_id;

    // Guarda no localStorage para manter histórico entre recarregamentos
    localStorage.setItem('conversation_id', String(conversationId));

    // Exibe a resposta do bot ou IA
    addMessage(data.reply_sender, data.reply);
  } catch (error) {
    // Erro de comunicação com o backend
    addMessage('bot', 'Erro de conexão com o servidor.');
  }
});

/*
  Botão para encerrar conversa:
  - Atualiza status no backend
  - Limpa conversationId local
*/
closeBtn?.addEventListener('click', async () => {
  // Se não existe conversa ativa, não há o que encerrar
  if (!conversationId) return;

  try {
    // Informa ao backend que a conversa foi encerrada
    await fetch('backend/close_conversation.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ conversation_id: conversationId }),
    });

    // Feedback visual para o usuário
    addMessage('bot', 'Conversa encerrada. Quando quiser, envie uma nova mensagem.');

    // Remove o vínculo da conversa atual no navegador
    localStorage.removeItem('conversation_id');
    conversationId = 0;
  } catch (error) {
    addMessage('bot', 'Não foi possível encerrar a conversa.');
  }
});

/*
  Inicialização do chat:
  1) Mostra saudação inicial
  2) Tenta carregar histórico (se existir conversation_id salvo)
*/
if (chatBox) {
  addMessage('bot', 'Olá! Seja bem-vindo(a). Como posso ajudar você hoje?');
  loadHistory();
}
