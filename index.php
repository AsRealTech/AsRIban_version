<?php 
ob_start();
    header('location: ./public/', true, 301);
ob_end_flush(); 

$bk_name ="nordivant";
define('WEB_URL', "https://nordivant.com");

?>
<!doctype html>
<html lang="en">


<meta http-equiv="content-type" content="text/html;charset=UTF-8">

<head>
    <title><?= $bk_name;?> - Discover the benefits of a bank account with <?= htmlspecialchars($bk_name); ?> — a trusted financial institution...</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="keywords" content="">
    <meta name="description" content="Open a bank account with <?= htmlspecialchars($bk_name); ?> and enjoy secure online banking, low fees, and 24/7 customer support from a trusted financial institution.">

    <!-- Favicon icon -->
    <link rel="icon" href="<?=WEB_URL;?>/public/favicon.png" type="image/png">

</head>
<body></body>
</html>
        
        
        