<?php
// AX EMOTE SERVER — Maintenance page (PHP version; TCP style, logic একই: backend settings থেকে notice/social)
require __DIR__ . '/config.php';
function ax_esc($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
$notice = 'ওয়েবসাইটে সাময়িক রক্ষণাবেক্ষণের কাজ চলছে। অনুগ্রহ করে কিছুক্ষণ পরে আবার আসুন।';
$mtitle = 'WEBSITE MAINTENANCE';
$msub = 'আমাদের টিম ওয়েবসাইটটি আপডেট করছে — খুব শীঘ্রই আবার চালু হবে।';
$socials = [];
$ch = curl_init(rtrim($AX_API_BASE,'/') . '/api/settings');
curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER=>true, CURLOPT_TIMEOUT=>10]);
$raw = curl_exec($ch);
if($raw){ $d = json_decode($raw, true); if(is_array($d)){ if(!empty($d['notice'])) $notice=$d['notice']; if(!empty($d['maintenance_title'])) $mtitle=$d['maintenance_title']; if(!empty($d['maintenance_subtitle'])) $msub=$d['maintenance_subtitle']; if(!empty($d['social_links']) && is_array($d['social_links'])) $socials=$d['social_links']; } }
$btns = '';
foreach($socials as $x){ if(!empty($x['link'])) $btns .= '<a class="social" href="'.ax_esc($x['link']).'" target="_blank" rel="noopener">'.ax_esc($x['name'] ?? 'SOCIAL LINK').'</a>'; }
?><!doctype html><html lang="bn"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?php echo ax_esc($mtitle); ?></title>
<style>*{box-sizing:border-box}body{margin:0;min-height:100vh;background:#070810;color:#f1f5f9;font-family:'Plus Jakarta Sans',Arial,sans-serif;display:flex;justify-content:center;align-items:center;padding:22px}.wrap{width:100%;max-width:760px;text-align:center}.panel{background:#0d101f;border:1px solid rgba(255,255,255,.12);border-radius:24px;padding:34px 22px;box-shadow:0 30px 60px #000a}.mark{font-size:42px;color:#8b5cf6}h1{color:#fff;font-family:Orbitron,Arial,sans-serif;font-size:clamp(25px,5vw,42px);margin:12px 0}.notice{font-size:clamp(17px,3vw,23px);line-height:1.7;color:#eee;margin:20px auto;max-width:650px}.social{display:flex;justify-content:center;align-items:center;width:100%;padding:18px 20px;margin:10px 0;border-radius:12px;text-decoration:none;font-weight:800;font-size:16px;background:linear-gradient(90deg,#8b5cf6,#6366f1);color:#fff;border:1px solid rgba(255,255,255,.2)}.foot{color:#64748b;font-size:11px;margin-top:20px;font-family:Orbitron;letter-spacing:.18em}</style></head>
<body><main class="wrap"><div class="panel"><div class="mark">⚙</div><h1><?php echo ax_esc($mtitle); ?></h1><p style="font-family:Orbitron,Arial,sans-serif;font-size:11px;letter-spacing:.14em;color:#c4b5fd;text-transform:uppercase;line-height:1.8"><?php echo ax_esc($msub); ?></p><p class="notice"><?php echo ax_esc($notice); ?></p><?php echo $btns; ?><div class="foot">POWERED BY AX EMOTE SERVER</div></div></main></body></html>
