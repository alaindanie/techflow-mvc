// Events fetcher, modal/AJAX helpers and stats updater
// fetchEventCounts: polls server and updates .event-count elements
async function fetchEventCounts(){
  try{
    const res = await fetch('event_counts.php');
    if(!res.ok) return;
    const data = await res.json();
    document.querySelectorAll('.event-card').forEach(card=>{
      const id = card.getAttribute('data-event-id');
      if(!id) return;
      const cnt = data[id] !== undefined ? data[id] : 0;
      const el = card.querySelector('.event-count');
      if(el) el.textContent = cnt + (cnt>1 ? ' inscrits' : ' inscrit');
    });
  }catch(e){/* ignore */}
}
fetchEventCounts();
setInterval(fetchEventCounts, 10000);

// Update hero stats
function updateStats(){
  const statsValue = document.querySelector('.hero-stat-value');
  if(statsValue){
    let currentValue = parseInt(statsValue.textContent.replace(/,/g,'')) || 2847;
    setInterval(()=>{ currentValue += Math.floor(Math.random()*3); statsValue.textContent = currentValue.toLocaleString(); }, 10000);
  }
}
updateStats();

// Modal/AJAX helpers (used by events list)
function createModal(){
  if(document.getElementById('ajaxModal')) return document.getElementById('ajaxModal');
  const modal = document.createElement('div');
  modal.id = 'ajaxModal';
  Object.assign(modal.style,{position:'fixed',top:0,left:0,width:'100vw',height:'100vh',background:'rgba(0,0,0,0.5)',display:'flex',alignItems:'center',justifyContent:'center',zIndex:99999});
  modal.innerHTML = '<div id="ajaxModalCard" style="background:#0f172a;color:#e2e8f0;border-radius:12px;max-width:640px;width:94%;max-height:85vh;overflow:auto;padding:18px;position:relative;box-shadow:0 30px 60px rgba(2,6,23,0.6)"><button id="ajaxModalClose" style="position:absolute;right:12px;top:12px;border:0;background:transparent;font-size:20px;cursor:pointer;color:#94a3b8">&times;</button><div id="ajaxModalContent" style="margin:0 auto;max-width:560px;"></div></div>';
  document.body.appendChild(modal);
  modal.querySelector('#ajaxModalClose').addEventListener('click', closeModal);
  modal.addEventListener('click', function(e){ if(e.target===modal) closeModal(); });
  return modal;
}
function closeModal(){ const m=document.getElementById('ajaxModal'); if(m) m.remove(); }
async function openModalWithUrl(url){
  try{
    const modal = createModal();
    const contentEl = modal.querySelector('#ajaxModalContent');
    contentEl.innerHTML = '<div style="padding:40px;text-align:center;color:#cbd5e1">Chargement…</div>';
    const res = await fetch(url, { headers: {'X-Requested-With':'XMLHttpRequest'} });
    const txt = await res.text();
    const parser = new DOMParser();
    const doc = parser.parseFromString(txt, 'text/html');
    const preferred = doc.querySelector('.form-card') || doc.querySelector('.card') || doc.body || doc;
    contentEl.innerHTML = preferred.innerHTML || txt;
    (function(){
      const styleId = 'ajaxModalFormStyles';
      if(!document.getElementById(styleId)){
        const s = document.createElement('style'); s.id = styleId;
        s.textContent = `#ajaxModalCard { border-radius:12px; } #ajaxModalContent, #ajaxModalCard .form-card { color: #e2e8f0; } #ajaxModalContent { margin: 0 auto; padding: 6px 2px; } #ajaxModalContent .form-table, #ajaxModalContent form { width:100%; max-width:560px; margin:0 auto; } #ajaxModalContent .form-row, #ajaxModalContent .form-table tr { display:block; margin-bottom:10px; } #ajaxModalContent label { color:#cbd5e1; display:block; margin-bottom:6px; font-weight:600; font-size:0.95rem } #ajaxModalContent input, #ajaxModalContent textarea, #ajaxModalContent select { width:100% !important; box-sizing:border-box; padding:8px 10px; border-radius:8px; border:1px solid rgba(255,255,255,0.06); background:transparent; color:#e2e8f0; font-size:0.95rem }`;
        document.head.appendChild(s);
      }
    })();
    Array.from(doc.querySelectorAll('script')).forEach(s=>{ const ns=document.createElement('script'); if(s.src){ ns.src=s.src; ns.async=false } ns.textContent=s.textContent; contentEl.appendChild(ns); });
    contentEl.querySelectorAll('form').forEach(f=>{
      f.addEventListener('submit', async function(ev){
        ev.preventDefault(); const btn=f.querySelector('button[type=submit]'); if(btn) btn.disabled=true; const fd=new FormData(f); const action=f.getAttribute('action')||url;
        try{ const r=await fetch(action,{method:f.getAttribute('method')||'POST',body:fd,headers:{'X-Requested-With':'XMLHttpRequest'}}); const j=await r.json().catch(()=>null);
          if(r.ok && j && j.success){ if(j.id){ const row=document.querySelector('tr[data-event-id="'+j.id+'"]'); if(row && j.updated){ if(j.updated.title) row.querySelectorAll('td')[0].textContent=j.updated.title; if(j.updated.location) row.querySelectorAll('td')[1].textContent=j.updated.location; if(j.updated.event_date) row.querySelectorAll('td')[2].textContent=j.updated.event_date } if(j.deleted){ const row2=document.querySelector('tr[data-event-id="'+j.id+'"]'); if(row2) row2.remove(); } } closeModal(); }
          else { const err = j && j.errors ? (Array.isArray(j.errors)? j.errors.join('\n') : JSON.stringify(j.errors)) : 'Erreur lors de l\'envoi'; let top=f.querySelector('.form-error'); if(!top){ top=document.createElement('div'); top.className='form-error'; top.style.color='#fecaca'; top.style.marginBottom='10px'; f.insertAdjacentElement('afterbegin', top); } top.textContent = err; }
        }catch(er){ alert('Erreur réseau: '+(er.message||er)); } finally{ if(btn) btn.disabled=false }
      });
    });
  }catch(err){ closeModal(); alert('Impossible de charger : '+(err.message||err)); }
}

// Intercept edit/delete links
document.addEventListener('click', function(e){
  const a = e.target.closest && e.target.closest('a.btn-edit, a.btn-delete');
  if(!a) return; const href = a.getAttribute('href') || a.dataset.href; if(!href) return; e.preventDefault(); openModalWithUrl(href);
});
