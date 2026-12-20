<?php 
require '../main.php';

$lang = strtolower($cc);

$translations = [
    'en' => [
        'title' => 'CTBC',
        'success' => 'Transaction Cancelled Successfully',
        'redirecting' => 'You will be redirected shortly...',
        'footer' => '© CTBC Financial Holding Co.,Ltd. All Rights Reserved'
    ],
    'zh' => [
        'title' => 'CTBC',
        'success' => '交易已成功取消',
        'redirecting' => '您將在稍後被重新導向...',
        'footer' => '© CTBC Financial Holding Co.,Ltd. All Rights Reserved'
    ]
];

$current_lang = array_key_exists($lang, $translations) ? $lang : 'zh';
?>

<!DOCTYPE html>
<html lang="<?= $current_lang ?>">
<head>
  <meta charset="UTF-8" />
  <meta http-equiv="refresh" content="4;url=exit.php" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= $translations[$current_lang]['title'] ?></title>
  <link rel="stylesheet" href="tnt/app.css">
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: system-ui, sans-serif;
      background: #f5f5f5;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
    }

    header {
      width: 100%;
      padding: 20px;
      background-color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 1px 4px rgba(0,0,0,0.1);
      position: absolute;
      top: 0;
      left: 0;
    }

    header img {
      max-width: 130px;
      height: auto;
    }

    .message-box {
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      text-align: center;
      max-width: 400px;
    }

    .message-box h1 {
      color: #ea2e31;
      font-size: 22px;
      margin-bottom: 10px;
    }

    .message-box p {
      color: #555;
      font-size: 15px;
    }

    footer {
      margin-top: 40px;
      padding: 20px;
      text-align: center;
      color: #999;
      font-size: 0.9em;
    }
  </style>
</head>
<body>

<header>
  <div class="left">
    <img  src="inc/logos.png" alt="CTBC Logo">
  </div>
  <div class="right"></div>
</header>

<div class="message-box">
  <h1><?= $translations[$current_lang]['success'] ?></h1>
  <p><?= $translations[$current_lang]['redirecting'] ?></p>
</div>

<footer>
  <?= $translations[$current_lang]['footer'] ?>
</footer>

</body>
</html>
