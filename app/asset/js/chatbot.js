// Chatbot interactions (extracted)
document.addEventListener('DOMContentLoaded', () => {
  const toggleBtn = document.getElementById('chatbot-toggle');
  const closeBtn = document.getElementById('chatbot-close');
  const chatWindow = document.getElementById('chatbot-window');
  const messagesContainer = document.getElementById('chatbot-messages');
  const userInput = document.getElementById('user-input');
  const sendBtn = document.getElementById('send-btn');

  if (toggleBtn && chatWindow) {
    toggleBtn.addEventListener('click', () => {
      chatWindow.classList.toggle('active');
      if (chatWindow.classList.contains('active') && userInput) userInput.focus();
    });
  }
  if (closeBtn && chatWindow) {
    closeBtn.addEventListener('click', () => chatWindow.classList.remove('active'));
  }

  if (messagesContainer) {
    messagesContainer.addEventListener('click', function(e) {
      const btn = e.target.closest('.cb-action');
      if (!btn) return;
      const act = btn.dataset.act;
      if (act === 'signale') {
        const section = document.getElementById('signaler');
        if (section) section.scrollIntoView({ behavior: 'smooth', block: 'start' });
        else window.location.href = '#signaler';
      } else if (act === 'ajouter') {
        window.location.href = '?url=participant form';
      } else if (act === 'liste-participants') {
        window.location.href = '?url=participants';
      } else if (act === 'liste-evenements') {
        window.location.href = '?url=events';
      }
    });
  }

  function addMessage(text, sender, temporary = false) {
    if (!messagesContainer) return;
    const msgDiv = document.createElement('div');
    msgDiv.classList.add('message', sender);
    if (temporary) msgDiv.dataset.temporary = 'true';
    msgDiv.textContent = text;
    messagesContainer.appendChild(msgDiv);
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
  }

  function generateAIResponse(question) {
    const lower = question.toLowerCase();
    if (lower.includes('bonjour') || lower.includes('salut') || lower.includes('hello')) return "Salut ! Comment puis-je vous aider aujourd’hui ?";
    if (lower.includes('nom') || lower.includes("t’appelles")) return "Je suis votre assistant IA, conçu pour répondre à toutes vos questions !";
    if (lower.includes('heure') || lower.includes('date')) return "Je ne peux pas accéder à l’heure exacte, mais votre navigateur l’affiche en haut à droite 😉.";
    if (lower.includes('météo')) return "Je ne peux pas récupérer la météo en temps réel, mais vous pouvez consulter Météo-France ou Google Météo !";
    if (lower.includes('merci')) return "Avec plaisir ! N’hésitez pas si vous avez d’autres questions.";
    if (lower.includes('aide')) return "Voici des actions rapides:\n   - Ajouter un participant\n  - Liste des participants\n  - Liste des événements";

    const calcCmd = question.match(/(?:^|\s)(?:calc|calculate|calculer|calcule|calculez|=)\s*(.+)$/i);
    let expr = null;
    if (calcCmd && calcCmd[1]) expr = calcCmd[1].trim();
    else if (/^[\s0-9+\-*/().,]+$/.test(question)) expr = question.trim();
    if (expr) {
      expr = expr.replace(/,/g, '.');
      if (!/^[0-9+\-*/().\s]+$/.test(expr)) return "Désolé — expression invalide pour le calcul.";
      try { const val = Function('"use strict";return (' + expr + ')')(); if (typeof val === 'number' && isFinite(val)) return `Résultat: ${val}`; return "Impossible de calculer cette expression."; } catch (e) { return "Erreur lors du calcul de l'expression."; }
    }
    const generic = ["C’est une excellente question ! Voici ce que je peux vous dire à ce sujet…","D’après mes connaissances, voici une réponse complète :","Je comprends votre curiosité. Voici une explication claire :","Voici une réponse basée sur les meilleures sources disponibles :"];
    return generic[Math.floor(Math.random()*generic.length)] + " Votre question semble importante, et je ferai de mon mieux pour y répondre avec précision. Si vous avez besoin de détails supplémentaires, n’hésitez pas à demander !";
  }

  function sendMessage() {
    if (!userInput || !messagesContainer) return;
    const text = userInput.value.trim(); if (!text) return; addMessage(text, 'user'); userInput.value = '';
    if (/signaler( un)? probl[eè]me/i.test(text)) {
      const section = document.getElementById('signaler'); if (section) setTimeout(()=>section.scrollIntoView({behavior:'smooth',block:'start'}),400); else window.location.href='#signaler';
    }
    addMessage('Réfléchissement...', 'bot', true);
    const loadingEl = messagesContainer.lastElementChild;
    setTimeout(()=>{ if (loadingEl && loadingEl.remove) loadingEl.remove(); const response = generateAIResponse(text); addMessage(response,'bot'); messagesContainer.scrollTop = messagesContainer.scrollHeight; }, 1200);
  }

  try { window.chatbotSendMessage = sendMessage; } catch(e) {}
  if (sendBtn) {
    sendBtn.addEventListener('click', sendMessage);
    sendBtn.addEventListener('pointerdown', sendMessage);
    sendBtn.addEventListener('touchstart', sendMessage, { passive: true });
    sendBtn.setAttribute('onclick', 'if(window.chatbotSendMessage) window.chatbotSendMessage();');
  }
  if (userInput) userInput.addEventListener('keypress', (e)=>{ if (e.key === 'Enter') sendMessage(); });
});
