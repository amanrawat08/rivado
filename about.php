<?php
require('inc/function.php');
  $about = mysqli_query($conn, "SELECT * FROM `tbl_about` where `ab_status`='1'");
  $abouto = mysqli_fetch_assoc($about);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php if($abouto['meta_title']>0){ ?>
  <title><?= $abouto['meta_title']?> | Rivaado</title>
<?php } else{ ?>
 <title><?= $abouto['ab_title']; ?></title>
<?php } ?>
<meta name="description" content="<?= $abouto['meta_keyword']?>">
<meta name="keywords" content="<?= $abouto['meta_desc']?>">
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
                data-bg-img="<?= SITE_URL ?>uploads/about/<?=  $abouto['ab_broadimage'] ?>" style="background-image: none;"
                data-jarallax-original-styles="background-image: url('<?= SITE_URL ?>uploads/about/<?=  $abouto['ab_broadimage'] ?>');">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="page-title-content content-style2">
                                <h2 class="title">About Us</h2>
                            </div>
                        </div>
                    </div>
                </div>

            </section>

            <section class="divider-area divider-about-area-style2">
                <div class="container">
                    <div class="row">
                        <div class="col-md-6 col-lg-6">
                            <div class="about-inner">
                                <img src="<?= SITE_URL ?>uploads/about/<?= $abouto['ab_image']; ?>" alt="<?= $abouto['ab_alt1']; ?>">

                            </div>
                        </div>
                        <div class="col-md-6 col-lg-6">
                            <div class="divider-about-content">
                                <div class="divider-content">
                                    <h2 class="title"><?= $abouto['ab_title']; ?></h2>
                                    <p><?= $abouto['ab_desc']; ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="extra-content-about">
                            <p><?= $abouto['ab_desclong']; ?></p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="divider-area grey-bg leaders">
                <div class="container">
                    <div class="row mb-5">
                    <div class="section-title stitle-style2 separator-line-top text-center">
              <h5 class="subtitle">Our</h5>
              <h2 class="title">Company Leaders</h2>

            </div>
                    </div>
                    <div class="row align-items-center ">
                        <div class="col-md-4">
                            <div class="leader-img">
                                <img src="<?= SITE_URL ?>uploads/about/<?= $abouto['d_image']; ?>" alt="<?= $abouto['d_alt']; ?>">
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="leader-content">
                                      <h3><?= $abouto['d_name']; ?></h3>
                                      <h6>director</h6>
                                      <p><?= $abouto['d_desc']; ?></p>
                            </div>
                        </div>
                    </div>
                    <!--<div class="divider"></div>-->
                    <!--<div class="row align-items-center ">-->
                       
                    <!--    <div class="col-md-8">-->
                    <!--        <div class="leader-content">-->
                    <!--                  <h3>Name Here...</h3>-->
                    <!--                  <h6>director</h6>-->
                    <!--                  <p>-->
                    <!--                    Lorem ipsum dolor sit, amet consectetur adipisicing elit. Asperiores nisi a illo laborum vero eveniet laudantium nemo, possimus facere eaque nam labore animi ut porro officia. Aspernatur culpa provident minus!-->
                    <!--                    Animi corporis sapiente quasi fugit? Sint, ratione amet cum explicabo quod aliquam saepe ullam error cupiditate doloribus reprehenderit quis hic minus impedit vel commodi numquam inventore, mollitia voluptatibus! Ut, in.-->
                    <!--                    Magni, molestias ut obcaecati perspiciatis quod alias deserunt laboriosam quis qui, mollitia, dolor molestiae? Ut maiores molestiae sint adipisci illum obcaecati porro inventore, corrupti, aliquam magni, ipsam beatae doloremque mollitia?-->
                    <!--                  </p>-->
                    <!--        </div>-->
                    <!--    </div>-->
                    <!--    <div class="col-md-4">-->
                    <!--        <div class="leader-img">-->
                    <!--            <img src="assets/img/team/2.jpg">-->
                    <!--        </div>-->
                    <!--    </div>-->
                    <!--</div>-->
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