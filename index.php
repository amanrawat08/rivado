<?php 
require('inc/function.php');
?>
<?php 
require('inc/function.php');
$sll ="SELECT `pro_id`, `pro_logo`,`pro_dark_logo`, `pro_favicon` , `pro_title`, `pro_keyword`, `pro_detail` FROM `tbl_profile`";
$resutt = $conn->query($sll);
$roo = $resutt->fetch_assoc();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <title><?=$roo['pro_title']?></title>
    <meta name="description" content="<?=$roo['pro_detail']?>">
    <meta name="keywords" content="<?=$roo['pro_keyword']?>">
    <?php
   include('inc/head.php')
  ?>

</head>

<body>

    <!--wrapper start-->
    <div class="wrapper home-default-wrapper">

        <!--== Start Preloader Content ==-->
        <div class="preloader-wrap">
            <div class="preloader">
                <span class="dot"></span>
                <div class="dots">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </div>
        <!--== End Preloader Content ==-->

        <!--== Start Header Wrapper ==-->
        <?php
   include('inc/header.php')
  ?>

        <!--== End Header Wrapper ==-->
<main class="main-content">
 <?php
      $atrc = mysqli_query($conn, "SELECT * FROM `tbl_banner` WHERE `bnr_status`='1' and `bnr_image`!='' ORDER BY `bnr_sort` ASC ");
         if(mysqli_num_rows($atrc)>0){
           ?>
            <!--== Start Hero Area Wrapper ==-->
            <section class="home-slider-area slider-default">
                <div class="home-slider-content">
                    <div class="swiper-container home-slider-container">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <?php while($btrc = mysqli_fetch_array($atrc)){ ?>
                                <!-- Start Slide Item -->
                                <div class="home-slider-item">
                                    <div class="bg-thumb bg-overlay bg-img"
                                        data-bg-img="<?= SITE_URL; ?>uploads/banner/<?= $btrc['bnr_image']; ?>"></div>
                                    <div class="slider-content-area">
                                        <div class="container">
                                            <div class="row align-items-center">
                                                <div class="col-md-8 col-lg-5 m-auto">
                                                    <div class="content">
                                                        <div class="inner-content">
                                                            <h2><?=$btrc['bnr_title']?></h2>
                                                            <p><?=$btrc['bnr_subtitle']?></p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Slide Item -->
                                <?php } ?>
                            </div>

                        </div>
                        <!-- Add Arrows -->
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                        <!-- Add Pagination -->
                        <div class="swiper-pagination"></div>
                    </div>
                </div>
            </section>
            <!--== End Hero Area Wrapper ==-->
<?php } ?>
        
            
    <!--== Start Category Area Wrapper ==-->
    <section class="category-area category-default-area pt-80">
      <div class="container xs-pr-15 xs-pl-15 p-0" data-aos="fade-up" data-aos-duration="1200">
        <div class="row category-masonry-style1">
          <div class="col-md-4">
            <div class="category-item">
              <div class="thumb">
                <img src="https://websitedesigningcompanyindia.in/rivaado/cms/uploads/men_collection/1718344798_c1.jpg" alt="Men">
              </div>
              <div class="content">
                <div class="inner-content">
                  <h4 class="title">Men</h4>
                 >
                  <a href="#" class="btn-theme btn-white btn-border btn-size-sm">View Products</a>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="category-item">
              <div class="thumb">
                <img src="https://websitedesigningcompanyindia.in/rivaado/cms/uploads/women_collection/1718345242_c1a.jpg" alt="Women">
              </div>
              <div class="content">
                <div class="inner-content">
                  <h4 class="title">Women</h4>
                 
                  <a href="#" class="btn-theme btn-white btn-border btn-size-sm">View Products</a>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="category-item">
              <div class="thumb">
                <img src="https://websitedesigningcompanyindia.in/rivaado/cms/uploads/subcategory/1718350401666bf241a81bea3.jpg" alt="Accessories">
              </div>
              <div class="content">
                <div class="inner-content">
                  <h4 class="title">Accessories</h4>
                 
                  <a href="#" class="btn-theme btn-white btn-border btn-size-sm">View Products</a>
                </div>
              </div>
            </div>
          </div>
         
        </div>
      </div>
    </section>
    <!--== End Category Area Wrapper ==-->
    <!--======================--mid-banner---=============-->
    <div class="mid-banner">
        <img src="assets/img/banner-mid.png">
    </div>

            <!---=========About==========-->
            <?php
        $about = mysqli_query($conn, "SELECT * FROM `tbl_about` where `ab_status`='1'");
        $abouts = mysqli_fetch_assoc($about);
        ?>
            <section class="category-area category-style8-area pt-0 d-none">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <div class="section-title stitle-style2 separator-line-top text-center">
                                <h5 class="subtitle">About</h5>
                                <h2 class="title"><?= $abouts['ab_title']; ?></h2>
                                <p><?= $abouts['ab_desc']; ?></p>
                                <div>
                                    <a class="button btn2-new link " href="<?=SITE_URL?>about">Read More<span
                                            class="icon-wrap"></span></a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </section>

            <!---=========About==========-->

 <?php
        $men_collec = mysqli_query($conn, "SELECT * FROM `tbl_men_collection`");
        $men_collecs = mysqli_fetch_assoc($men_collec);
        ?>
            <!-----===========mens============-->
            <section class="collection-area collection-winter-area">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="align-items">
                                <div class="col-left">
                                    <div class="content aos-init aos-animate" data-aos="fade-up"
                                        data-aos-duration="1000">
                                        <div class="section-title">
                                            <h2 class="title"> <?=$men_collecs['title']?> </h2>
                                            <p><?=$men_collecs['desc']?></p>
                                            <a class="button btn2-new link " href="/">View Collection<span
                                                    class="icon-wrap"></span></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-right">
                                    <div class="category-items-style7">
                                        <div class="category-item hover-effect effect-style1 item-one">
                                            <div class="thumb">
                                                <a href="#"><img src="<?= SITE_URL; ?>uploads/men_collection/<?= $men_collecs['image2']; ?>"
                                                        alt="<?= $men_collecs['alt1']; ?>"></a>
                                                <div class="effect-content"></div>
                                            </div>
                                        </div>
                                        <div class="category-item hover-effect effect-style1 item-two">
                                            <div class="thumb">
                                                <a href="#"><img src="<?= SITE_URL; ?>uploads/men_collection/<?= $men_collecs['image']; ?>"
                                                        alt="<?= $men_collecs['alt2']; ?>"></a>
                                                <div class="effect-content"></div>
                                            </div>
                                        </div>
                                        <div class="category-item hover-effect effect-style1 item-three">
                                            <div class="thumb">
                                                <a href="#"><img src="<?= SITE_URL; ?>uploads/men_collection/<?= $men_collecs['image3']; ?>"
                                                        alt="<?= $men_collecs['alt3']; ?>"></a>
                                                <div class="effect-content"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

<?php
$categg = mysqli_query($conn, "SELECT * FROM `tbl_category` WHERE `id`='74' AND `status`='1' ORDER BY `sort` ASC");
if(mysqli_num_rows($categg)>0){
$catdata = mysqli_fetch_assoc($categg);

?>
            <section class="category-area category-default-area products grey-bg">
                <div class="container-fluid">
                    <div class="slider">
                        <?php
                        $subcategg = mysqli_query($conn, "SELECT * FROM `tbl_subcategory` WHERE `category_id`='$catdata[id]' AND `status`='1' ORDER BY `sort` ASC");
                        if(mysqli_num_rows($subcategg)>0){
                        while($subcatdata = mysqli_fetch_assoc($subcategg)){
                        ?>
                        <div class="category-item">
                            <div class="thumb">
                                <img src="<?= SITE_URL; ?>uploads/subcategory/<?= $subcatdata['image']; ?>" alt="<?= $subcatdata['alt']; ?>">
                            </div>
                            <div class="content">
                                <div class="inner-content">
                                    <h4 class="title"><?= $subcatdata['name']; ?></h4>
                                    <a href="<?=SITE_URL?>product/<?=$subcatdata['url']?>" class="btn-theme btn-white btn-border btn-size-sm">View Product</a>
                                </div>
                            </div>
                        </div>
                        <?php } } ?>
                    </div>
                    <div class="row justify-content-center">
                        <div class="col-md-3 col-12 text-center mt-4">
                        <a class="button btn2-new link" href="">Book an Appointment<span class="icon-wrap"></span></a>
                    </div>
                </div>
                </div>


            </section>
            <!-----===========mens============-->
<?php } ?>
            
       <?php
        $women_collec = mysqli_query($conn, "SELECT * FROM `tbl_women_collection`");
        $women_collecs = mysqli_fetch_assoc($women_collec);
        ?>
            
            
            <!-----===========women============-->
            <section class="collection-area collection-winter-area bg-white">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="align-items">
                                <div class="col-right">
                                    <div class="category-items-style7 category-items-style71">
                                        <div class="category-item hover-effect effect-style1 item-one">
                                            <div class="thumb">
                                                <a href="#"><img src="<?= SITE_URL; ?>uploads/women_collection/<?= $women_collecs['image']; ?>"
                                                        alt="<?= $men_collecs['alt1']; ?>"></a>
                                                <div class="effect-content"></div>
                                            </div>
                                        </div>
                                        <div class="category-item hover-effect effect-style1 item-two">
                                            <div class="thumb">
                                                <a href="#"><img src="<?= SITE_URL; ?>uploads/women_collection/<?= $women_collecs['image2']; ?>"
                                                        alt="<?= $men_collecs['alt2']; ?>"></a>
                                                <div class="effect-content"></div>
                                            </div>
                                        </div>
                                        <div class="category-item hover-effect effect-style1 item-three">
                                            <div class="thumb">
                                                <a href="#"><img src="<?= SITE_URL; ?>uploads/women_collection/<?= $women_collecs['image3']; ?>"
                                                        alt="<?= $men_collecs['alt3']; ?>"></a>
                                                <div class="effect-content"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-left">
                                    <div class="content aos-init aos-animate" data-aos="fade-up"
                                        data-aos-duration="1000">
                                        <div class="section-title section-title2">
                                            <h2 class="title"><?=$women_collecs['title']?></h2>
                                            <p><?=$women_collecs['desc']?></p>
                                            <a class="button btn2-new link " href="/">View Collection<span
                                                    class="icon-wrap"></span></a>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </section>


           <?php
$categg = mysqli_query($conn, "SELECT * FROM `tbl_category` WHERE `id`='75' AND `status`='1' ORDER BY `sort` ASC");
if(mysqli_num_rows($categg)>0){
$catdata = mysqli_fetch_assoc($categg);

?>
            <section class="category-area category-default-area products">
                <div class="container-fluid">
                    <div class="slider">
                        <?php
                        $subcategg = mysqli_query($conn, "SELECT * FROM `tbl_subcategory` WHERE `category_id`='$catdata[id]' AND `status`='1' ORDER BY `sort` ASC");
                        if(mysqli_num_rows($subcategg)>0){
                        while($subcatdata = mysqli_fetch_assoc($subcategg)){
                        ?>
                        <div class="category-item">
                            <div class="thumb">
                                <img src="<?= SITE_URL; ?>uploads/subcategory/<?= $subcatdata['image']; ?>" alt="<?= $subcatdata['alt']; ?>">
                            </div>
                            <div class="content">
                                <div class="inner-content">
                                    <h4 class="title"><?= $subcatdata['name']; ?></h4>
                                    <a href="<?=SITE_URL?>product/<?=$subcatdata['url']?>" class="btn-theme btn-white btn-border btn-size-sm">View Product</a>
                                </div>
                            </div>
                        </div>
                        <?php } } ?>
                    </div>
                     <div class="row justify-content-center">
                        <div class="col-md-3 col-12 text-center mt-4">
                        <a class="button btn2-new link" href="">Book an Appointment<span class="icon-wrap"></span></a>
                    </div>
                </div>
                </div>


            </section>
<?php } ?>
            <!-----===========women============-->
            
            <!--== Start Brand Logo Area ==-->
    <div class="brand-logo-area brand-logo-default-area grey-bg pt-0">
      <div class="container">
          <div class="row">
                    <div class="section-title stitle-style2 separator-line-top text-center">
                      <h5 class="subtitle">PREMIUM</h5>
                      <h2 class="title"> FABRIC BRANDS </h2>
                    </div>
                  </div>
        <div class="row align-items-center">
        
                <div class="col-md-2">
                    <div class="brand-logo">
                      <img src="assets/img/11.jpg" alt="Brand-Logo">
                     </div>
                </div>
                <div class="col-md-2">
                  <div class="brand-logo">
                      <img src="assets/img/2.jpg" alt="Brand-Logo">
                     </div>
                </div>
                <div class="col-md-2">
                   <div class="brand-logo">
                      <img src="assets/img/3.jpg" alt="Brand-Logo">
                     </div>
                </div>
                <div class="col-md-2">
                  <div class="brand-logo">
                      <img src="assets/img/4.jpg" alt="Brand-Logo">
                     </div>
                </div>
                 <div class="col-md-2">
                   <div class="brand-logo">
                      <img src="assets/img/5.jpg" alt="Brand-Logo">
                     </div>
                </div>
                <div class="col-md-2">
                  <div class="brand-logo">
                      <img src="assets/img/6.jpg" alt="Brand-Logo">
                     </div>
                </div>
                  <div class="col-md-2">
                    <div class="brand-logo">
                      <img src="assets/img/11.jpg" alt="Brand-Logo">
                     </div>
                </div>
                <div class="col-md-2">
                  <div class="brand-logo">
                      <img src="assets/img/2.jpg" alt="Brand-Logo">
                     </div>
                </div>
                <div class="col-md-2">
                   <div class="brand-logo">
                      <img src="assets/img/3.jpg" alt="Brand-Logo">
                     </div>
                </div>
                <div class="col-md-2">
                  <div class="brand-logo">
                      <img src="assets/img/4.jpg" alt="Brand-Logo">
                     </div>
                </div>
                 <div class="col-md-2">
                   <div class="brand-logo">
                      <img src="assets/img/5.jpg" alt="Brand-Logo">
                     </div>
                </div>
                <div class="col-md-2">
                  <div class="brand-logo">
                      <img src="assets/img/6.jpg" alt="Brand-Logo">
                     </div>
                </div>
              </div>
           
      </div>
    </div>
    <!--== End Brand Logo Area ==-->
    <!--========favric===========-->
    
    <!--== Start Category Area Wrapper ==-->
    <section class="category-area category-arrivals-area pb-80">
      <div class="container">
        <div class="row row-gutter-80 category-items-style11">
          <div class="col-md-6" data-aos="fade-up" data-aos-duration="1000">
            <div class="category-item hover-effect hover-effect2 effect-style1 mb-sm-30">
              <div class="thumb">
                <img src="assets/img/f1.jpg" alt="Moren-Image">
              
                <div class="effect-content"></div>
              </div>
              <div class="content content2">
                <div class="inner-content">
                  <h4 class="title">FINEST FABRIC</h4>
                
                </div>
              </div>
            </div>
          </div>
             <div class="col-md-6" data-aos="fade-up" data-aos-duration="1000">
            <div class="category-item hover-effect hover-effect2 effect-style1 mb-sm-30">
              <div class="thumb">
                <img src="assets/img/f2.jpg" alt="Moren-Image">
              
                <div class="effect-content"></div>
              </div>
              <div class="content content2">
                <div class="inner-content">
                  <h4 class="title">ITALIAN FABRICS</h4>
                
                </div>
              </div>
            </div>
          </div>
          
        </div>
      </div>
    </section>
    <!--== End Category Area Wrapper ==-->
            <!----===============cta===================-->



    <?php
        $cta = mysqli_query($conn, "SELECT * FROM `tbl_cta`");
        $ctas = mysqli_fetch_assoc($cta);
        ?>
            <section class="divider-area bg-overlay2 bg-img d-none" data-bg-img="<?= SITE_URL; ?>uploads/cta/<?= $ctas['image']; ?>"
                style="background-image: url('<?= SITE_URL; ?>uploads/cta/<?= $ctas['image']; ?>'); background-attachment: fixed;">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-8 col-lg-12 m-auto">
                            <div class="divider-content divider-content-style1 aos-init aos-animate" data-aos="fade-up"
                                data-aos-duration="1000">
                                <h2><?= $ctas['title']; ?></h2>
                                <p><?= $ctas['desc']; ?></p>
                                <a class="button btn2-new link" href="<?= $ctas['btn_link']; ?>"><?= $ctas['btn_name']; ?><span class="icon-wrap"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            
            
            
            

         <section class="category-area category-default-area products grey-bg">
                 <div class="row">
                    <div class="section-title stitle-style2 separator-line-top text-center">
                      <h5 class="subtitle">Product</h5>
                      <h2 class="title">accessories</h2>
                    </div>
                  </div>
                <div class="container-fluid">
                    <div class="slider">
                        <?php
                        $subcategg = mysqli_query($conn, "SELECT * FROM `tbl_acc_subcategory` WHERE `status`='1' ORDER BY `sort` ASC");
                        if(mysqli_num_rows($subcategg)>0){
                        while($subcatdata = mysqli_fetch_assoc($subcategg)){
                        ?>
                        <div class="category-item">
                            <div class="thumb">
                                <img src="<?= SITE_URL; ?>uploads/subcategory/<?= $subcatdata['image']; ?>" alt="<?= $subcatdata['alt']; ?>">
                            </div>
                            <div class="content">
                                <div class="inner-content">
                                    <h4 class="title"><?= $subcatdata['name']; ?></h4>
                                    <a href="<?=SITE_URL?>product/<?=$subcatdata['url']?>" class="btn-theme btn-white btn-border btn-size-sm">View Product</a>
                                </div>
                            </div>
                        </div>
                        <?php } } ?>
                    </div>
                     <div class="row justify-content-center">
                        <div class="col-md-3 col-12 text-center mt-4">
                        <a class="button btn2-new link" href="">Book an Appointment<span class="icon-wrap"></span></a>
                    </div>
                </div>
                </div>
            </section>
            <!-----===========mens============-->

<div class="divider-area divider-about-area">
      <div class="container-fluid xs-pr-15 xs-pl-15 p-0">
        <div class="row">
            <div class="col-md-5">
                <img src="assets/img/why-choose.jpg" alt="Moren-Image">
                 
            </div>
          <div class="col-md-7">
            <div class="divider-about-content">
                
              <div class="divider-content aos-init aos-animate" data-aos="fade-up" data-aos-duration="1000">
                <span>Why Choose </span>
                <img class="logo-divider" src="https://websitedesigningcompanyindia.in/rivaado/cms/uploads/logo.svg" alt="Logo">
                 <ul class="why-us-ul">
                     <li>
                         <span class="why-number">01</span>
                         <span>7 Decades of Tailoring Excellence</span>
                     </li>
                     <li >
                         <span class="why-number">02</span>
                         <span>Fastest Turnaround in Calgary for Custom Outfits</span>
                     </li>
                     <li>
                         <span class="why-number">03</span>
                         <span>Designs that Reflect You</span>
                     </li>
                     <li>
                         <span class="why-number">04</span>
                         <span>Offering the World’s Finest Fabrics</span>
                     </li>
                     <li>
                         <span class="why-number">05</span>
                         <span>Exquisite Asian Couture Available</span>
                     </li>
                     <li>
                         <span class="why-number">06</span>
                         <span>Perfect 3 Fs (Unlock the Mystery by Visiting the Store)</span>
                     </li>
                     
                 </ul>
              </div>
              
            </div>
          </div>
        </div>
      </div>
    </div>
         <?php
  $testim = mysqli_query($conn, "SELECT * FROM `tbl_testimonial` where `tt_status`='1' order by `tt_sort` asc");
  if(mysqli_num_rows($testim)>0){
  ?>
            <div class="testi grey-bg pt-0 d-none">
                <div class="container">
                    <div class="row">
                        <div class="section-title stitle-style2 separator-line-top text-center">
                            <h5 class="subtitle">Testimonial</h5>
                            <h2 class="title">What Our Client Says</h2>

                        </div>
                    </div>
                </div>

                <div class="container">
                    <div class="testimonial-area">
                        <div class="testimonial-slider-content">
                            <div class="swiper-container testimonial-slider-container">
                                <div class="swiper-wrapper">
                                    <?php
                                    while($testimo = mysqli_fetch_assoc($testim)){
                                    ?>
                                    <div class="swiper-slide">
                                        <!-- Start Product Item -->
                                        <div class="testimonial-single">

                                            <div class="client-content">
                                                <p><?=$testimo['tt_detail']?></p>
                                            </div>
                                            <div class="client-rating">
                                                <div class="client-thumb">
                                                    <img src="<?=SITE_URL?>uploads/testimonial/<?=$testimo['tt_image']?>" alt="<?=$testimo['tt_alt']?>">
                                                </div>
                                                <span>
                                                    <ul>
                                                        <?php if($testimo['tt_location']=='1'){ ?>
                                                        <i class="lastudioicon-star-rate-1"></i>
                                                        <?php } ?>
                                                        <?php if($testimo['tt_location']=='2'){ ?>
                                                        <i class="lastudioicon-star-rate-1"></i>
                                                        <i class="lastudioicon-star-rate-1"></i>
                                                        <?php } ?>
                                                        <?php if($testimo['tt_location']=='3'){ ?>
                                                        <i class="lastudioicon-star-rate-1"></i>
                                                        <i class="lastudioicon-star-rate-1"></i>
                                                        <i class="lastudioicon-star-rate-1"></i>
                                                        <?php } ?>
                                                        <?php if($testimo['tt_location']=='4'){ ?>
                                                        <i class="lastudioicon-star-rate-1"></i>
                                                        <i class="lastudioicon-star-rate-1"></i>
                                                        <i class="lastudioicon-star-rate-1"></i>
                                                        <i class="lastudioicon-star-rate-1"></i>
                                                        <?php } ?>
                                                        <?php if($testimo['tt_location']=='5'){ ?>
                                                        <i class="lastudioicon-star-rate-1"></i>
                                                        <i class="lastudioicon-star-rate-1"></i>
                                                        <i class="lastudioicon-star-rate-1"></i>
                                                        <i class="lastudioicon-star-rate-1"></i>
                                                        <i class="lastudioicon-star-rate-1"></i>
                                                        <?php } ?>
                                                    </ul>
                                                    <div class="client-info">
                                                        <div class="desc">
                                                            <h4 class="name"><?=$testimo['tt_name']?></h4>
                                                        </div>
                                                    </div>
                                                </span>
                                            </div>

                                        </div>
                                        <!-- End Product Item -->
                                    </div>
                                    <?php } ?>

                                </div>
                                <!-- Add Arrows -->
                                <div class="swiper-button-prev"></div>
                                <div class="swiper-button-next"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
<?php } ?>
            <!---=====================cta================-->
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