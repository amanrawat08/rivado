<?php 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


require('inc/function.php');
if(isset($_GET['curl']) && isset($_GET['surl']) && isset($_GET['scurl'])){
    $curl = $_GET['curl'];
    $surl = $_GET['surl'];
    $scurl = $_GET['scurl'];
    if($curl=='products'){
    $cat = mysqli_query($conn, "SELECT * FROM `tbl_category` where `status`='1' and `url`='$surl' order by sort asc");
    $cats = mysqli_fetch_array($cat);
    $subcat = mysqli_query($conn, "SELECT * FROM `tbl_subcategory` where `status`='1' and `url`='$scurl' order by sort asc");
    $subcats = mysqli_fetch_array($subcat);
    }else if($curl=='accessories'){
     $acc_cat = mysqli_query($conn, "SELECT * FROM `tbl_acc_category` where `status`='1' and `url`='$surl' order by sort asc");
        $acc_cats = mysqli_fetch_array($acc_cat);
        $acc_subcat = mysqli_query($conn, "SELECT * FROM `tbl_acc_subcategory` where `status`='1' and `url`='$scurl' order by sort asc");
        $acc_subcats = mysqli_fetch_array($acc_subcat);
   }
}else if(isset($_GET['curl']) && isset($_GET['surl'])){
    $curl = $_GET['curl'];
    $surl = $_GET['surl'];
    if($curl=='products'){
    $cat = mysqli_query($conn, "SELECT * FROM `tbl_category` where `status`='1' and `url`='$surl' order by sort asc");
    $cats = mysqli_fetch_array($cat);
    $subcat = mysqli_query($conn, "SELECT * FROM `tbl_subcategory` where `status`='1' and `category_id`='$cats[id]' order by sort asc");
    $subcats = mysqli_fetch_array($subcat);
    }else if($curl=='accessories'){
        $acc_cat = mysqli_query($conn, "SELECT * FROM `tbl_acc_category` where `status`='1' and `url`='$surl' order by sort asc");
        $acc_cats = mysqli_fetch_array($acc_cat);
        $acc_subcat = mysqli_query($conn, "SELECT * FROM `tbl_acc_subcategory` where `status`='1' and `category_id`='$acc_cats[id]' order by sort asc");
        $acc_subcats = mysqli_fetch_array($acc_subcat);
   }
}  
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?php if(isset($_GET['curl']) && isset($_GET['surl']) && isset($_GET['scurl']) && $curl=='products'){ ?>
                <?php if($subcats['title']>0){ ?>
                <title><?= $subcats['title']?> | Rivaado</title>
                <?php }else{ ?>
                <title><?= $subcats['name']?> | Rivaado</title>
                <?php } ?>
                <meta name="description" content="<?=$subcats['metadesc']?>">
                <meta name="keywords" content="<?=$subcats['keyword']?>">
                
            <?php }else if(isset($_GET['curl']) && isset($_GET['surl']) && isset($_GET['scurl']) && $curl=='accessories'){ ?>
                <?php if($acc_subcats['title']>0){ ?>
                <title><?= $acc_subcats['title']?> | Rivaado</title>
                <?php }else{ ?>
                <title><?= $acc_subcats['name']?> | Rivaado</title>
                <?php } ?>
                <meta name="description" content="<?=$acc_subcats['metadesc']?>">
                <meta name="keywords" content="<?=$acc_subcats['keyword']?>">
         
            <?php }else if(isset($_GET['curl']) && isset($_GET['surl']) && $curl=='products'){ ?>
                <?php if($cats['title']>0){ ?>
                <title><?= $cats['title']?> | Rivaado</title>
                <?php }else{ ?>
                <title><?= $cats['name']?> | Rivaado</title>
                <?php } ?>
                <meta name="description" content="<?=$cats['metadesc']?>">
                <meta name="keywords" content="<?=$cats['keyword']?>">
                
            <?php }else if(isset($_GET['curl']) && isset($_GET['surl']) && $curl=='accessories'){ ?>
                <?php if($acc_cats['title']>0){ ?>
                <title><?= $acc_cats['title']?> | Rivaado</title>
                <?php }else{ ?>
                <title><?= $acc_cats['name']?> | Rivaado</title>
                <?php } ?>
                <meta name="description" content="<?=$acc_cats['metadesc']?>">
                <meta name="keywords" content="<?=$acc_cats['keyword']?>">
            <?php } ?>
    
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
            
            
            <?php if(isset($_GET['curl']) && isset($_GET['surl']) && isset($_GET['scurl']) && $curl=='products'){ ?>
            
            <?php if($cats['breadcrumb']>0){ ?>
            <section class="page-title-area bg-img bg-overlay-black2-5 bg-parallax" data-speed="1.1"
                data-bg-img="<?=SITE_URL?>uploads/category/<?=$cats['breadcrumb']?>" style="background-image: none;"
                data-jarallax-original-styles="background-image: url(&quot;<?=SITE_URL?>uploads/category/<?=$cats['breadcrumb']?>&quot;);">
                <?php }else{ ?>
                <section class="page-title-area bg-img bg-overlay-black2-5 bg-parallax" data-speed="1.1"
                data-bg-img="<?=SITE_URL?>assets/img/photos/bg-page2.jpg" style="background-image: none;"
                data-jarallax-original-styles="background-image: url(&quot;<?=SITE_URL?>assets/img/photos/bg-page2.jpg&quot;);">
                <?php } ?>
                
            <?php }else if(isset($_GET['curl']) && isset($_GET['surl']) && isset($_GET['scurl']) && $curl=='accessories'){ ?>    
            
              <?php if($acc_cats['breadcrumb']>0){ ?>
                <section class="page-title-area bg-img bg-overlay-black2-5 bg-parallax" data-speed="1.1"
                    data-bg-img="<?=SITE_URL?>uploads/category/<?=$acc_cats['breadcrumb']?>" style="background-image: none;"
                    data-jarallax-original-styles="background-image: url(&quot;<?=SITE_URL?>uploads/category/<?=$acc_cats['breadcrumb']?>&quot;);">
                    <?php }else{ ?>
                    <section class="page-title-area bg-img bg-overlay-black2-5 bg-parallax" data-speed="1.1"
                    data-bg-img="<?=SITE_URL?>assets/img/photos/bg-page2.jpg" style="background-image: none;"
                    data-jarallax-original-styles="background-image: url(&quot;<?=SITE_URL?>assets/img/photos/bg-page2.jpg&quot;);">
                    <?php } ?>
                    
            <?php }else if(isset($_GET['curl']) && isset($_GET['surl']) && $curl=='products'){ ?>   
            
            <?php if($cats['breadcrumb']>0){ ?>
                <section class="page-title-area bg-img bg-overlay-black2-5 bg-parallax" data-speed="1.1"
                    data-bg-img="<?=SITE_URL?>uploads/category/<?=$cats['breadcrumb']?>" style="background-image: none;"
                    data-jarallax-original-styles="background-image: url(&quot;<?=SITE_URL?>uploads/category/<?=$cats['breadcrumb']?>&quot;);">
                    <?php }else{ ?>
                    <section class="page-title-area bg-img bg-overlay-black2-5 bg-parallax" data-speed="1.1"
                    data-bg-img="<?=SITE_URL?>assets/img/photos/bg-page2.jpg" style="background-image: none;"
                    data-jarallax-original-styles="background-image: url(&quot;<?=SITE_URL?>assets/img/photos/bg-page2.jpg&quot;);">
                    <?php } ?>
            
            <?php }else if(isset($_GET['curl']) && isset($_GET['surl']) && $curl=='accessories'){ ?>
            
               <?php if($acc_cats['breadcrumb']>0){ ?>
                <section class="page-title-area bg-img bg-overlay-black2-5 bg-parallax" data-speed="1.1"
                    data-bg-img="<?=SITE_URL?>uploads/category/<?=$acc_cats['breadcrumb']?>" style="background-image: none;"
                    data-jarallax-original-styles="background-image: url(&quot;<?=SITE_URL?>uploads/category/<?=$acc_cats['breadcrumb']?>&quot;);">
                    <?php }else{ ?>
                    <section class="page-title-area bg-img bg-overlay-black2-5 bg-parallax" data-speed="1.1"
                    data-bg-img="<?=SITE_URL?>assets/img/photos/bg-page2.jpg" style="background-image: none;"
                    data-jarallax-original-styles="background-image: url(&quot;<?=SITE_URL?>assets/img/photos/bg-page2.jpg&quot;);">
                    <?php } ?>
            <?php } ?>
                
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="page-title-content content-style2">
                                <?php if(isset($_GET['curl']) && isset($_GET['surl']) && isset($_GET['scurl']) && $curl=='products'){ ?>
                                    <h2 class="title"><?=$subcats['name']?></h2>
                                <?php }else if(isset($_GET['curl']) && isset($_GET['surl']) && isset($_GET['scurl']) && $curl=='accessories'){ ?>    
                                    <h2 class="title"><?=$acc_subcats['name']?></h2>
                                <?php }else if(isset($_GET['curl']) && isset($_GET['surl']) && $curl=='products'){ ?>
                                    <h2 class="title"><?=$cats['name']?></h2>
                                <?php }else if(isset($_GET['curl']) && isset($_GET['surl']) && $curl=='accessories'){ ?>
                                    <h2 class="title"><?=$acc_cats['name']?></h2>
                                <?php } ?>
                                
                            </div>
                        </div>
                    </div>
                </div>

            </section>

            <section class="product-area product-shop-inner-area">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-3 col-12 order-1 order-lg-0 d-none">
                            <div class="sidebar-area inner-right-padding shop-sidebar-area">
                               
                                <div class="widget">
                                    <h3 class="widget-title">Categories</h3>
                                    <div class="widget-custom-menu">
                                        <ul>
                                             <?php 
                                             if($curl=='products'){
                                              $cato = mysqli_query($conn, "SELECT * FROM `tbl_category` where `status`='1' order by sort asc");
                                             }else if($curl=='accessories'){
                                               $cato = mysqli_query($conn, "SELECT * FROM `tbl_acc_category` where `status`='1' order by sort asc");  
                                             }
                                             while($catss = mysqli_fetch_array($cato)){ ?>
                                            <li class="has-sub <?php if($catss['url']==$surl){ ?>active<?php } ?>">
                                                <a class="<?php if($catss['url']==$surl){ ?>collapsed<?php } ?>" data-bs-toggle="collapse" href="#has-sub1" role="button"
                                                    aria-expanded="true" aria-controls="has-sub1"><?=$catss['name']?></a>
                                                <ul class="collapse <?php if($catss['url']==$surl){ ?>show<?php } ?>" id="has-sub1" style="">
                                                    <?php 
                                                    if($curl=='products'){
                                                      $subcato = mysqli_query($conn, "SELECT * FROM `tbl_subcategory` where `category_id`='$catss[id]' AND `status`='1' order by sort asc");
                                                    }else if($curl=='accessories'){
                                                       $subcato = mysqli_query($conn, "SELECT * FROM `tbl_acc_subcategory` where `category_id`='$catss[id]' AND `status`='1' order by sort asc");  
                                                    }
                                                     while($subcatos = mysqli_fetch_array($subcato)){ 
                                                     if($curl=='products'){
                                                     ?>
                                                    <li><a href="<?=SITE_URL?>products/<?=$catss['url']?>/<?=$subcatos['url']?>"><?=$subcatos['name']?></a></li>
                                                    <?php }else if($curl=='accessories'){ ?>
                                                    <li><a href="<?=SITE_URL?>accessories/<?=$catss['url']?>/<?=$subcatos['url']?>"><?=$subcatos['name']?></a></li>
                                                    <?php } } ?>
                                                </ul>
                                            </li>
                                            <?php } ?>
                                        </ul>
                                    </div>
                                </div>
                                <div class="widget">
                                <div class="widget-banner">
                                <?php if(isset($_GET['curl']) && isset($_GET['surl']) && isset($_GET['scurl']) && $curl=='products'){ ?>
                                    <a href="javascript:void(0);"><img src="<?=SITE_URL?>uploads/subcategory/<?=$subcats['image']?>" alt="Image"></a>
                                <?php }else if(isset($_GET['curl']) && isset($_GET['surl']) && isset($_GET['scurl']) && $curl=='accessories'){ ?>
                                    <a href="javascript:void(0);"><img src="<?=SITE_URL?>uploads/subcategory/<?=$acc_subcats['image']?>" alt="Image"></a>
                                <?php }else if(isset($_GET['curl']) && isset($_GET['surl']) && $curl=='products'){  ?>
                                    <a href="javascript:void(0);"><img src="<?=SITE_URL?>uploads/category/<?=$cats['image']?>" alt="Image"></a>
                                <?php }else if(isset($_GET['curl']) && isset($_GET['surl']) && $curl=='accessories'){ ?>
                                    <a href="javascript:void(0);"><img src="<?=SITE_URL?>uploads/category/<?=$acc_cats['image']?>" alt="Image"></a>
                                <?php } ?>
                                  </div>              
                        </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-12 order-0 order-lg-1">
                            <div class="inner-left-padding">
                                        <?php if(isset($_GET['curl']) && isset($_GET['surl']) && isset($_GET['scurl']) && $curl=='products'){
                                          $catpro = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM `tbl_category` where `status`='1' and `url`='$surl' order by sort asc")); 
                                          $subcatpro = mysqli_query($conn, "SELECT * FROM `tbl_subcategory` where `status`='1' and `url`='$scurl' order by sort asc");
                                          
                                            $total_products = mysqli_num_rows($subcatpro);
                                            $total_products_per_page = 8;
                                            $current_page = isset($_GET['page']) ? $_GET['page'] : 1;
                                            $offset = ($current_page - 1) * $total_products_per_page;
                                            $total_pages = ceil($total_products / $total_products_per_page);
                                            $produ = mysqli_query($conn, "SELECT * FROM `tbl_subcategory` where `status`='1' and `category_id`='$catpro[id]' order by sort asc LIMIT $offset, $total_products_per_page");
                                        
                                        }else if(isset($_GET['curl']) && isset($_GET['surl']) && isset($_GET['scurl']) && $curl=='accessories'){
                                          $catpro = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM `tbl_acc_category` where `status`='1' and `url`='$surl' order by sort asc"));
                                          $subcatpro = mysqli_query($conn, "SELECT * FROM `tbl_acc_subcategory` where `status`='1' and `url`='$scurl' order by sort asc");
                                          
                                            $total_products = mysqli_num_rows($subcatpro);
                                            $total_products_per_page = 8;
                                            $current_page = isset($_GET['page']) ? $_GET['page'] : 1;
                                            $offset = ($current_page - 1) * $total_products_per_page;
                                            $total_pages = ceil($total_products / $total_products_per_page);
                                            $produ = mysqli_query($conn, "SELECT * FROM `tbl_acc_subcategory` where `status`='1' and `category_id`='$catpro[id]' order by sort asc LIMIT $offset, $total_products_per_page");
                                         
                                        }else if(isset($_GET['curl']) && isset($_GET['surl']) && $curl=='products'){
                                          $catpro = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM `tbl_category` where `status`='1' and `url`='$surl' order by sort asc"));
                                          $subcatpro = mysqli_query($conn, "SELECT * FROM `tbl_subcategory` where `status`='1' and `category_id`='$catpro[id]' order by sort asc");
                                            $total_products = mysqli_num_rows($subcatpro);
                                            $total_products_per_page = 8;
                                            $current_page = isset($_GET['page']) ? $_GET['page'] : 1;
                                            $offset = ($current_page - 1) * $total_products_per_page;
                                            $total_pages = ceil($total_products / $total_products_per_page);
                                        $produ = mysqli_query($conn, "SELECT * FROM `tbl_subcategory` where `status`='1' and `category_id`='$catpro[id]' order by sort asc LIMIT $offset, $total_products_per_page");
                                            
                                        }else if(isset($_GET['curl']) && isset($_GET['surl']) && $curl=='accessories'){ 
                                          $catpro = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM `tbl_acc_category` where `status`='1' and `url`='$surl' order by sort asc"));
                                          $subcatpro = mysqli_query($conn, "SELECT * FROM `tbl_acc_subcategory` where `status`='1' and `category_id`='$catpro[id]' order by sort asc");
                                          
                                            $total_products = mysqli_num_rows($subcatpro);
                                            $total_products_per_page = 8;
                                            $current_page = isset($_GET['page']) ? $_GET['page'] : 1;
                                            $offset = ($current_page - 1) * $total_products_per_page;
                                            $total_pages = ceil($total_products / $total_products_per_page);
                                            $produ = mysqli_query($conn, "SELECT * FROM `tbl_acc_subcategory` where `status`='1' and `category_id`='$catpro[id]' order by sort asc LIMIT $offset, $total_products_per_page");
                                          
                                        } ?>
                                            
                                        <div class="row product-items-style4">
                                            <?php
                                            while($products= mysqli_fetch_assoc($produ)){
                                            ?>
                                            <div class="col-sm-6 col-md-3 col-6">
                                                <!-- Start Product Item -->
                                                <div class="product-item">
                                                    <div class="product-thumb">
                                                        <a href="<?=SITE_URL?>product/<?=$products['url']?>">
                                                            <img src="<?=SITE_URL?>uploads/subcategory/<?=$products['image']?>" alt="<?=$products['alt']?>">
                                                            <span class="thumb-overlay"></span>
                                                        </a>
                                                      
                                                    </div>
                                                    <div class="product-info info-style2">
                                                        <div class="content-inner">
                                                            <h4 class="title"><a
                                                                    href="<?=SITE_URL?>product/<?=$products['url']?>"><?=$products['name']?></a></h4>
                                                            <div class="prices">
                                                            
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- End Product Item -->
                                            </div>
                                            <?php } ?>
                                         
                                        </div>
                                   
                                <div class="pagination-area">
                                    <nav>
                                        <ul class="page-numbers">
                                            <!-- Previous Page Link -->
                                                <li><a class="page-number" href="<?= SITE_URL . $curl . '/' . $surl ?>?page=<?= $current_page - 1 ?>"><i class="icofont-long-arrow-left"></i></a></li>
                                           
                                        
                                            <!-- Page Numbers -->
                                            <?php for ($i = 1; $i <= $total_pages; $i++) {
                                                $active = ($i == $current_page) ? 'active' : '';
                                                $link = SITE_URL . $curl . '/' . $surl . '?page=' . $i;
                                                echo "<li><a class='page-number {$active}' href='{$link}'>{$i}</a></li>";
                                            } ?>
                                        
                                            <!-- Next Page Link -->
                                                <li><a class="page-number" href="<?= SITE_URL . $curl . '/' . $surl ?>?page=<?= $current_page + 1 ?>"><i class="icofont-long-arrow-right"></i></a></li>
                                         
                                        </ul>

                                    </nav>
                                </div>

                            </div>
                        </div>
                    </div>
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