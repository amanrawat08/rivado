<?php require('inc/function.php'); 
$breadcrumb = mysqli_query($conn, "SELECT * FROM `tbl_breadcrumb` where `brd_status`='1' and `brd_id`='2'");
$breadcrumbs = mysqli_fetch_assoc($breadcrumb);
?> 
<!DOCTYPE html>
<html lang="en">
<head>
    <title><?= $breadcrumbs['metatag']; ?></title>
    <meta name="description" content="<?= $breadcrumbs['metakeyword']?>">
    <meta name="keywords" content="<?= $breadcrumbs['metadesc']?>">
    <?php
   include('inc/head.php')
  ?>
</head>

<body>

    <!--wrapper start-->
    <div class="wrapper home-default-wrapper">

        <!--== Start Header Wrapper ==-->
        <?php
   include('inc/header.php')
  ?>

        <!--== End Header Wrapper ==-->

        <main class="main-content">
            <section class="page-title-area bg-img bg-overlay-black2-5 bg-parallax" data-speed="1.1"
                data-bg-img="<?=SITE_URL?>uploads/breadcrumb/<?=$breadcrumbs['brd_image']?>" style="background-image: none;"
                data-jarallax-original-styles="background-image: url('<?=SITE_URL?>uploads/breadcrumb/<?=$breadcrumbs['brd_image']?>');">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="page-title-content content-style2">
                                <h2 class="title">Contact Us</h2>
                            </div>
                        </div>
                    </div>
                </div>

            </section>

            <section class="contact-area">
                <div class="container">
                    <div class="row">
                        <div class=" col-lg-6">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="section-title">
                                        <h2 class="title">Get In Touch With Us</h2>
                                    </div>
                                </div>
                            </div>
                            <div class="contact-form">
                                <form class="contact-form-wrapper form-style" id="contact-form"
                                    action="http://whizthemes.com/mail-php/raju/arden/mail.php" method="post">
                                    <div class="row">

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <input class="form-control" type="text" name="con_name"
                                                    placeholder="Name*">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <input class="form-control" type="email" name="con_email"
                                                    placeholder="Email*">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <input class="form-control" type="text" name="con_phone"
                                                    placeholder="Phone Number">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group mb-0">
                                                <textarea class="form-control textarea" name="con_message"
                                                    placeholder="How can we help?"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group mb-0 mt-5 text-center">
                                                <button class="button btn2-new link ">Submit<span
                                                        class="icon-wrap"></span></button>

                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <!-- Message Notification -->
                                <div class="form-message"></div>
                            </div>
                        </div>
                        <div class=" col-lg-6">
                            <div class="contact-info-wrapper">
                                <div class="section-title">
                                    <h2 class="title">Get info</h2>
                                </div>




                                <div class="contact-page__left">

                                    <div class="row cont-side-left">
                                        <div class="col-xl-10 col-lg-10 col-sm">
                                            <div class="contact-detail-box">
                                                <div class="contact-icon">
                                                    <i class="lastudioicon lastudioicon-phone-call-2"></i>
                                                </div>
                                                <div class="contact-detail-contain">
                                                    <p><?=$ro['con_phone1']?></p>
                                                    <p><?=$ro['con_phone2']?></p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-10 col-lg-10 col-sm">
                                            <div class="contact-detail-box">
                                                <div class="contact-icon">
                                                    <i class="lastudioicon lastudioicon-mail"></i>
                                                </div>
                                                <div class="contact-detail-contain">
                                                    <p><?=$ro['con_email1']?></p>
                                                    <p><?=$ro['con_email2']?></p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-10 col-lg-10 col-sm">
                                            <div class="contact-detail-box">
                                                <div class="contact-icon">
                                                    <i class="lastudioicon lastudioicon-pin-3-2"></i>
                                                </div>
                                                <div class="contact-detail-contain">
                                                    <p><?=$ro['con_address']?></p>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section>
                <div class="container">
            <iframe src="<?=$ro['con_map']?>" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            </section>


        </main>

        <!--== Start Footer Area Wrapper ==-->
        <?php
   include('inc/footer.php')
  ?>

        <!--== End Footer Area Wrapper ==-->


    </div>

    <!--=======================Javascript============================-->
    <?php
   include('inc/footer-data.php')
  ?>


</body>



</html>