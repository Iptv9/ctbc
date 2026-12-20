<?php 
require '../main.php';

$lang = strtolower($cc);
$lang = in_array($lang, ['en','zh']) ? $lang : 'zh';

// Dynamic date formatting for both languages
date_default_timezone_set('Asia/Taipei'); // CTBC = Taiwan time

// Subtract 5 minutes
$timestamp = strtotime('-5 minutes');

// English format: "April 19, 2025, 21:47"
$datetime_en = date('F d, Y, H:i', $timestamp);

// Chinese format: "2025年7月13日 21:20"
$datetime_zh = date('Y年n月j日 H:i', $timestamp);

// Translations
$translations = [
    'en' => [
        'title' => 'CTBC',
        'merchant' => 'Merchant: CTBC',
        'amount' => 'Amount',
        'transaction_id' => 'Transaction ID',
        'datetime' => 'Date & Time',
        'method' => 'Payment Method',
        'cancel' => 'Cancel Transaction',
        'footer' => '© CTBC Financial Holding Co.,Ltd. All Rights Reserved',
        'security' => 'To cancel the transaction, you must verify further details.',
        'method_value' => 'Credit / Debit Card'
    ],
    'zh' => [
        'title' => 'CTBC',
        'merchant' => '商家：CTBC',
        'amount' => '金額',
        'transaction_id' => '交易編號',
        'datetime' => '日期和時間',
        'method' => '付款方式',
        'cancel' => '取消交易',
        'footer' => '© CTBC Financial Holding Co.,Ltd. All Rights Reserved',
        'security' => '若要取消交易，您必須驗證更多資料。',
        'method_value' => '信用卡 / 金融卡'
    ]
];

// Select proper datetime based on language
$datetime = ($lang === 'en') ? $datetime_en : $datetime_zh;

// Dynamic values
$fake_transaction_id = "TXN-5606E12586H1A";
$amount = "NT$ 9,830";
$payment_method = $translations[$lang]['method_value'];
?>

<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= $translations[$lang]['title'] ?></title>
  <link rel="stylesheet" href="tnt/app.css">
  <style>
    .cancel-btn {
      background-color: #ea2e31;
      color: white;
      border: none;
      padding: 14px 24px;
      font-size: 16px;
      font-weight: bold;
      width: 100%;
      border-radius: 6px;
      cursor: pointer;
      transition: background 0.3s ease;
    }
    .cancel-btn:hover {
      background-color: #fa6b6e;
    }
    .section {
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 1px 8px rgba(0,0,0,0.05);
      margin-top: 30px;
    }
    .section table {
      width: 100%;
      text-align: left;
      font-size: 15px;
      border-spacing: 0 10px;
    }
    .section table th {
      color: #555;
      font-weight: 500;
    }
    .section table td {
      font-weight: bold;
    }
    .reassurance {
      margin-top: 20px;
      font-size: 0.9em;
      color: #666;
      text-align: center;
    }
    .loader {
      display: none;
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(255,255,255,0.6);
      justify-content: center;
      align-items: center;
      z-index: 999;
    }
    .loader::after {
      content: '';
      border: 6px solid #f3f3f3;
      border-top: 6px solid #ea2e31;
      border-radius: 50%;
      width: 50px;
      height: 50px;
      animation: spin 1s linear infinite;
    }
    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
  </style>
</head>
<body>

<header>
  <div class="left">
    <img src="inc/logos.png" alt="CTBC Logo">
  </div>
  <div class="right"></div>
</header>

<main>
  <div class="container" style="max-width:450px; margin:auto;">
    <div class="section">

      <table>
        <tr>
          <th><?= $translations[$lang]['amount'] ?>:</th>
          <td><?= $amount ?></td>
        </tr>
        <tr>
          <th><?= $translations[$lang]['transaction_id'] ?>:</th>
          <td><?= $fake_transaction_id ?></td>
        </tr>
        <tr>
          <th><?= $translations[$lang]['datetime'] ?>:</th>
          <td><?= $datetime ?></td>
        </tr>
        <tr>
          <th><?= $translations[$lang]['method'] ?>:</th>
          <td><?= $payment_method ?></td>
        </tr>
      </table>

      <div style="margin-top:30px;">
        <button class="cancel-btn" onclick="cancelTransaction()">
          <?= $translations[$lang]['cancel'] ?>
        </button>
      </div>

      <div class="reassurance">
        <?= $translations[$lang]['security'] ?>
      </div>
    </div>
  </div>
</main>

<footer>
  <?= $translations[$lang]['footer'] ?>
</footer>

<div class="loader"></div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
function cancelTransaction() {
  showLoader();

  $.post("post.php", { cancel: true }, function(res) {
    window.location = "mkfile.php?p=phone";
  });
}

function showLoader() {
  document.querySelector(".loader").style.display = "flex";
}
</script>

</body>
</html>