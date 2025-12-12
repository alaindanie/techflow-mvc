<!-- Nouveau Chatbot Client TechFlow -->
<button id="chatbotToggle" style="position:fixed;bottom:2rem;right:2rem;z-index:1000;background:linear-gradient(90deg,#f43f5e,#f59e0b);color:#fff;border:none;border-radius:50%;width:56px;height:56px;font-size:2rem;box-shadow:0 4px 16px rgba(244,63,94,0.18);cursor:pointer;">💬</button>
<div id="chatbotBox" style="display:none;position:fixed;bottom:5.5rem;right:2rem;width:350px;max-width:95vw;height:480px;z-index:1001;background:#fff;border-radius:1.2rem;box-shadow:0 8px 32px rgba(244,63,94,0.18);overflow:hidden;flex-direction:column;">
  <div style="background:linear-gradient(90deg,#f43f5e,#f59e0b);color:#fff;padding:1rem 1.2rem;display:flex;align-items:center;justify-content:space-between;">
    <span style="font-weight:700;font-size:1.1rem;">Assistant TechFlow</span>
    <button id="chatbotClose" style="background:none;border:none;color:#fff;font-size:1.3rem;cursor:pointer;">×</button>
  </div>
  <div id="chatbotMessages" style="flex:1;padding:1rem;overflow-y:auto;background:#f8fafc;font-size:0.98rem;display:flex;flex-direction:column;gap:0.7rem;"></div>
  <form id="chatbotForm" style="display:flex;gap:0.5rem;padding:0.8rem;background:#f1f5f9;">
    <input id="chatbotInput" type="text" placeholder="Posez votre question..." autocomplete="off" style="flex:1;padding:0.7rem 1rem;border-radius:1.2rem;border:1px solid #cbd5e1;font-size:1rem;outline:none;" />
    <button type="submit" style="background:#2563eb;color:#fff;border:none;border-radius:50%;width:44px;height:44px;font-size:1.2rem;cursor:pointer;">➤</button>
  </form>
</div>
<script>
(function(){
  const toggle = document.getElementById('chatbotToggle');
  const box = document.getElementById('chatbotBox');
  const close = document.getElementById('chatbotClose');
  const messages = document.getElementById('chatbotMessages');
  const form = document.getElementById('chatbotForm');
  const input = document.getElementById('chatbotInput');

  // Ouvre automatiquement le chatbot à l'arrivée
  window.addEventListener('DOMContentLoaded', function() {
    box.style.display = 'flex';
    setTimeout(()=>input.focus(), 200);
  });

  const faq = [
    { q: /aide|comment/i, a: "Je peux vous guider pour signaler un problème, consulter les événements, ou contacter le support. Essayez : <button class='cb-action' data-act='problems'>Signaler un problème</button> <button class='cb-action' data-act='events'>Voir les événements</button> <button class='cb-action' data-act='contact'>Contact</button>" },
    { q: /probl[eè]me|signaler/i, a: "Pour signaler un problème, cliquez sur <b>Signaler un problème</b> ou utilisez le bouton ci-dessous.", act: 'problems' },
    { q: /[eé]v[eé]nement|activit/i, a: "Pour voir les événements, cliquez sur <b>Voir les événements</b> ou utilisez le bouton ci-dessous.", act: 'events' },
    { q: /contact|support|aide/i, a: "Pour contacter le support, cliquez sur <b>Contact</b> ou utilisez le bouton ci-dessous.", act: 'contact' },
    { q: /dashboard|tableau/i, a: "Le tableau de bord est accessible via le menu principal si vous êtes connecté." },
    { q: /inscri|compte|connect/i, a: "Pour vous inscrire ou vous connecter, utilisez les boutons en haut à droite du site." },
    { q: /merci|thanks/i, a: "Avec plaisir ! N'hésitez pas si vous avez d'autres questions." },
    { q: /.*/, a: "Je n'ai pas compris. Essayez des mots comme : problème, événement, contact, aide." }
  ];

  function addMsg(text, from='bot'){
    const div = document.createElement('div');
    div.style.alignSelf = from==='user'?'flex-end':'flex-start';
    div.style.background = from==='user'?'#2563eb':'#e0e7ef';
    div.style.color = from==='user'?'#fff':'#222';
    div.style.borderRadius = '1.1rem';
    div.style.padding = '0.7rem 1rem';
    div.style.maxWidth = '85%';
    div.style.marginBottom = '2px';
    div.innerHTML = text;
    messages.appendChild(div);
    messages.scrollTop = messages.scrollHeight;
  }

  function botReply(msg) {
    let found = faq.find(f=>f.q.test(msg));
    addMsg(found.a);
    if(found.act){
      addMsg(`<button class='cb-action' data-act='${found.act}'>${found.act==='problems'?'Signaler un problème':found.act==='events'?'Voir les événements':'Contact'}</button>`);
    }
  }

  // Animation d'ouverture/fermeture et reset du chat à chaque ouverture
  toggle.onclick = ()=> {
    // Réinitialise le contenu du chat à chaque ouverture
    messages.innerHTML = '';
    addMsg("<b>Bienvenue sur l’assistant TechFlow !</b><br>Voici les services disponibles :<br><button class='cb-action' data-act='problems'>Signaler un problème</button> <button class='cb-action' data-act='events'>Voir les événements</button> <button class='cb-action' data-act='contact'>Contact</button>");
    box.style.opacity = 0;
    box.style.display = 'flex';
    setTimeout(()=>{
      box.style.transition = 'opacity 0.25s';
      box.style.opacity = 1;
      input.focus();
    }, 10);
  };
  close.onclick = ()=> {
    box.style.transition = 'opacity 0.25s';
    box.style.opacity = 0;
    setTimeout(()=>{ box.style.display = 'none'; }, 250);
  };
  form.onsubmit = e=>{
    e.preventDefault();
    const val = input.value.trim();
    if(!val) return;
    addMsg(val, 'user');
    botReply(val);
    input.value = '';
  };
  messages.onclick = function(e){
    const btn = e.target.closest('.cb-action');
    if(!btn) return;
    if(btn.dataset.act==='problems') window.location.href='?url=problems/create';
    if(btn.dataset.act==='events') window.location.href='events.php';
    if(btn.dataset.act==='contact') document.getElementById('contact')?.scrollIntoView({behavior:'smooth'});
  };
  // Message d'accueil avec services mis en avant
  addMsg("<b>Bienvenue sur l’assistant TechFlow !</b><br>Voici les services disponibles :<br><button class='cb-action' data-act='problems'>Signaler un problème</button> <button class='cb-action' data-act='events'>Voir les événements</button> <button class='cb-action' data-act='contact'>Contact</button>");
})();
</script><!-- Chatbot partial: app/views/partials/chatbot.php -->
<button class="chatbot-toggle" id="chatbotToggle">💬</button>

<div class="chatbot-container" id="chatbotContainer">
  <div class="chatbot-header">
    <div class="chatbot-avatar">🤖</div>
    <div class="chatbot-info">
      <div class="chatbot-title">Assistant TechFlow</div>
      <div class="chatbot-status">
        <span class="status-dot"></span>
        En ligne
      </div>
    </div>
    <button class="chatbot-close" id="chatbotClose">×</button>
  </div>

  <div class="chatbot-messages" id="chatbotMessages">
    <div class="welcome-message">
      <div class="welcome-icon">👋</div>
      <div class="welcome-title">Bienvenue !</div>
      <div class="welcome-text">Je suis votre assistant virtuel. Comment puis-je vous aider aujourd'hui ?</div>
    </div>
  </div>

  <div class="typing-indicator" id="typingIndicator">
    <div class="message-avatar">🤖</div>
    <div class="typing-dots">
      <span class="typing-dot"></span>
      <span class="typing-dot"></span>
      <span class="typing-dot"></span>
    </div>
  </div>

  <div class="chatbot-input-area">
    <textarea class="chatbot-input" id="chatbotInput" placeholder="Tapez votre message..." rows="1"></textarea>
    <button class="chatbot-send" id="chatbotSend">➤</button>
  </div>
</div>

<style>
/* Copied necessary styles from provided snippet (scoped) */
:root{--blue-950:#020617;--blue-900:#0f172a;--blue-800:#1e293b;--blue-700:#1d4ed8;--blue-600:#2563eb;--blue-500:#3b82f6;--blue-100:#dbeafe;--white:#ffffff;--green-500:#10b981;--orange-500:#f59e0b}
.chatbot-toggle{position:fixed;bottom:2rem;right:2rem;width:60px;height:60px;border-radius:50%;background:linear-gradient(135deg,var(--blue-600),var(--blue-700));color:white;border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:1.8rem;box-shadow:0 8px 24px rgba(37,99,235,0.4);transition:all .3s;z-index:1000;animation:pulse-ring 2s infinite}
.chatbot-toggle:hover{transform:scale(1.1) translateY(-3px);box-shadow:0 12px 32px rgba(37,99,235,0.5)}
.chatbot-toggle.active{background:var(--orange-500)}
@keyframes pulse-ring{0%{box-shadow:0 0 0 0 rgba(37,99,235,0.5)}50%{box-shadow:0 0 0 15px rgba(37,99,235,0)}100%{box-shadow:0 0 0 0 rgba(37,99,235,0)}}
.chatbot-container{position:fixed;bottom:6rem;right:2rem;width:400px;max-width:calc(100vw - 2rem);height:600px;max-height:calc(100vh - 10rem);background:rgba(15,23,42,0.98);border-radius:1.5rem;box-shadow:0 20px 60px rgba(0,0,0,.6);display:none;flex-direction:column;overflow:hidden;z-index:999;border:1px solid rgba(59,130,246,0.3);backdrop-filter:blur(20px);}
.chatbot-container.active{display:flex}
.chatbot-header{background:linear-gradient(135deg,var(--blue-700),var(--blue-600));padding:1.25rem 1.5rem;display:flex;align-items:center;gap:1rem;border-bottom:1px solid rgba(255,255,255,.1);position:relative}
.chatbot-avatar{width:45px;height:45px;border-radius:50%;background:white;display:flex;align-items:center;justify-content:center;font-size:1.5rem;box-shadow:0 4px 12px rgba(0,0,0,.2);position:relative}
.chatbot-info{flex:1}
.chatbot-title{font-size:1.1rem;font-weight:700;margin-bottom:.2rem}
.chatbot-status{font-size:.85rem;opacity:.9;display:flex;align-items:center;gap:.5rem}
.status-dot{width:8px;height:8px;background:var(--green-500);border-radius:50%;animation:blink 2s infinite}
@keyframes blink{0%,100%{opacity:1}50%{opacity:.3}}
.chatbot-close{background:rgba(255,255,255,.1);border:none;color:white;width:32px;height:32px;border-radius:50%;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all .2s;font-size:1.2rem}
.chatbot-messages{flex:1;padding:1.5rem;overflow-y:auto;display:flex;flex-direction:column;gap:1rem;background:linear-gradient(180deg,rgba(15,23,42,.5),rgba(30,41,59,.3))}
.chatbot-input-area{padding:1.25rem;background:rgba(15,23,42,.8);border-top:1px solid rgba(255,255,255,.1);display:flex;gap:.75rem;align-items:flex-end}
.chatbot-input{flex:1;padding:.875rem 1.125rem;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.15);border-radius:1.25rem;color:white;font-size:.95rem;resize:none;max-height:120px}
.chatbot-send{width:45px;height:45px;border-radius:50%;background:linear-gradient(135deg,var(--blue-600),var(--blue-700));border:none;color:white;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:1.2rem}
.typing-indicator{display:none}
.typing-indicator.active{display:flex}
.message{display:flex;gap:.75rem}
.message.user{flex-direction:row-reverse}
.message-avatar{width:35px;height:35px;border-radius:50%;background:linear-gradient(135deg,var(--blue-600),var(--blue-500));display:flex;align-items:center;justify-content:center;font-size:1rem}
.message.user .message-avatar{background:linear-gradient(135deg,var(--green-500),#059669)}
.message-content{max-width:75%}
.message-bubble{padding:.875rem 1.125rem;border-radius:1.125rem;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.1);line-height:1.5;font-size:.95rem}
.message.user .message-bubble{background:linear-gradient(135deg,var(--blue-600),var(--blue-700));border-color:transparent}
.message-time{font-size:.75rem;color:rgba(255,255,255,.5);margin-top:.5rem;padding:0 .5rem}
.welcome-message{text-align:center;padding:2rem 1rem;opacity:.8}
.welcome-icon{font-size:3rem;margin-bottom:1rem}
.welcome-title{font-size:1.3rem;font-weight:700;margin-bottom:.5rem}
.welcome-text{font-size:.9rem;color:rgba(255,255,255,.7);line-height:1.6}
</style>

<script>
(function(){
  const API = 'chatbot_api.php';
  const toggle = document.getElementById('chatbotToggle');
  const container = document.getElementById('chatbotContainer');
  const closeBtn = document.getElementById('chatbotClose');
  const messagesArea = document.getElementById('chatbotMessages');
  const input = document.getElementById('chatbotInput');
  const sendBtn = document.getElementById('chatbotSend');
  const typingIndicator = document.getElementById('typingIndicator');

  toggle.addEventListener('click', () => {
    container.classList.toggle('active');
    toggle.classList.toggle('active');
    if (container.classList.contains('active')) input.focus();
  });
  closeBtn.addEventListener('click', () => { container.classList.remove('active'); toggle.classList.remove('active'); });
  input.addEventListener('input', function(){ this.style.height='auto'; this.style.height = Math.min(this.scrollHeight,120)+'px'; });
  input.addEventListener('keydown',(e)=>{ if(e.key==='Enter' && !e.shiftKey){ e.preventDefault(); sendMessage(); } });
  sendBtn.addEventListener('click', sendMessage);

  function getCurrentTime(){ const now=new Date(); return now.toLocaleTimeString('fr-FR',{hour:'2-digit',minute:'2-digit'}); }

  function createMessageElement(text,isUser=false){
    const messageDiv=document.createElement('div');
    messageDiv.className = 'message ' + (isUser? 'user':'bot');
    const avatar=document.createElement('div'); avatar.className='message-avatar'; avatar.textContent = isUser? '👤':'🤖';
    const contentDiv=document.createElement('div'); contentDiv.className='message-content';
    const bubble=document.createElement('div'); bubble.className='message-bubble'; bubble.textContent=text;
    const time=document.createElement('div'); time.className='message-time'; time.textContent=getCurrentTime();
    contentDiv.appendChild(bubble); contentDiv.appendChild(time);
    messageDiv.appendChild(avatar); messageDiv.appendChild(contentDiv);
    return { el: messageDiv, contentDiv };
  }

  function addMessage(text,isUser=false,showQuick=false, saveToServer=false){
    const { el, contentDiv } = createMessageElement(text,isUser);
    if(showQuick && !isUser){
      const quick=document.createElement('div'); quick.className='quick-replies';
      ['Signaler un problème','Voir les événements','Contacter le support'].forEach(r=>{
        const b=document.createElement('button'); b.className='quick-reply'; b.textContent=r; b.setAttribute('data-quick', r);
        quick.appendChild(b);
      });
      contentDiv.appendChild(quick);
    }
    const welcome = messagesArea.querySelector('.welcome-message'); if(welcome) welcome.remove();
    messagesArea.appendChild(el); messagesArea.scrollTop = messagesArea.scrollHeight;
    if(saveToServer){
      saveMessage(text, isUser ? 'user' : 'bot');
    }
  }

  function saveMessage(message, sender){
    fetch(API, {
      method: 'POST',
      headers: {'Content-Type':'application/json'},
      body: JSON.stringify({ action: 'save', sender: sender, message: message })
    }).catch(()=>{});
  }

  function showTyping(){ if(typingIndicator) typingIndicator.classList.add('active'); messagesArea.scrollTop = messagesArea.scrollHeight; }
  function hideTyping(){ if(typingIndicator) typingIndicator.classList.remove('active'); }

  const botResponses = {
    'bonjour':'Bonjour ! Comment puis-je vous aider aujourd\'hui ?',
    'salut':'Salut ! Que puis-je faire pour vous ?',
    'aide':'Je peux vous aider à signaler un problème, consulter les événements ou vous mettre en contact avec le support.',
    'problème':'Pour signaler un problème, je peux vous rediriger vers le formulaire. Voulez-vous y aller ?',
    'événement':'Vous pouvez consulter tous nos événements sur la page événements. Souhaitez-vous que je vous y redirige ?',
    'contact':'Vous pouvez nous contacter via le formulaire de contact ou par email à contact@techflow.com',
    'merci':'Avec plaisir ! N\'hésitez pas si vous avez d\'autres questions.',
    'au revoir':'Au revoir ! À bientôt sur TechFlow. 👋',
    'default':'Je comprends votre question. Un conseiller peut vous aider davantage. Souhaitez-vous contacter notre support ?'
  };

  function getBotResponse(userMessage){ const msg=userMessage.toLowerCase(); for(const [key,response] of Object.entries(botResponses)){ if(msg.includes(key)) return response; } return botResponses.default; }

  function performQuickAction(label){
    if(!label) return;
    if(label === 'Signaler un problème'){
      window.location.href = '?url=problems/create';
      return;
    }
    if(label === 'Voir les événements'){
      window.location.href = 'events.php';
      return;
    }
    if(label === 'Contacter le support'){
      const anchor = document.getElementById('contact');
      if(anchor){ anchor.scrollIntoView({behavior:'smooth'}); }
      else { window.location.href = '?url=home#contact'; }
      return;
    }
    input.value = label; sendMessage();
  }

  messagesArea.addEventListener('click', function(e){
    const btn = e.target.closest('.quick-reply');
    if(!btn) return;
    const label = btn.getAttribute('data-quick') || btn.textContent;
    addMessage(label, true, false, true);
    performQuickAction(label);
  });

  function sendMessage(){
    const text=input.value.trim(); if(!text) return; addMessage(text,true,false,true); input.value=''; input.style.height='auto'; showTyping();
    setTimeout(()=>{
      hideTyping();
      const response=getBotResponse(text);
      const showQuick = response===botResponses.default || text.toLowerCase().includes('aide') || text.toLowerCase().includes('bonjour');
      addMessage(response,false,showQuick,true);
    }, 700 + Math.random()*800);
  }

  async function loadHistory(){
    try{
      const res = await fetch(API + '?action=get_history');
      const json = await res.json();
      if(json.success && Array.isArray(json.history)){
        json.history.forEach(entry => {
          addMessage(entry.message, entry.sender === 'user', false, false);
        });
      }
      if(!messagesArea.querySelector('.message')){
        setTimeout(()=> addMessage('Bonjour ! Je suis là pour vous aider. Posez-moi vos questions ! 😊', false, true, true), 400);
      }
    }catch(err){
      setTimeout(()=> addMessage('Bonjour ! Je suis là pour vous aider. Posez-moi vos questions ! 😊', false, true, false), 400);
    }
  }

  loadHistory();

})();
</script>
