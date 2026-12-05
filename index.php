<?php
declare(strict_types=1);
$id = isset($_GET['id']) ? preg_replace('/[^a-zA-Z0-9]/', '', (string)$_GET['id']) : '';
$birthday = null;
if ($id !== '') {
    $file = __DIR__ . '/data/' . $id . '.json';
    if (is_file($file)) {
        $decoded = json_decode((string)file_get_contents($file), true);
        if (is_array($decoded)) $birthday = $decoded;
    }
}
function h(string $value): string { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
if ($id !== '' && !$birthday) { http_response_code(404); }
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#170d2b">
<title><?= $birthday ? 'Happy Birthday, '.h((string)$birthday['name']) : 'Birthday Surprise Maker' ?></title>
<style>
:root{--pink:#ff79b8;--gold:#ffd98a;--ink:#170d2b}*{box-sizing:border-box}body{margin:0;min-height:100vh;font-family:Georgia,'Times New Roman',serif;color:#fff;background:radial-gradient(ellipse at 50% 0,#50306d 0,#211333 42%,#100a1c 100%);overflow-x:hidden}button,input,textarea{font:inherit}.wrap{width:min(920px,92%);margin:auto;padding:36px 0 60px}.panel{background:#ffffff10;border:1px solid #ffffff2c;border-radius:28px;padding:clamp(22px,5vw,48px);box-shadow:0 24px 80px #0006;backdrop-filter:blur(12px)}.eyebrow{text-transform:uppercase;letter-spacing:5px;color:var(--gold);font:600 11px Arial;text-align:center}.title{text-align:center;font-size:clamp(38px,8vw,72px);line-height:1.05;margin:14px 0;color:#fff;text-shadow:0 0 28px #ff79b877}.sub{text-align:center;color:#e8d9f5;font:15px/1.7 Arial;max-width:600px;margin:0 auto 28px}.field{margin:18px 0}.field label{display:block;color:#f5d9eb;font:600 13px Arial;margin-bottom:8px}.field input,.field textarea{width:100%;border:1px solid #ffffff35;background:#10091d99;color:white;border-radius:13px;padding:14px 15px;outline:none}.field input:focus,.field textarea:focus{border-color:var(--pink)}.field textarea{min-height:105px;resize:vertical}.submit{width:100%;border:0;border-radius:14px;padding:16px;color:#32112d;background:linear-gradient(100deg,#ff9bc9,#ffe0a1);font:bold 15px Arial;cursor:pointer;box-shadow:0 8px 30px #ff79b844}.note{text-align:center;color:#cdbbdc;font:12px/1.6 Arial;margin-top:18px}.error{text-align:center;padding:55px 15px}.photo{display:block;width:min(300px,80%);max-height:300px;object-fit:cover;border-radius:22px;margin:22px auto;box-shadow:0 12px 45px #0007;border:3px solid #ffffff66}.wish{text-align:center;font-size:clamp(19px,4vw,27px);line-height:1.6;color:#ffe9f3;white-space:pre-wrap;margin:24px auto;max-width:720px}.cake{width:190px;height:150px;margin:48px auto 20px;position:relative;animation:bob 2.6s ease-in-out infinite}.cake .top{position:absolute;left:12px;top:36px;width:166px;height:48px;border-radius:50%;background:linear-gradient(135deg,#fff0d7,#ffb8d6);border:4px solid #ffe7f1;z-index:3}.cake .body{position:absolute;left:12px;top:57px;width:166px;height:70px;border-radius:0 0 22px 22px;background:linear-gradient(90deg,#d85d99,#ffb1d1 50%,#c84e8c);box-shadow:inset 0 -12px 0 #9c376f}.cake .icing{position:absolute;top:66px;left:25px;width:22px;height:35px;border-radius:0 0 15px 15px;background:#fff0df;z-index:4;box-shadow:45px 8px #fff0df,91px 0 #fff0df}.candle{position:absolute;z-index:5;top:0;left:91px;width:9px;height:43px;border-radius:4px;background:repeating-linear-gradient(45deg,#fff 0 5px,#ff76ae 5px 10px)}.flame{position:absolute;top:-21px;left:-4px;width:17px;height:23px;background:radial-gradient(ellipse at 50% 70%,#fff7b2 0 20%,#ffb52d 45%,#ff6a2b 75%);border-radius:60% 40% 60% 40%;filter:drop-shadow(0 0 12px #ffb52d);animation:flicker .18s infinite alternate}.stars{font-size:25px;text-align:center;letter-spacing:16px;color:var(--gold);animation:glow 2s infinite alternate}.footer{text-align:center;color:#bba9ca;font:11px Arial;margin-top:40px}.float{position:fixed;bottom:-60px;pointer-events:none;z-index:0;animation:rise linear forwards}.spark{position:fixed;width:5px;height:5px;border-radius:50%;background:var(--gold);pointer-events:none;animation:burst 1.2s ease-out forwards;z-index:8}@keyframes bob{50%{transform:translateY(-10px) rotate(1deg)}}@keyframes flicker{to{transform:rotate(7deg) scale(.9)}}@keyframes glow{to{text-shadow:0 0 22px #ffdf91}}@keyframes rise{to{transform:translateY(-115vh) rotate(360deg);opacity:0}}@keyframes burst{to{transform:translate(var(--x),var(--y)) scale(0);opacity:0}}
</style>
</head>
<body>
<?php if ($id !== '' && !$birthday): ?>
<div class="wrap"><div class="panel error"><div class="eyebrow">Birthday Surprise</div><h1 class="title">Surprise not found</h1><p class="sub">This birthday link may be incorrect or unavailable.</p></div></div>
<?php elseif ($birthday): ?>
<div class="wrap"><main class="panel">
<div class="eyebrow">A special day • A special person</div>
<h1 class="title">Happy Birthday<br><?= h((string)$birthday['name']) ?>! ✨</h1>
<div class="stars">✦ ✧ ✦</div>
<?php if (!empty($birthday['photo'])): ?><img class="photo" src="<?= h((string)$birthday['photo']) ?>" alt="Birthday memory"><?php endif; ?>
<div class="cake"><div class="candle"><i class="flame"></i></div><div class="top"></div><div class="body"></div><div class="icing"></div></div>
<p class="wish"><?= h((string)$birthday['message']) ?></p>
<div class="stars">♡ ✦ ♡</div>
<div class="footer">Made with love • Make a wish and shine on</div>
</main></div>
<script>
(function(){
 const emojis=['🎈','💖','✨','🌸','🎉','⭐','💕'];
 function floaty(){const e=document.createElement('span');e.className='float';e.textContent=emojis[Math.floor(Math.random()*emojis.length)];e.style.left=Math.random()*100+'vw';e.style.fontSize=(18+Math.random()*24)+'px';e.style.animationDuration=(6+Math.random()*7)+'s';document.body.appendChild(e);setTimeout(()=>e.remove(),14000)}
 setInterval(floaty,420);for(let i=0;i<18;i++)setTimeout(floaty,i*120);
 function burst(){const x=Math.random()*innerWidth,y=Math.random()*innerHeight*.65;for(let i=0;i<24;i++){const s=document.createElement('i');s.className='spark';s.style.left=x+'px';s.style.top=y+'px';const a=Math.PI*2*i/24,r=55+Math.random()*65;s.style.setProperty('--x',Math.cos(a)*r+'px');s.style.setProperty('--y',Math.sin(a)*r+'px');document.body.appendChild(s);setTimeout(()=>s.remove(),1300)}}
 setInterval(burst,2100);burst();

})();
</script>
<?php else: ?>
<div class="wrap"><main class="panel">
<div class="eyebrow">Create a moment to remember</div><h1 class="title">Birthday Surprise</h1>
<p class="sub">Create a beautiful birthday page for someone special and share one short link with them.</p>
<form action="create.php" method="post" enctype="multipart/form-data">
<div class="field"><label for="name">Birthday person's name</label><input id="name" name="name" maxlength="60" required placeholder="Enter their name"></div>
<div class="field"><label for="message">Your birthday message</label><textarea id="message" name="message" maxlength="700" required placeholder="Write a heartfelt birthday wish...">Wishing you a day filled with love, laughter and beautiful memories. May all your dreams come true! 💖</textarea></div>
<div class="field"><label for="photo">Add a photo (optional)</label><input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp"></div>
<button class="submit" type="submit">Create Birthday Link ✨</button>
</form><p class="note">Your unique short link is created instantly. No account or database setup needed.</p>
</main><div class="footer">Birthday Surprise Maker</div></div>
<?php endif; ?>

<style>
/* Premium celebration layer */
body:has(.cake)::before{content:"";position:fixed;inset:-30%;pointer-events:none;z-index:0;background:conic-gradient(from 0deg,transparent,#ff79b81c,transparent,#ffd98a18,transparent);filter:blur(55px);animation:celebrateAura 18s linear infinite}
body:has(.cake) .panel{position:relative;z-index:1;overflow:hidden}
body:has(.cake) .panel:after{content:"";position:absolute;inset:0;pointer-events:none;border-radius:inherit;background:linear-gradient(120deg,transparent 20%,#ffffff0a 45%,transparent 70%);background-size:220% 100%;animation:panelShine 7s ease-in-out infinite}
@keyframes celebrateAura{to{transform:rotate(360deg)}}@keyframes panelShine{0%,100%{background-position:150% 0}50%{background-position:-100% 0}}
.confetti-piece{position:fixed;top:-20px;width:8px;height:13px;z-index:9;pointer-events:none;animation:confettiFall var(--duration) linear forwards;transform:rotate(var(--rotate));border-radius:2px}
@keyframes confettiFall{to{transform:translate3d(var(--drift),110vh,0) rotate(900deg);opacity:.1}}
.firework-ring{position:fixed;z-index:8;pointer-events:none;width:8px;height:8px;border:2px solid var(--ring);border-radius:50%;transform:translate(-50%,-50%);animation:ringPop 1.25s ease-out forwards}
@keyframes ringPop{to{width:180px;height:180px;opacity:0;border-width:1px}}
body:has(.cake) .title{animation:titlePulse 3s ease-in-out infinite alternate}
@keyframes titlePulse{to{text-shadow:0 0 18px #ff79b8,0 0 42px #ffd98a88}}
body:has(.cake) .cake{filter:drop-shadow(0 15px 20px #ff79b855)}
</style>
<script>
(function(){
 if(!document.querySelector('.cake')) return;
 const colors=['#ff79b8','#ffd98a','#9de8ff','#c8a5ff','#ffffff'];
 function confetti(){
   for(let i=0;i<34;i++){
     const p=document.createElement('i');p.className='confetti-piece';
     p.style.left=Math.random()*100+'vw';p.style.background=colors[Math.floor(Math.random()*colors.length)];
     p.style.setProperty('--duration',(4+Math.random()*5)+'s');
     p.style.setProperty('--drift',((Math.random()-.5)*180)+'px');
     p.style.setProperty('--rotate',(Math.random()*360)+'deg');
     document.body.appendChild(p);setTimeout(()=>p.remove(),9500);
   }
 }
 function ring(){
   const r=document.createElement('i');r.className='firework-ring';
   r.style.left=(12+Math.random()*76)+'vw';r.style.top=(12+Math.random()*52)+'vh';
   r.style.setProperty('--ring',colors[Math.floor(Math.random()*colors.length)]);
   document.body.appendChild(r);setTimeout(()=>r.remove(),1400);
 }
 confetti();setInterval(confetti,2600);setInterval(ring,1250);
 // Original synthesized birthday fanfare. Autoplay is attempted on page load;
 // browser policy may keep it silent until the visitor interacts with the page.
 let audioStarted=false;
 function startBirthdayMusic(){
   if(audioStarted) return;
   const AudioCtx=window.AudioContext||window.webkitAudioContext;
   if(!AudioCtx) return;
   const ctx=new AudioCtx();
   const melody=[523.25,659.25,783.99,659.25,698.46,783.99,880,783.99,659.25,587.33,523.25,587.33,659.25,523.25];
   const bass=[130.81,164.81,196,164.81,146.83,174.61,196,174.61];
   function phrase(){
     if(ctx.state!=='running') return;
     let t=ctx.currentTime+.08;
     melody.forEach((hz,i)=>{
       const osc=ctx.createOscillator(),gain=ctx.createGain(),tone=ctx.createOscillator(),tg=ctx.createGain();
       osc.type='triangle';osc.frequency.value=hz;
       gain.gain.setValueAtTime(.0001,t+i*.27);
       gain.gain.exponentialRampToValueAtTime(.055,t+i*.27+.025);
       gain.gain.exponentialRampToValueAtTime(.0001,t+i*.27+.23);
       osc.connect(gain);gain.connect(ctx.destination);osc.start(t+i*.27);osc.stop(t+i*.27+.25);
       tone.type='sine';tone.frequency.value=hz*2;
       tg.gain.setValueAtTime(.0001,t+i*.27);tg.gain.exponentialRampToValueAtTime(.012,t+i*.27+.02);tg.gain.exponentialRampToValueAtTime(.0001,t+i*.27+.16);
       tone.connect(tg);tg.connect(ctx.destination);tone.start(t+i*.27);tone.stop(t+i*.27+.18);
     });
     bass.forEach((hz,i)=>{
       const o=ctx.createOscillator(),g=ctx.createGain();o.type='sine';o.frequency.value=hz;
       const at=t+i*.47;g.gain.setValueAtTime(.0001,at);g.gain.exponentialRampToValueAtTime(.035,at+.04);g.gain.exponentialRampToValueAtTime(.0001,at+.38);
       o.connect(g);g.connect(ctx.destination);o.start(at);o.stop(at+.4);
     });
   }
   const attempt=ctx.resume();
   if(attempt&&attempt.then) attempt.then(()=>{
     if(ctx.state==='running'){audioStarted=true;phrase();setInterval(phrase,melody.length*270+900);}
   }).catch(()=>{});
 }
 startBirthdayMusic();
})();
</script>


<style id="premium-polish">
/* Premium UI refinement for both the creator and shared birthday page */
:root{--rose:#ff8fc5;--champagne:#ffe4ad;--lavender:#c8a9ff}
body{font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif;background-color:#10091d;background-image:radial-gradient(ellipse at 12% 12%,#71408b66 0,transparent 34%),radial-gradient(ellipse at 88% 78%,#a33d7660 0,transparent 32%),linear-gradient(145deg,#10091d,#21122f 55%,#10091d)}
.wrap{position:relative;z-index:1;width:min(780px,92%);padding-top:clamp(24px,7vh,64px)}
.panel{border:1px solid #ffffff26;background:linear-gradient(145deg,#ffffff14,#ffffff08);box-shadow:0 30px 90px #05020c99, inset 0 1px 0 #ffffff1b;border-radius:30px}
body:has(form) .panel{padding:clamp(24px,6vw,54px);overflow:hidden;position:relative}
body:has(form) .panel:before{content:"";position:absolute;width:230px;height:230px;right:-115px;top:-125px;border-radius:50%;background:#ff8fc526;filter:blur(18px);pointer-events:none}
body:has(form) .eyebrow{display:flex;align-items:center;justify-content:center;gap:10px;letter-spacing:3px;font-size:10px}
body:has(form) .eyebrow:before,body:has(form) .eyebrow:after{content:"";width:24px;height:1px;background:linear-gradient(90deg,transparent,var(--champagne))}
body:has(form) .eyebrow:after{transform:rotate(180deg)}
body:has(form) .title{font-family:Georgia,serif;font-weight:500;letter-spacing:-2px;font-size:clamp(44px,9vw,76px);background:linear-gradient(110deg,#fff 15%,#ffd9ed 52%,#ffe5aa 90%);-webkit-background-clip:text;background-clip:text;color:transparent;text-shadow:none;margin:18px 0 12px}
body:has(form) .sub{font-size:14px;color:#d9cbe6;max-width:490px;margin-bottom:34px}
.field{margin:22px 0}
.field label{font-size:12px;letter-spacing:.35px;color:#f8e9f4}
.field input,.field textarea{background:#0e0819a8;border:1px solid #ffffff24;border-radius:15px;padding:16px 17px;color:#fff;font-size:14px;transition:border-color .2s,box-shadow .2s,background .2s}
.field input:focus,.field textarea:focus{border-color:#ff9bc9;box-shadow:0 0 0 4px #ff8fc51c;background:#120a20}
.field input[type=file]{padding:12px;color:#d7c5e5}
.field input[type=file]::file-selector-button{border:0;border-radius:9px;padding:9px 13px;margin-right:12px;background:#392348;color:#ffe2f1;font-weight:650}
.submit{margin-top:8px;padding:17px 20px;border-radius:15px;background:linear-gradient(105deg,#ff9dcc,#ffe3a8);font-size:14px;letter-spacing:.2px;box-shadow:0 12px 35px #e66ba844;transition:transform .2s,box-shadow .2s}
.submit:hover{transform:translateY(-2px);box-shadow:0 16px 42px #e66ba866}
.note{font-size:11px;color:#bba9cb}
.footer{letter-spacing:.5px;opacity:.8}
body:has(.cake) .wrap{width:min(850px,92%);padding-top:clamp(18px,5vh,48px)}
body:has(.cake) .panel{padding:clamp(26px,6vw,58px);border-radius:32px}
body:has(.cake) .eyebrow{letter-spacing:3px}
body:has(.cake) .title{font-family:Georgia,serif;font-weight:500;letter-spacing:-1.5px;line-height:1.08;background:linear-gradient(110deg,#fff 10%,#ffd5ec 52%,#ffe5aa 95%);-webkit-background-clip:text;background-clip:text;color:transparent;text-shadow:none}
body:has(.cake) .photo{width:min(330px,82%);max-height:360px;border-radius:26px;border:1px solid #ffe2f0a8;box-shadow:0 18px 60px #05020c88,0 0 35px #ff8fc522}
body:has(.cake) .wish{font-family:Georgia,serif;font-weight:400;color:#fff0f7;text-shadow:0 2px 18px #ff8fc522}
body:has(.cake) .cake{transform:scale(1.08);margin-top:52px;margin-bottom:30px}
body:has(.cake) .stars{letter-spacing:12px;color:#ffe1a3}
@media(max-width:520px){.wrap{width:92%;padding-bottom:34px}body:has(.cake) .panel{border-radius:24px}body:has(.cake) .cake{transform:scale(.94);margin-top:38px;margin-bottom:20px}body:has(form) .title{letter-spacing:-1.4px}}
@media(prefers-reduced-motion:reduce){*,*:before,*:after{animation-duration:.01ms!important;animation-iteration-count:1!important;scroll-behavior:auto!important}}
</style>


<style id="studio-signature">
/* Signature edition — refined layout, depth, and responsive presentation */
:root{--ink:#100817;--plum:#24102f;--rose:#f5a4c8;--gold:#f4d69a;--muted:#d8c9df}
html{scroll-behavior:smooth}
body{min-height:100svh;background:radial-gradient(ellipse at 50% -12%,#70417e 0%,transparent 43%),radial-gradient(ellipse at 4% 85%,#7b315c55 0%,transparent 35%),linear-gradient(145deg,#100817 0%,#1b1027 52%,#0d0915 100%);color:#fff}
body:before{content:"";position:fixed;inset:0;pointer-events:none;opacity:.2;background-image:radial-gradient(#fff 0.65px,transparent .65px);background-size:34px 34px;mask-image:linear-gradient(to bottom,#000,transparent 88%)}
.wrap{width:min(1000px,92%);padding:clamp(22px,6vh,62px) 0 55px}
.panel{position:relative;isolation:isolate;overflow:hidden;border:1px solid #fff2;border-radius:34px;background:linear-gradient(135deg,#ffffff16,#ffffff08 55%,#ffffff0a);box-shadow:0 34px 100px #05020c99,inset 0 1px #ffffff25;backdrop-filter:blur(24px)}
.panel:before{content:"";position:absolute;z-index:-1;width:420px;height:420px;right:-210px;top:-260px;border-radius:50%;background:radial-gradient(circle,#f5a4c82c,transparent 68%);pointer-events:none}
.eyebrow{font:700 10px/1.4 Inter,Arial,sans-serif;letter-spacing:4px;color:#f4d69a}
.title{font-family:Georgia,'Times New Roman',serif;font-weight:400;letter-spacing:-2px;line-height:1.04;font-size:clamp(48px,8vw,82px);background:linear-gradient(115deg,#fff 10%,#ffd9ec 52%,#f4d69a 92%);-webkit-background-clip:text;background-clip:text;color:transparent;text-shadow:none}
.sub{font:14px/1.85 Inter,Arial,sans-serif;color:#ddcfe5}
body:has(form) .panel{padding:clamp(28px,6vw,68px);display:grid;grid-template-columns:minmax(0,1fr) minmax(280px,.88fr);column-gap:clamp(28px,5vw,70px);align-items:center}
body:has(form) .eyebrow,body:has(form) .title,body:has(form) .sub{grid-column:1}
body:has(form) .eyebrow{text-align:left;letter-spacing:3.5px}
body:has(form) .eyebrow:before,body:has(form) .eyebrow:after{display:none}
body:has(form) .title{text-align:left;font-size:clamp(52px,7vw,78px);margin:20px 0 16px}
body:has(form) .sub{text-align:left;margin:0;max-width:390px;font-size:14px}
body:has(form) form{grid-column:2;grid-row:1 / span 3;padding:26px;border:1px solid #ffffff20;border-radius:24px;background:linear-gradient(150deg,#11091dcc,#24142ccc);box-shadow:0 20px 50px #05020c55}
body:has(form) .field{margin:0 0 18px}
body:has(form) .field label{display:block;margin-bottom:9px;font:650 11px Inter,Arial,sans-serif;letter-spacing:.65px;text-transform:uppercase;color:#f3e4ee}
body:has(form) .field input,body:has(form) .field textarea{width:100%;border:1px solid #ffffff25;border-radius:13px;background:#ffffff08;padding:14px 15px;font:14px Inter,Arial,sans-serif;color:#fff;transition:.2s}
body:has(form) .field input:focus,body:has(form) .field textarea:focus{outline:none;border-color:#f5a4c8;box-shadow:0 0 0 4px #f5a4c81b;background:#ffffff0d}
body:has(form) .field textarea{min-height:112px;line-height:1.6}
body:has(form) .field input[type=file]{font-size:12px}
body:has(form) .field input[type=file]::file-selector-button{border:0;border-radius:8px;background:#49304f;color:#ffe8f3;padding:9px 12px;margin-right:10px}
body:has(form) .submit{width:100%;margin-top:4px;border:0;border-radius:13px;padding:16px 18px;background:linear-gradient(110deg,#f6a6cb,#f4d69a);color:#271226;font:750 12px Inter,Arial,sans-serif;letter-spacing:1px;text-transform:uppercase;box-shadow:0 12px 32px #ed8ab744;transition:transform .2s,box-shadow .2s}
body:has(form) .submit:hover{transform:translateY(-2px);box-shadow:0 17px 40px #ed8ab766}
body:has(form) .note{grid-column:2;text-align:center;margin:14px 0 0;font:11px/1.6 Inter,Arial,sans-serif;color:#bbaac7}
body:has(form) .footer{margin-top:25px;font:10px Inter,Arial,sans-serif;letter-spacing:2px;text-transform:uppercase;color:#bbaac7}
body:has(.cake) .panel{padding:clamp(28px,6vw,70px);text-align:center}
body:has(.cake) .eyebrow{letter-spacing:4px}
body:has(.cake) .title{font-size:clamp(46px,8vw,82px);margin:20px auto 18px;max-width:850px}
body:has(.cake) .photo{width:min(310px,75%);height:310px;max-height:70vw;border-radius:50%;object-fit:cover;border:5px solid #f8dce9;outline:1px solid #f4d69a88;outline-offset:8px;box-shadow:0 20px 60px #05020c99,0 0 55px #f5a4c833}
body:has(.cake) .cake{margin:56px auto 40px;transform:scale(1.18);filter:drop-shadow(0 24px 24px #05020c88) drop-shadow(0 0 22px #f5a4c844)}
body:has(.cake) .cake .body{background:linear-gradient(90deg,#a93e76 0%,#f38bb8 24%,#ffd1e2 52%,#e879aa 78%,#9c326c 100%);box-shadow:inset 0 -12px 0 #8f2e63,inset 0 8px 12px #fff5}
body:has(.cake) .cake .top{background:radial-gradient(ellipse at 50% 35%,#fff9ee,#f8c9dc 72%);border:4px solid #fff2e8;box-shadow:inset 0 -6px 10px #d77da355}
body:has(.cake) .cake .icing{background:#fff4e9;box-shadow:45px 8px #fff4e9,91px 0 #fff4e9}
body:has(.cake) .wish{max-width:680px;margin:35px auto;font:clamp(19px,3vw,25px)/1.8 Georgia,serif;color:#fff0f6}
body:has(.cake) .stars{font-size:18px;letter-spacing:15px;color:#f4d69a}
body:has(.cake) .footer{margin-top:42px;font:10px Inter,Arial,sans-serif;letter-spacing:2px;text-transform:uppercase;color:#c5b2d0}
.float{filter:drop-shadow(0 4px 8px #f5a4c855)}
@media(max-width:760px){
 body:has(form) .panel{display:flex;flex-direction:column;align-items:stretch;padding:30px 23px;gap:0}
 body:has(form) .eyebrow,body:has(form) .title,body:has(form) .sub,body:has(form) form,body:has(form) .note{width:100%;grid-column:auto;grid-row:auto}
 body:has(form) .title{text-align:center;font-size:clamp(48px,12vw,68px);letter-spacing:-1.5px}
 body:has(form) .eyebrow{text-align:center}
 body:has(form) .sub{text-align:center;margin:0 auto 26px}
 body:has(form) form{padding:20px 17px}
 body:has(form) .note{margin-top:14px}
 body:has(.cake) .panel{padding:35px 20px;border-radius:25px}
 body:has(.cake) .title{font-size:clamp(42px,11vw,64px);letter-spacing:-1px}
 body:has(.cake) .cake{transform:scale(.96);margin:42px auto 28px}
 body:has(.cake) .photo{height:240px}
}
@media(prefers-reduced-motion:reduce){*,*:before,*:after{animation-duration:.01ms!important;animation-iteration-count:1!important;transition:none!important}}
</style>

</body></html>