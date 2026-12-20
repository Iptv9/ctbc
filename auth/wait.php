<?php 
require '../main.php';
?>
<!DOCTYPE html>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Loading</title>
  <style>
    * {
      box-sizing: border-box;
    }

    html, body {
      margin: 0;
      padding: 0;
      height: 100%;
      background-color: #ffffff;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .container {
      text-align: center;
    }

    .logo {
      max-width: 200px;
      width: 50%;
      height: auto;
      margin-bottom: 20px;
    }

    .loader {
      max-width: 100px;
      width: 100%;
      height: auto;
    }
  </style>
</head>
<body>
  <div class="container">
    <img src="tnt/app_load.gif" alt="Loading..." class="loader" />
  </div>
</body>
</html>
<script src="res/jq.js"></script>

<script>
 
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