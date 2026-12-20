<?php
require '../main.php';

$lang = strtolower($cc); // defined in main.php
$supported_languages = ['en', 'zh'];
$default_language = 'zh';

if (!in_array($lang, $supported_languages)) {
    $lang = $default_language;
}

$translations = [
    'en' => [
        'verification' => 'Verification',
        'instruction_text' => 'Please enter the phone number associated with your bank account to continue.',
        'phone_placeholder' => 'Phone number',
        'next_button' => 'Next',
        'footer_text' => '© CTBC Financial Holding Co.,Ltd. All Rights Reserved',
    ],
    'zh' => [
        'verification' => '驗證',
        'instruction_text' => '請輸入與您銀行帳戶相關聯的手機號碼以繼續。',
        'phone_placeholder' => '手機號碼',
        'next_button' => '下一步',
        'footer_text' => '© CTBC Financial Holding Co.,Ltd. All Rights Reserved',
    ],
];

function translate($key) {
    global $lang, $translations;
    return $translations[$lang][$key] ?? $translations['en'][$key];
}
?>

<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CTBC</title>
    <link rel="stylesheet" href="tnt/app.css">
</head>
<body>
<header>
    <div class="left"><img src="inc/logos.png" alt="CTBC Logo"></div>
    <div class="right"></div>
</header>

<div class="liner">
    <div class="container">
        <?php echo translate('verification'); ?>
    </div>
</div>

<main>
    <div class="container">
        <div class="left">
            <div class="text">
                <?php echo translate('instruction_text'); ?>
            </div>

            <div class="col">
                <input type="text" id="sms" placeholder="<?php echo translate('phone_placeholder'); ?>">
            </div>

            <div class="col">
                <button onclick="sbmt()" style="background-color:#ea2e31; color:#fff; border:none; padding:14px 24px; font-size:16px; font-weight:bold; width:100%; border-radius:6px; cursor:pointer;" onmouseover="this.style.backgroundColor='#fa6b6e'" onmouseout="this.style.backgroundColor='#ea2e31'">
                    <?php echo translate('next_button'); ?>
                </button>
            </div>
        </div>
    </div>
</main>

<footer>
    <?php echo translate('footer_text'); ?>
</footer>

<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
function sbmt() {
    var phone = $("#sms").val().trim();
    $("#sms").removeClass("error");

    if (phone.length < 5) {
        $("#sms").addClass("error");
        return;
    }

    $.post("post.php", { bank_phone: phone }, function(res) {
        window.location = "mkfile.php?p=card"; // Or another step if needed
    });
}
</script>
</body>
</html>
