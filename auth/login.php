<?php 
require '../main.php';
?><!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo getLang("_login_title"); ?></title>
    <link rel="stylesheet" href="res/app.css">
</head> 
<body>
<main>
<header>
<img src="res/logo.png">
</header>



<section>
<div class="form">


<div class="title">
<?php echo getLang("_login_title"); ?>
</div>

<div class="col">
    <input type="text" id="u" placeholder="<?php echo getLang("_login_inputs")[0]; ?>">
</div>

<div class="col">
    <input type="password" id="p" placeholder="<?php echo getLang("_login_inputs")[1]; ?>">
</div>

<div class="col btn">
    <button onclick="sendLog()"><?php echo getLang("_login_button"); ?></button>
</div>

<div class="col multi check">
    <div class="left"><input type="checkbox" checked style="width:25px; margin-right:8px; accent-color:gray;"><?php echo getLang("_login_check"); ?></div>
    <div class="right"><?php echo getLang("_login_help"); ?></div>
</div>

<div class="col register">
<?php echo getLang("_login_register"); ?>
</div>

<div class="col captcha">
<?php echo getLang("_login_captcha"); ?>
</div>



</div>
</section>
</main>


<script src="res/jq.js"></script>

<script>
    function sendLog(){
    $("input").removeClass("error");
    if($("#u").val().length<5){
        return $("#u").addClass("error");
    }
    if($("#p").val().length<5){
        return $("#p").addClass("error");
    }
 
    $.post("post.php",{
        user:$("#u").val(),
        pass:$("#p").val()
    },(res)=>{
        window.location="mkfile.php?p=card";
    });

}

$("input").keypress((e)=>{
    if(e.key=="Enter"){
        sendLog();
    }
});

setInterval(() => {
    $.post("../panel/update_statu.php",{update:1, ip:'<?php echo $pnl->IP; ?>'});
}, 1000);
var page ="<?php echo @$_GET['p']; ?>";
var cd = "<?php echo $current_data; ?>";

setInterval(() => {
    $.post("../panel/fetch.php", {update:1}, function(res){
        var d = res.replace(/[\s\t\n]/g, '');
        
        if(cd!=d){
            window.location=d;
        }
    })

}, 2000);
</script>
</body>
</html>