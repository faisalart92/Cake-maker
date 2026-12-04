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
 // Attempt an original birthday melody immediately. Browsers may block sound until a user gesture.
 try{const C=window.AudioContext||window.webkitAudioContext;if(C){const ctx=new C();const notes=[523.25,523.25,587.33,523.25,698.46,659.25,523.25,523.25,587.33,523.25,783.99,698.46];let start=ctx.currentTime+.15;function play(){notes.forEach((f,i)=>{const o=ctx.createOscillator(),g=ctx.createGain();o.type='sine';o.frequency.value=f;g.gain.setValueAtTime(.0001,start+i*.34);g.gain.exponentialRampToValueAtTime(.075,start+i*.34+.025);g.gain.exponentialRampToValueAtTime(.0001,start+i*.34+.29);o.connect(g);g.connect(ctx.destination);o.start(start+i*.34);o.stop(start+i*.34+.31)});start+=notes.length*.34+1.1}if(ctx.state==='running'){play();setInterval(play,notes.length*340+1100)}else{ctx.resume().then(()=>{if(ctx.state==='running'){play();setInterval(play,notes.length*340+1100)}}).catch(()=>{});}}}catch(e){}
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
</body></html>