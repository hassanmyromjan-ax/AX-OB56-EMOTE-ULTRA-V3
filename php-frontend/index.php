<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<title>AX EMOTE SERVER</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700;800;900&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{background:#070810;color:#f1f5f9;font-family:'Plus Jakarta Sans',system-ui,sans-serif;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:18px}
::-webkit-scrollbar{width:6px}::-webkit-scrollbar-thumb{background:#1e293b;border-radius:99px}
.wrap{width:100%;max-width:460px}
.task-row{display:grid;grid-template-columns:repeat(3,1fr);gap:9px;margin-bottom:14px}
.task-row:empty{display:none}
.task-btn{display:flex;flex-direction:column;align-items:center;gap:7px;min-height:64px;justify-content:center;background:#0d101f;border:1px solid rgba(255,255,255,.13);border-radius:16px;color:#e2e8f0;text-decoration:none;font-family:'Orbitron';font-size:9px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;text-align:center;padding:10px 6px}
.task-btn:hover{border-color:rgba(139,92,246,.6)}
.task-btn i{font-size:19px;color:#22d3ee}
.card{background:#0d101f;border:1px solid rgba(255,255,255,.1);border-radius:24px;padding:26px 22px;box-shadow:0 30px 60px rgba(0,0,0,.5)}
.icon{width:58px;height:58px;margin:0 auto;border-radius:17px;background:rgba(139,92,246,.15);border:1px solid rgba(139,92,246,.35);display:flex;align-items:center;justify-content:center;color:#fbbf24;font-size:25px}
.card h1{text-align:center;font-family:'Orbitron';font-size:23px;font-weight:900;letter-spacing:.05em;text-transform:uppercase;margin-top:15px}
.card .sub{text-align:center;font-family:'Orbitron';font-size:10px;font-weight:800;letter-spacing:.16em;color:#c4b5fd;text-transform:uppercase;margin-top:6px}
label{display:block;font-family:'Orbitron';font-size:10px;font-weight:800;letter-spacing:.16em;color:#cbd5e1;text-transform:uppercase;margin:20px 0 8px}
.key-wrap{position:relative}
.key-wrap i{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#64748b}
.key-wrap input{width:100%;min-height:52px;background:#080a14;border:1px solid rgba(255,255,255,.15);border-radius:14px;color:#fff;padding:0 44px 0 42px;font-size:16px;font-weight:800;letter-spacing:.06em;outline:none;text-transform:uppercase;font-family:'JetBrains Mono',monospace}
.key-wrap input:focus{border-color:#8b5cf6}
.eye{position:absolute;right:8px;top:50%;transform:translateY(-50%);width:36px;height:36px;border:none;border-radius:10px;background:transparent;color:#94a3b8;cursor:pointer;font-size:16px}
.err{display:none;margin-top:14px;background:rgba(244,63,94,.13);border:1px solid rgba(244,63,94,.4);color:#fda4af;border-radius:12px;padding:12px;font-size:13px;font-weight:700;text-align:center}
.err.on{display:block}
.btn{width:100%;min-height:52px;border:none;border-radius:14px;background:linear-gradient(90deg,#8b5cf6,#6366f1);color:#fff;font-family:'Orbitron';font-size:13px;font-weight:900;letter-spacing:.14em;text-transform:uppercase;cursor:pointer;margin-top:16px;box-shadow:0 12px 26px rgba(139,92,246,.28)}
.btn:hover{filter:brightness(1.15)}.btn:disabled{opacity:.6}
.btn.getkey{background:#13172b;border:1px solid rgba(139,92,246,.45);color:#ddd6fe;box-shadow:none;margin-top:10px}
.hint{text-align:center;color:#64748b;font-size:11px;margin-top:13px;line-height:1.6}
.socials{display:flex;flex-wrap:wrap;gap:8px;justify-content:center;margin-top:18px}
.socials a{font-family:'Orbitron';font-size:9px;font-weight:800;letter-spacing:.1em;text-transform:uppercase;color:#cbd5e1;text-decoration:none;border:1px solid rgba(255,255,255,.14);background:#0d101f;border-radius:99px;padding:8px 13px}
.socials a:hover{border-color:#8b5cf6;color:#fff}
.foot{text-align:center;font-family:'Orbitron';font-size:9px;letter-spacing:.18em;color:#475569;margin-top:16px;text-transform:uppercase}
</style>
<?php require __DIR__ . '/config.php'; ?>
<script>window.AX_BACKEND_URL=<?php echo json_encode(rtrim($AX_API_BASE,'/')); ?>;</script>
</head>
<body>
<div class="wrap">
  <!-- উপরের ৩টি Task বাটন (Admin Panel এর Task লিংক থেকে আসে) -->
  <div class="task-row" id="task-row"></div>

  <div class="card">
    <div class="icon"><i class="fas fa-key"></i></div>
    <h1>AX EMOTE SERVER</h1>
    <div class="sub">Enter your access key to continue</div>

    <label for="key-input">Access Key</label>
    <div class="key-wrap">
      <i class="fas fa-key"></i>
      <input id="key-input" type="password" placeholder="AX-XXXXXX-XXXXXX" autocomplete="off" spellcheck="false">
      <button type="button" class="eye" id="eye-btn" aria-label="Show key"><i class="fas fa-eye"></i></button>
    </div>
    <div class="err" id="error-box"></div>

    <button type="button" class="btn" id="login-btn"><i class="fas fa-right-to-bracket"></i> LOGIN</button>
    <button type="button" class="btn getkey" id="getkey-btn"><i class="fas fa-gift"></i> GET KEY</button>
  </div>

  <div class="socials" id="socials"></div>
  <div class="foot">POWERED BY AX EMOTE SERVER</div>
</div>

<script>
const $ = id => document.getElementById(id);
let SETTINGS = {};
function esc(s){return String(s==null?'':s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));}
function taskIcon(name){
  name=(name||'').toUpperCase();
  if(name.includes('YOUTUBE')) return 'fab fa-youtube';
  if(name.includes('TELEGRAM')) return 'fab fa-telegram';
  if(name.includes('FACEBOOK')) return 'fab fa-facebook';
  if(name.includes('TIKTOK')) return 'fab fa-tiktok';
  if(name.includes('WHATSAPP')) return 'fab fa-whatsapp';
  return 'fas fa-link';
}
// আগেরবার login দেওয়া key box-এ থাকবে (Session শেষ হলেও) — বদলানোও যাবে
try{ const saved=localStorage.getItem('ax_last_key'); if(saved) $('key-input').value=saved; }catch(e){}
// Key Generator থেকে লিংক দিয়ে এলে (key+exp+sig): auto proof login — XHR verify ব্লক হলেও navigation proof-এ লগইন হবে
(async function(){
  const q=new URLSearchParams(location.search);
  const pk=q.get('key'), pexp=q.get('exp'), psig=q.get('sig');
  if(pk && pexp && psig){
    $('key-input').value=pk;
    try{ history.replaceState({},'',location.pathname); }catch(e){}
    try{
      const r=await fetch('api-proxy.php?p=/api/key/login',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({key:pk, proof_expires:Number(pexp), proof_sig:psig})});
      const d=await r.json().catch(()=>({}));
      if(d.ok){ try{ localStorage.setItem('ax_last_key', pk.toUpperCase()); }catch(e){} location.href=window.AX_BACKEND_URL||'/'; }
      else showError(d.error||'Key login ব্যর্থ হয়েছে — আবার চেষ্টা করুন');
    }catch(e){ showError('Server-এ সংযোগ করা যায়নি'); }
  }
})();

fetch('api-proxy.php?p=/api/settings').then(r=>r.json()).then(s=>{
  SETTINGS=s||{};
  const soc=$('socials');
  (s.social_links||[]).forEach(x=>{ if(!x.link) return;
    const a=document.createElement('a'); a.href=x.link; a.target='_blank'; a.rel='noopener';
    a.innerHTML='<i class="'+taskIcon(x.name)+'"></i> '+esc(x.name); soc.appendChild(a); });
}).catch(()=>{});

fetch('api-proxy.php?p=/api/tasks').then(r=>r.json()).then(tasks=>{
  const row=$('task-row'); row.innerHTML='';
  (tasks||[]).slice(0,3).forEach(t=>{
    const a=document.createElement('a'); a.className='task-btn'; a.href=t.link; a.target='_blank'; a.rel='noopener';
    a.innerHTML='<i class="'+taskIcon(t.name)+'"></i><span>'+esc(t.name)+'</span>'; row.appendChild(a);
  });
}).catch(()=>{});

$('eye-btn').addEventListener('click',()=>{
  const inp=$('key-input'); const show=inp.type==='password';
  inp.type=show?'text':'password';
  $('eye-btn').innerHTML='<i class="fas fa-eye'+(show?'-slash':'')+'"></i>';
});
$('key-input').addEventListener('keydown',e=>{ if(e.key==='Enter') $('login-btn').click(); });

function showError(msg){ const b=$('error-box'); b.textContent=msg; b.classList.add('on'); }
function hideError(){ $('error-box').classList.remove('on'); }

$('login-btn').addEventListener('click', async ()=>{
  hideError();
  const key=$('key-input').value.trim().toUpperCase();
  if(!key){ showError('আগে একটি Key দিন। Key না থাকলে GET KEY বাটনে ক্লিক করুন।'); return; }
  const btn=$('login-btn'); btn.disabled=true; btn.textContent='CHECKING...';
  try{
    const r=await fetch('api-proxy.php?p=/api/key/login',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({key})});
    let d=await r.json().catch(()=>({}));
    // Server-to-server verify ব্যর্থ হলে browser থেকে Key Website verify করে signed proof দিয়ে আবার চেষ্টা
    if(!d.ok && SETTINGS.key_verify_url){
      try{
        const vr=await fetch(SETTINGS.key_verify_url+'&key='+encodeURIComponent(key));
        const vd=await vr.json().catch(()=>null);
        if(vd && vd.valid && vd.sig){
          const r2=await fetch('api-proxy.php?p=/api/key/login',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({key, proof_expires:vd.expires_at, proof_sig:vd.sig})});
          d=await r2.json().catch(()=>({}));
        }
      }catch(e){}
    }
    if(d.ok){
      try{ localStorage.setItem('ax_last_key', key); }catch(e){}
      location.href=window.AX_BACKEND_URL||'/';
    } else {
      showError(d.error||'ভুল Key। সঠিক Key দিয়ে আবার চেষ্টা করুন।');
    }
  }catch(e){ showError('Server-এ সংযোগ করা যায়নি। আবার চেষ্টা করুন।'); }
  btn.disabled=false; btn.innerHTML='<i class="fas fa-right-to-bracket"></i> LOGIN';
});

$('getkey-btn').addEventListener('click', async ()=>{
  hideError();
  // GET KEY মানে সরাসরি Key Website-এ নিয়ে যাওয়া (Admin Key Website URL সেট করে থাকলে সেটাই অগ্রাধিকার)
  if(SETTINGS.key_site_url){ window.open(SETTINGS.key_site_url,'_blank'); return; }
  // Admin Key API সেট করে থাকলে সরাসরি এখান থেকে 24 ঘণ্টার Key তৈরি হবে
  if(SETTINGS.key_auto){
    const btn=$('getkey-btn'); btn.disabled=true; btn.textContent='GENERATING KEY...';
    try{
      const r=await fetch('api-proxy.php?p=/api/key/fetch');
      const d=await r.json().catch(()=>({}));
      if(d.ok && d.key){
        $('key-input').value=d.key;
        try{ localStorage.setItem('ax_last_key', d.key); }catch(e){}
        showError(''); $('error-box').style.background='rgba(16,185,129,.13)'; $('error-box').style.borderColor='rgba(16,185,129,.4)'; $('error-box').style.color='#6ee7b7';
        const b=$('error-box'); b.textContent='আপনার নতুন Key তৈরি হয়েছে: '+d.key+' (24 ঘণ্টা মেয়াদ) — এখন LOGIN করুন।'; b.classList.add('on');
      } else showError(d.error||'Key তৈরি করা যায়নি। আবার চেষ্টা করুন।');
    }catch(e){ showError('Key Server-এ সংযোগ করা যায়নি।'); }
    btn.disabled=false; btn.innerHTML='<i class="fas fa-gift"></i> GET KEY';
    return;
  }
  // না হলে Admin-এর দেওয়া আলাদা Key Website-এ যাবে
  if(SETTINGS.key_site_url){ window.open(SETTINGS.key_site_url,'_blank'); }
  else showError('এখনো কোনো Key Website সেট করা হয়নি। Admin-এর সাথে যোগাযোগ করুন।');
});
</script>
</body>
</html>
