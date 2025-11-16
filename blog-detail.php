<?php
require('inc/function.php');
if(isset($_GET['bpurl'])){
    $bpurl = $_GET['bpurl'];
    $blogss = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM `tbl_blogs` WHERE `b_url`='$bpurl' and `b_status`='1'"));
}else{
header('location:'.SITE_URL.'404.php');
}
?>

<!DOCTYPE html>
<html lang="en">



<head>
     <?php if($blogss['metatag']>0){ ?>
          <title><?= $blogss['metatag']?> | Rivaado</title>
    <?php } else{ ?>
          <title><?= $blogss['b_title']; ?> | Rivaado</title>
    <?php } ?>
    <meta name="description" content="<?=$blogss['metadesc']?>">
    <meta name="keywords" content="<?=$blogss['metakeyword']?>">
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
            <?php if($blogss['broad_image']>''){ ?>
            <section class="page-title-area bg-img bg-overlay-black2-5 bg-parallax" data-speed="1.1"
                data-bg-img="<?=SITE_URL?>uploads/blogs/<?=$blogss['broad_image']?>" style="background-image: none;"
                data-jarallax-original-styles="background-image: url('<?=SITE_URL?>uploads/blogs/<?=$blogss['broad_image']?>');">
                <?php }else{ ?>
                <section class="page-title-area bg-img bg-overlay-black2-5 bg-parallax" data-speed="1.1"
                    data-bg-img="<?=SITE_URL?>assets/img/photos/bg-page2.jpg" style="background-image: none;"
                    data-jarallax-original-styles="background-image: url(&quot;<?=SITE_URL?>assets/img/photos/bg-page2.jpg&quot;);">
                <?php } ?>
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="page-title-content content-style2">
                                <h2 class="title"><?=$blogss['b_title']?></h2>
                            </div>
                        </div>
                    </div>
                </div>

            </section>

            <section class="blog-details-area">
      <div class="container">
        <div class="row">
          <div class="col-12">
            <div class="blog-content-column">
              <div class="blog-content-area">
                <div class="post-details-content">
                  <div class="post-details-body">
                    <div class="content">
                      <div class="thumb">
                        <img class="w-100" src="<?=SITE_URL?>uploads/blogs/<?=$blogss['b_image']?>" alt="<?=$blogss['b_alt']?>">
                      </div>
                     
                      <h4><?=$blogss['b_title']?></h4>
                      <ul class="meta">
                        <!--<li class="author">By <a href="blog.html">Agnes Wilson</a></li>-->
                        <!--<li> | </li>-->
                        <li class="date"><?= date('d M, Y', strtotime($blogss['b_date'])) ?></li>
                      </ul>
                    
                      <p><?=$blogss['b_description']?></p>
                    </div>
                  
                  </div>
                </div>
              </div>
              <div class="sidebar-area">
                
              
                <div class="widget">
                  <h3 class="widget-title">Related Posts</h3>
                  <div class="widget-blog-post">
                    <ul>
                       <?php
                        $blogss = mysqli_query($conn, "SELECT * FROM `tbl_blogs` WHERE `b_status`='1'");
                        while($blog = mysqli_fetch_assoc($blogss)){ ?> 
                      <li>
                        <div class="thumb">
                          <a href="<?=SITE_URL?>blogs/<?=$blog['b_url']?>"><img src="<?=SITE_URL?>uploads/blogs/<?=$blog['b_image']?>" alt="<?=$blog['b_image']?>" width="100%"></a>
                        </div>
                        <div class="content">
                          <h4><a href="<?=SITE_URL?>blogs/<?=$blog['b_url']?>"><?= substr($blog['b_title'],0,30);?></a></h4>
                          <span><?= date('d M, Y', strtotime($blog['b_date'])) ?></span>
                        </div>
                      </li>
                      <?php } ?>
                    </ul>
                  </div>
                </div>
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