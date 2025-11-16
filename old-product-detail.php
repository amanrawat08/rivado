<?php 
require('inc/function.php');
if(isset($_GET['purl'])){
    $purl = $_GET['purl'];
    $productt = mysqli_query($conn, "SELECT * FROM `tbl_product` WHERE `url`='$purl' and `status`='1'");
    if(mysqli_num_rows($productt)>0){
        $product = mysqli_fetch_assoc($productt);
        $procat = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM `tbl_category` WHERE `id`='$product[category_id]' and `status`='1' order by `sort` asc"));
        $prosubcat = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM `tbl_subcategory` WHERE `id`='$product[subcategory_id]' and `status`='1' order by `sort` asc"));
    }else{
        $product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM `tbl_acc_product` WHERE `url`='$purl' and `status`='1'"));  
        $procat = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM `tbl_acc_category` WHERE `id`='$product[category_id]' and `status`='1' order by `sort` asc"));
        $prosubcat = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM `tbl_acc_subcategory` WHERE `id`='$product[subcategory_id]' and `status`='1' order by `sort` asc"));
    }
}else{
header('location:'.SITE_URL.'404.php');
}
?>

<!DOCTYPE html>
<html lang="en">



<head>
    <?php if($product['metatag']>0){ ?>
          <title><?= $product['metatag']?> | Rivaado</title>
    <?php } else{ ?>
          <title><?= $product['name']; ?> | Rivaado</title>
    <?php } ?>
    <meta name="description" content="<?=$product['metadesc']?>">
    <meta name="keywords" content="<?=$product['keyword']?>">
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
            <section class="container">
                <div class="product-area shop-single-product ">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="single-product-slider">
                                <div class="product-dec-slider-right">
                                    <div class="single-product-thumb">
                                        <div class="single-product-thumb-slider">
                                            <?php if($product['images']>0){
                                               $explode = explode(',',$product['images']);
                                               foreach($explode as $key => $img){
                                               ?>
                                            <div class="zoom zoom-hover">
                                                <div class="thumb-item">
                                                    <a class="lightbox-image" data-fancybox="gallery"
                                                        href="<?=SITE_URL?>uploads/product/<?=$img?>">
                                                        <img src="<?=SITE_URL?>uploads/product/<?=$img?>" alt="Image-HasTech">
                                                    </a>
                                                </div>
                                            </div>
                                           <?php } } else{ ?>
                                            <div class="zoom zoom-hover">
                                                <div class="thumb-item">
                                                    <a class="lightbox-image" data-fancybox="gallery"
                                                        href="<?=SITE_URL?>uploads/product/<?=$product['image']?>">
                                                        <img src="<?=SITE_URL?>uploads/product/<?=$product['image']?>" alt="<?=$product['image_alt']?>">
                                                    </a>
                                                </div>
                                            </div>
                                            <?php } ?>
                                        </div>
                                        <?php if($product['images']>0){
                                               $explode = explode(',',$product['images']);
                                               foreach($explode as $key => $img){
                                               ?>
                                        <div class="product-gallery-actions">
                                            <a class="lightbox-image" data-fancybox="gallery"
                                                href="<?=SITE_URL?>uploads/product/<?=$img?>">
                                                <i class="lastudioicon-full-screen"></i>
                                            </a>
                                        </div>
                                        <?php } } else{ ?>
                                        <div class="product-gallery-actions">
                                            <a class="lightbox-image" data-fancybox="gallery"
                                                href="<?=SITE_URL?>uploads/product/<?=$product['image']?>">
                                                <i class="lastudioicon-full-screen"></i>
                                            </a>
                                        </div>
                                        <?php } ?>
                                        
                                        
                                    </div>
                                </div>
                                <div class="product-dec-slider-left">
                                    <div class="single-product-nav">
                                        <div class="single-product-nav-slider">
                                            <?php if($product['images']>0){
                                               $explode = explode(',',$product['images']);
                                               foreach($explode as $key => $img){
                                               ?>
                                            <div class="nav-item">
                                                <img src="<?=SITE_URL?>uploads/product/<?=$img?>" alt="Image-HasTech">
                                            </div>
                                            <?php } } else{ ?>
                                            <div class="nav-item">
                                                <img src="<?=SITE_URL?>uploads/product/<?=$product['image']?>" alt="<?=$product['image_alt']?>">
                                            </div>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="single-product-info">
                                <h4 class="title"><?=$product['name']?></h4>

                                <p class="product-desc"><?=$product['shortdesc']?></p>

                                <div class="product-ratting">
                                    <?php if($product['sku']>0){ ?>
                                    <div class="product-sku">
                                        SKU: <span><?=$product['sku']?></span>
                                    </div>
                                    <?php } ?>
                                </div>
                                <div class="product-categorys">
                                    <?php if($procat['name']>0){ ?>
                                    <div class="product-category">
                                        Category: <span><?=$procat['name']?></span>
                                    </div>
                                    <?php } ?>
                                </div>
                                <div class="product-categorys">
                                    <?php if($prosubcat['name']>0){ ?>
                                    <div class="product-category">
                                        Subcategory: <span><?=$prosubcat['name']?></span>
                                    </div>
                                    <?php } ?>
                                </div>
                                
                                <!--<div class="widget">-->
                                <!--    <h3 class="title">Tags:</h3>-->
                                <!--    <div class="widget-tags">-->
                                <!--        <ul>-->
                                <!--            <li><a href="shop.html">Blazer,</a></li>-->
                                <!--            <li><a href="shop.html">Fashion,</a></li>-->
                                <!--            <li><a href="shop.html">wordpress,</a></li>-->
                                <!--        </ul>-->
                                <!--    </div>-->
                                <!--</div>-->
                                <div class="product-social-info">
                                    <?php if($ro['con_instagram']>''){ ?><li class="list-inline-item"><a href="<?=$ro['con_instagram']?>" target="_blank"><span class="lastudioicon-b-instagram"></span></a></li><?php } ?>
                                    <?php if($ro['con_facebook']>''){ ?><li class="list-inline-item"><a href="<?=$ro['con_facebook']?>" target="_blank"><span class="lastudioicon-b-facebook"></span></a></li><?php } ?>
                                    <?php if($ro['con_linkedin']>''){ ?><li class="list-inline-item"><a href="<?=$ro['con_youtube']?>" target="_blank"><span class="lastudioicon-b-youtube"></span></a></li><?php } ?>
                                    <?php if($ro['con_whatsaap']>''){ ?><li class="list-inline-item"><a href="https://wa.me/<?=$ro['con_whatsaap']?>" target="_blank"><span class="lastudioicon-b-whatsapp"></span></a></li><?php } ?>
                 
                                </div>
                                <div class="quick-product-action">
                                    <div class="action-top">

                                        <button class="button btn2-new link mt-5 enquire-btn btn-search-menu">Enquire Now<span
                                                class="icon-wrap"></span></button>

                                        <button class="button btn2-new link mt-5">Visit Our Store<span
                                                class="icon-wrap"></span></button>
                                        
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!--== End Shop Area ==-->
 <?php
$produ = mysqli_query($conn, "SELECT * FROM `tbl_acc_product` WHERE `status`='1' AND `category_id`='{$procat['id']}' ORDER BY sort ASC");
$product_count = mysqli_num_rows($produ);

if ($product_count > 4) {
    ?>
    <!--== Start Products Area Wrapper ==-->
    <section class="product-area related-products-area grey-bg">
        <div class="container">
            <div class="row">
                <div class="section-title stitle-style2 separator-line-top text-center">
                    <h5 class="subtitle"><?=$procat['name']?></h5>
                    <h2 class="title">Related Products</h2>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="swiper-container product4-slider-container">
                        <div class="swiper-wrapper">
                           <?php
                                while ($products = mysqli_fetch_assoc($produ)) {
                                    ?>
                                    <div class="swiper-slide">
                                        <!-- Start Product Item -->
                                        <div class="product-item">
                                            <div class="product-thumb">
                                                <a href="<?= SITE_URL ?>product/<?= $products['url'] ?>">
                                                    <img src="<?= SITE_URL ?>uploads/product/<?= $products['image'] ?>" alt="<?= $products['image_alt'] ?>">
                                                    <span class="thumb-overlay"></span>
                                                </a>
                                            </div>
                                            <div class="product-info info-style3">
                                                <div class="content-inner">
                                                    <h4 class="title"><a href="<?= SITE_URL ?>product/<?= $products['url'] ?>"><?= $products['name'] ?></a></h4>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Product Item -->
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
    <?php
} else {
    $produ = mysqli_query($conn, "SELECT * FROM `tbl_product` WHERE `status`='1' AND `category_id`='{$procat['id']}' ORDER BY sort ASC");
    $product_count = mysqli_num_rows($produ);

    if ($product_count > 4) {
        ?>
        <!--== Start Products Area Wrapper ==-->
        <section class="product-area related-products-area grey-bg">
            <div class="container">
                <div class="row">
                    <div class="section-title stitle-style2 separator-line-top text-center">
                        <h5 class="subtitle"><?=$procat['name']?></h5>
                        <h2 class="title">Related Products</h2>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="swiper-container product4-slider-container">
                            <div class="swiper-wrapper">
                               <?php
                                    while ($products = mysqli_fetch_assoc($produ)) {
                                        ?>
                                        <div class="swiper-slide">
                                            <!-- Start Product Item -->
                                            <div class="product-item">
                                                <div class="product-thumb">
                                                    <a href="<?= SITE_URL ?>product/<?= $products['url'] ?>">
                                                        <img src="<?= SITE_URL ?>uploads/product/<?= $products['image'] ?>" alt="<?= $products['image_alt'] ?>">
                                                        <span class="thumb-overlay"></span>
                                                    </a>
                                                </div>
                                                <div class="product-info info-style3">
                                                    <div class="content-inner">
                                                        <h4 class="title"><a href="<?= SITE_URL ?>product/<?= $products['url'] ?>"><?= $products['name'] ?></a></h4>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- End Product Item -->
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
        <?php
    }
}
?>

            <!--== End Products Area Wrapper ==-->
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