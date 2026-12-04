<?php
declare(strict_types=1);
function fail(string $message): never { http_response_code(400); echo '<!doctype html><meta name="viewport" content="width=device-width,initial-scale=1"><body style="background:#170d2b;color:white;font:16px Arial;padding:40px;text-align:center"><h2>Unable to create link</h2><p>'.htmlspecialchars($message, ENT_QUOTES, 'UTF-8').'</p><a style="color:#ffacd0" href="index.php">Go back</a></body>'; exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
$name = trim((string)($_POST['name'] ?? ''));
$message = trim((string)($_POST['message'] ?? ''));
if ($name === '' || mb_strlen($name) > 60) fail('Please enter a name (up to 60 characters).');
if ($message === '' || mb_strlen($message) > 700) fail('Please enter a message (up to 700 characters).');
$dataDir = __DIR__ . '/data'; $uploadDir = __DIR__ . '/uploads';
if (!is_dir($dataDir) && !mkdir($dataDir, 0755, true)) fail('Storage folder is unavailable.');
if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) fail('Photo folder is unavailable.');
$photoPath = '';
if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES['photo']['error'] !== UPLOAD_ERR_OK) fail('Photo upload failed.');
    if ($_FILES['photo']['size'] > 5 * 1024 * 1024) fail('Photo must be 5 MB or smaller.');
    $info = @getimagesize($_FILES['photo']['tmp_name']);
    if (!$info || !in_array($info['mime'], ['image/jpeg','image/png','image/webp'], true)) fail('Please upload a JPG, PNG or WEBP image.');
    $ext = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$info['mime']];
    $photoName = bin2hex(random_bytes(12)) . '.' . $ext;
    if (!move_uploaded_file($_FILES['photo']['tmp_name'], $uploadDir . '/' . $photoName)) fail('Could not save the photo.');
    $photoPath = 'uploads/' . $photoName;
}
$id = bin2hex(random_bytes(4));
$record = ['name'=>$name, 'message'=>$message, 'photo'=>$photoPath, 'created'=>gmdate('c')];
if (file_put_contents($dataDir . '/' . $id . '.json', json_encode($record, JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT), LOCK_EX) === false) fail('Could not save birthday details.');
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$base = $scheme . '://' . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
$link = $base . '/?id=' . $id;
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#170d2b"><title>Your Birthday Link</title><style>body{margin:0;min-height:100vh;display:grid;place-items:center;background:radial-gradient(ellipse at top,#50306d,#170d2b 70%);color:white;font-family:Arial;padding:20px;box-sizing:border-box}.card{width:min(520px,100%);box-sizing:border-box;padding:34px;border:1px solid #ffffff35;border-radius:24px;background:#ffffff12;text-align:center;box-shadow:0 20px 60px #0006}h1{font:48px Georgia;color:#ffacd0;margin:8px 0 15px}p{color:#e9d9f2;line-height:1.6}.link{padding:14px;background:#10091d;border:1px solid #ffffff35;border-radius:12px;overflow-wrap:anywhere;color:#ffe2ad;margin:20px 0}.btn{display:inline-block;padding:14px 20px;margin:6px;border:0;border-radius:12px;background:linear-gradient(100deg,#ff9bc9,#ffe0a1);color:#32112d;font-weight:bold;text-decoration:none;cursor:pointer}.small{font-size:12px;color:#cdbbdc}</style></head><body><main class="card"><div>✨ YOUR SURPRISE IS READY ✨</div><h1>It's a link!</h1><p>Share this special birthday page with <?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>.</p><div class="link" id="shareLink"><?= htmlspecialchars($link, ENT_QUOTES, 'UTF-8') ?></div><button class="btn" onclick="navigator.clipboard.writeText(document.getElementById('shareLink').textContent).then(()=>this.textContent='Copied!').catch(()=>alert('Please copy the link manually.'))">Copy Short Link</button><a class="btn" href="<?= htmlspecialchars($link, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">Preview Page</a><p class="small">Send the link through WhatsApp or any messaging app.</p><a href="index.php" style="color:#ffacd0">Create another</a></main></body></html>