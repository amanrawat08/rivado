<?php
require('inc/function.php');
$breadcrumb = mysqli_query($conn, "SELECT * FROM `tbl_breadcrumb` where `brd_status`='1' and `brd_id`='6'");
$breadcrumbs = mysqli_fetch_assoc($breadcrumb);
?>


<!DOCTYPE html>
<html lang="en">



<head>
    <title><?=$breadcrumbs['metatag']?></title>
    <meta name="description" content="<?=$breadcrumbs['metadesc']?>">
    <meta name="keywords" content="<?=$breadcrumbs['metakeyword']?>">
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
                <?php if($breadcrumbs['brd_image']>0){ ?>
                    <section class="page-title-area bg-img bg-overlay-black2-5 bg-parallax" data-speed="1.1"
                    data-bg-img="<?=SITE_URL?>uploads/breadcrumb/<?=$breadcrumbs['brd_image']?>" style="background-image: none;"
                    data-jarallax-original-styles="background-image: url('<?=SITE_URL?>uploads/breadcrumb/<?=$breadcrumbs['brd_image']?>');">
                <?php }else{ ?>
                    <section class="page-title-area bg-img bg-overlay-black2-5 bg-parallax" data-speed="1.1"
                    data-bg-img="<?=SITE_URL?>assets/img/photos/bg-page2.jpg" style="background-image: none;"
                    data-jarallax-original-styles="background-image: url(&quot;<?=SITE_URL?>assets/img/photos/bg-page2.jpg&quot;);">
                <?php } ?>
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="page-title-content content-style2">
                                <h2 class="title">Blogs</h2>
                            </div>
                        </div>
                    </div>
                </div>

            </section>

            <section class="blog-area blog-grid-area">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div class="blog-content-column">
                                <div class="blog-content-area">
                                    <div class="row">
                                   <?php
                                        $posts_per_page = 4;
                                        
                                        $current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                                        if ($current_page < 1) $current_page = 1;
                                        
                                        $offset = ($current_page - 1) * $posts_per_page;
                                        
                                        $total_posts_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM `tbl_blogs` WHERE `b_status`='1'");
                                        $total_posts_row = mysqli_fetch_assoc($total_posts_result);
                                        $total_posts = $total_posts_row['total'];
                                        
                                        $blogss = mysqli_query($conn, "SELECT * FROM `tbl_blogs` WHERE `b_status`='1' LIMIT $posts_per_page OFFSET $offset");
                                        
                                        while($blog = mysqli_fetch_assoc($blogss)){
                                        ?>
                                        <!--== Start Blog Post Item ==-->
                                        <div class="col-md-6">
                                            <div class="post-item">
                                                <div class="thumb">
                                                    <a href="<?=SITE_URL?>blogs/<?=$blog['b_url']?>"><img src="<?=SITE_URL?>uploads/blogs/<?=$blog['b_image']?>"
                                                            alt="<?=$blog['b_alt']?>"></a>
                                                </div>
                                                <div class="content">
                                                    <div class="inner-content">
                                                        <h4 class="title">
                                                            <a href="<?=SITE_URL?>blogs/<?=$blog['b_url']?>"><?=$blog['b_title']?></a>
                                                        </h4>
                                                        <p><?= substr($blog['b_description'], 0, 100); ?> [...]</p>
                                                    </div>
                                                    <a class="button btn2-new link" href="<?=SITE_URL?>blogs/<?=$blog['b_url']?>">Read More<span class="icon-wrap"></span></a>
                                                </div>
                                            </div>
                                        </div>
                                        <?php } ?>
                                        </div>
                                        <!--== End Blog Post Item ==-->
                                        
                                        <!--== Start Pagination Area ==-->
                                        <div class="pagination-area">
                                            <nav>
                                                <ul class="page-numbers">
                                                    <?php
                                                    // Calculate the total number of pages
                                                    $total_pages = ceil($total_posts / $posts_per_page);
                                                     if ($current_page > 1) {
                                                            $prev_page = $current_page - 1;
                                                            echo '<li><a class="page-number prev" href="?page=' . $prev_page . '"><i class="lastudioicon-arrow-left"></i></a></li>';
                                                        }
                                                    // Generate the pagination links
                                                    for ($i = 1; $i <= $total_pages; $i++) {
                                                        $active_class = ($i == $current_page) ? 'active' : '';
                                                        echo '<li><a class="page-number ' . $active_class . '" href="?page=' . $i . '">' . $i . '</a></li>';
                                                    }
                                                    
                                                    if ($current_page < $total_pages) {
                                                        $next_page = $current_page + 1;
                                                        echo '<li><a class="page-number next" href="?page=' . $next_page . '"><i class="lastudioicon-arrow-right"></i></a></li>';
                                                    }
                                                    ?>
                                                </ul>
                                            </nav>
                                        </div>
                                        <!--== End Pagination Area ==-->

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