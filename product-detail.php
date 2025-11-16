<?php 
require('inc/function.php');
if(isset($_GET['purl'])){
    $purl = $_GET['purl'];
    
    $productt = mysqli_query($conn, "SELECT * FROM `tbl_subcategory` WHERE `url`='$purl' and `status`='1'");
    if(mysqli_num_rows($productt)>0){
        $product = mysqli_fetch_assoc($productt);
        
        $procat = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM `tbl_category` WHERE `id`='$product[category_id]' and `status`='1' order by `sort` asc"));
        $prod = mysqli_query($conn, "SELECT * FROM `tbl_product` WHERE `category_id`='$procat[id]' and `status`='1'");
        $prods = mysqli_query($conn, "SELECT * FROM `tbl_product` WHERE `category_id`='$procat[id]' and `status`='1'");
    }else{
        $product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM `tbl_acc_subcategory` WHERE `url`='$purl' and `status`='1'"));  
        $procat = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM `tbl_acc_category` WHERE `id`='$product[category_id]' and `status`='1' order by `sort` asc"));
        $prod = mysqli_query($conn, "SELECT * FROM `tbl_acc_product` WHERE `category_id`='$procat[id]' and `status`='1'");
        $prods = mysqli_query($conn, "SELECT * FROM `tbl_product` WHERE `category_id`='$procat[id]' and `status`='1'");
    }
}else{
header('location:'.SITE_URL.'404.php');
}
?>

<!DOCTYPE html>
<html lang="en">



<head>
    <?php if($product['title']>0){ ?>
          <title><?= $product['title']?> | Rivaado</title>
    <?php } else{ ?>
          <title><?= $product['name']; ?> | Rivaado</title>
    <?php } ?>
    <meta name="description" content="<?=$product['metadesc']?>">
    <meta name="keywords" content="<?=$product['keyword']?>">
    <?php
   include('inc/head.php')
  ?>
  <style>
      .product-item {
    margin-bottom: 9px;
}
.product-item .product-thumb{
    padding:0;
}
  </style>

</head>

<body>

    <!--wrapper start-->
    <div class="wrapper home-default-wrapper">


        <!--== Start Header Wrapper ==-->
        <?php
   include('inc/header.php')
  ?>

        <!--== End Header Wrapper ==-->

        <main class="main-content site-wrapper-reveal">
            <?php if($product['breadcrumb']>0){ ?>
            <section class="page-title-area bg-img bg-overlay-black2-5 bg-parallax" data-speed="1.1"
                data-bg-img="<?=SITE_URL?>uploads/product/<?=$product['breadcrumb']?>" style="background-image: none;"
                data-jarallax-original-styles="background-image: url(&quot;<?=SITE_URL?>uploads/product/<?=$product['breadcrumb']?>&quot;);">
            <?php }else{ ?>
            <section class="page-title-area bg-img bg-overlay-black2-5 bg-parallax" data-speed="1.1"
                data-bg-img="<?=SITE_URL?>assets/img/photos/bg-page2.jpg" style="background-image: none;"
                data-jarallax-original-styles="background-image: url(&quot;<?=SITE_URL?>uploads/product/<?=$product['breadcrumb']?>&quot;);">
            <?php } ?>
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="page-title-content content-style2">
                                <h2 class="title"><?= $product['name'] ?></h2>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            
            
            
            
<!--== Start Shop Area ==-->
                
    <section class="collection-area collection-winter-area bg-white product_about">
        <div class="container">
            <div class="row">
                
                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-xs-4 col-4">
                            
                    <div class="category-items-style7- category-items-style71">
                                
                        <div class="category-item hover-effect effect-style1 item-one">
                            <div class="thumb">
                                <a href="#">
                                    <img src="<?=SITE_URL?>uploads/subcategory/<?=$product['image']?>" alt="<?=$product['image_alt']?>">
                                </a>
                                <div class="effect-content"></div>
                            </div>
                        </div>
                               
                    </div>
                            
                </div>
                        
                <div class="col-xl-8 col-lg-8 col-md-8 col-sm-8 col-xs-8 col-8">
                    <div class="content aos-init aos-animate flex-column" data-aos="fade-up" data-aos-duration="1000">
                        <div class="section-title section-title2">
                            <h2 class="title"><?=$product['name']?></h2>
                            <div><?=$product['desc']?></div>
                        </div>
                    <div class="d-flex me-auto" >
                        <div class="quick-product-action">
                            <div class="action-top">
                                <button class="button btn2-new link mt-5 enquire-btn btn-search-menu">Enquire Now<span class="icon-wrap"></span></button>
                                <button class="button btn2-new link mt-5">Visit Our Store<span class="icon-wrap"></span></button>
                            </div>
                        </div>
                    </div>    
                        
                    </div>
                    
                   
                    
                    
                </div>
                        
            </div>
        </div>
    </section>
    
    
    
       <section class="product-area related-products-area grey-bg pb-0">
        <div class="container">
            <div class="row">
               <?php
                    while ($products = mysqli_fetch_assoc($prod)) {
                        ?>
                        <div class="col-lg-2">
                            <div class="product-item">
                                <div class="product-thumb">
                                    <a  href="https://websitedesigningcompanyindia.in/rivaado/cms/assets/img/1.jpg" data-fancybox="gallery" data-caption="<?= $products['image_alt'] ?>">
                                        <img src="https://websitedesigningcompanyindia.in/rivaado/cms/assets/img/1.jpg" alt="<?= $products['image_alt'] ?>">
                                        <span class="thumb-overlay"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                ?>
            </div>
        </div>
    </section>
    
    
    <section class="product-area related-products-area grey-bg pb-0 d-none">
        <div class="container">
         
            <div class="row">
                <div class="col-12">
                    <div class="swiper-container product4-slider-container">
                        <div class="swiper-wrapper">
                           <?php
                                while ($products = mysqli_fetch_assoc($prod)) {
                                    ?>
                                    <div class="swiper-slide">
                                        <div class="product-item">
                                            <div class="product-thumb">
                                                <a  href="https://websitedesigningcompanyindia.in/rivaado/cms/assets/img/1.jpg" data-fancybox="gallery" data-caption="<?= $products['image_alt'] ?>">
                                                    <img src="https://websitedesigningcompanyindia.in/rivaado/cms/assets/img/1.jpg" alt="<?= $products['image_alt'] ?>">
                                                    <span class="thumb-overlay"></span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    
     <section class="product-area related-products-area grey-bg pb-0 d-none">
        <div class="container">
         
            <div class="row">
                <div class="col-12">
                    <div class="swiper-container product4-slider-container_1">
                        <div class="swiper-wrapper">
                           <?php
                                while ($products = mysqli_fetch_assoc($prods)) {
                                    ?>
                                    <div class="swiper-slide">
                                        <div class="product-item">
                                            <div class="product-thumb">
                                                <a  href="https://websitedesigningcompanyindia.in/rivaado/cms/assets/img/1.jpg" data-fancybox="gallery" data-caption="<?= $products['image_alt'] ?>">
                                                    <img src="https://websitedesigningcompanyindia.in/rivaado/cms/assets/img/1.jpg" alt="<?= $products['image_alt'] ?>">
                                                    <span class="thumb-overlay"></span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

          
            <!--== End Products Area Wrapper ==-->
<!--Carousel End Here-->
            
            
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