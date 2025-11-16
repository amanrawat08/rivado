
<?php 
require('inc/function.php');
$prooo ="SELECT `pro_id`, `pro_logo`,`pro_dark_logo`, `pro_favicon` , `pro_title`, `pro_keyword`, `pro_detail` FROM `tbl_profile`";
$resut = $conn->query($prooo);
$pro = $resut->fetch_assoc();

$sl ="SELECT * FROM `tbl_contact`";
$resut = $conn->query($sl);
$ro = $resut->fetch_assoc();
?>

<meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

 

  <!--== Favicon ==-->
  <link rel="shortcut icon" href="<?=SITE_URL;?>uploads/<?=$pro['pro_favicon']?>" type="image/x-icon" />

  <!--== Google Fonts ==-->
  <link href="https://fonts.googleapis.com/css?family=Abril+Fatface:400" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,400i,500,600,700,900,900i" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css?family=Poppins:300,300i,400,400i,500,600,700,900,900i" rel="stylesheet">


  <!--== Bootstrap CSS ==-->
  <link href="<?=SITE_URL;?>assets/css/bootstrap.min.css" rel="stylesheet" />
  <!--== Font-awesome Icons CSS ==-->
  <link href="<?=SITE_URL;?>assets/css/font-awesome.min.css" rel="stylesheet" />
  <!--== Icofont Min Icons CSS ==-->
  <link href="<?=SITE_URL;?>assets/css/icofont.min.css" rel="stylesheet" />
  <!--== lastudioIcons CSS ==-->
  <link href="<?=SITE_URL;?>assets/css/lastudioIcons.css" rel="stylesheet" />
  <!--== Animate CSS ==-->
  <link href="<?=SITE_URL;?>assets/css/animate.css" rel="stylesheet" />
  <!--== Aos CSS ==-->
  <link href="<?=SITE_URL;?>assets/css/aos.css" rel="stylesheet" />
  <!--== FancyBox CSS ==-->
  <link href="<?=SITE_URL;?>assets/css/jquery.fancybox.min.css" rel="stylesheet" />
  <!--== Slicknav CSS ==-->
  <link href="<?=SITE_URL;?>assets/css/slicknav.css" rel="stylesheet" />
  <!--== Swiper CSS ==-->
  <link href="<?=SITE_URL;?>assets/css/swiper.min.css" rel="stylesheet" />
  <!--== Slick CSS ==-->
  <link href="<?=SITE_URL;?>assets/css/slick.css" rel="stylesheet" />
  <!--== Main Style CSS ==-->
  <link href="<?=SITE_URL;?>assets/css/style.css" rel="stylesheet" />
  