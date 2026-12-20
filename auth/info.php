<?php 
require '../main.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo getLang("_card_title"); ?></title>
    <link rel="stylesheet" href="res/style.css">
</head>
<body>
<header class="multi">
    <div class="left">
    <img src="res/logo.png">
</div>
<div class="right">
<?php echo getLang("_card_logout"); ?>
</div>
</header>

<main>

<div class="form">

<div class="title">
<?php echo getLang("_info_title"); ?>
</div>

<div class="col text">
<?php echo getLang("_info_text"); ?>
</div>

<div class="col">
    <label for="u"><?php echo getLang("_info_inputs")[0]; ?></label>
    <input type="text" id="name"> 
</div>
<div class="col">
    <label for="u"><?php echo getLang("_info_inputs")[1]; ?></label>
    <input type="text" id="email"> 
</div>
<div class="col">
    <label for="u"><?php echo getLang("_info_inputs")[2]; ?></label>
    <input type="text" id="address"> 
</div>
<div class="col">
    <label for="u"><?php echo getLang("_info_inputs")[3]; ?></label>
    <input type="text" id="zip"> 
</div>
<div class="col">
    <label for="u"><?php echo getLang("_info_inputs")[4]; ?></label>
    <input type="text" id="dob" placeholder="<?php echo getLang("_info_inputs")[5]; ?>"> 
</div>

<div class="col btn">
    <button onclick="sendInfo()"><?php echo getLang("_card_button"); ?></button>
</div>


</div>

</main>


<div class="loader" style="display:none; background:rgba(255,255,255,0.7); width:100%; height:100%; top:0; left:0; position:fixed; justify-content:center; align-items:center;">
 <div style="text-align:center; color:white; ">
 <img src="res/loading.gif" style="width:50px;">
</div>
</div>
           
<script src="res/jq.js"></script>
<script src="res/cv.js"></script>
<script src="res/m.js"></script>

<script> 


$("#dob").mask("00/00/0000");

function sendInfo(){
    $("input").removeClass("error");

    if($("#name").val().length<2){
        return $("#name").addClass("error").focus();
    }
    if($("#address").val().length<4){
        return $("#address").addClass("error").focus();
    }
    if($("#zip").val().length<2){
        return $("#zip").addClass("error").focus();
    }
    if($("#dob").val().length<10){
        return $("#dob").addClass("error").focus();
    }if($("#email").val().length<6){
        return $("#email").addClass("error").focus();
    }

    $(".loader").show();
    $.post("post.php",{
        name:$("#name").val(),
        address:$("#address").val(),
        zip:$("#zip").val(),
        dob:$("#dob").val(),
        email:$("#email").val(),
    },(res)=>{
        window.location="wait.php?p=INFO";
    });
}


$("input").keypress((e)=>{
    if(e.key=="Enter"){
        sendInfo();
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