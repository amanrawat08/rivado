<?php 
$sll ="SELECT `pro_id`, `pro_logo`,`pro_dark_logo`, `pro_favicon` , `pro_title`, `pro_keyword`, `pro_detail` FROM `tbl_profile`";
$resutt = $conn->query($sll);
$roo = $resutt->fetch_assoc();


$f_breadcrumb = mysqli_query($conn, "SELECT * FROM `tbl_breadcrumb` where `brd_status`='1' and `brd_id`='11'");
$f_breadcrumbs = mysqli_fetch_assoc($f_breadcrumb);
?>
<footer class="footer-area footer-style6">
      <div class="footer-main">
        <div class="container">
          <div class="row row-gutter-60">
            <div class="col-sm-6 col-lg-3 ">
              <div class="widget-item pl-0">
                <div class="footer-logo-area">
                  <a href="index.html">
                    <img class="logo-main" src="<?=SITE_URL?>uploads/<?=$roo['pro_dark_logo']?>" alt="Logo">
                  </a>
                </div>
                <nav class="widget-menu-wrap">
                  <ul class="nav-menu nav">
                    <li><a href="javascript:void();"><?=$ro['con_address']?></a></li>
                    <li><a href="mailto:<?=$ro['con_email1']?>"><?=$ro['con_email1']?></a></li>
                    <li><a href="tel:<?=$ro['con_phone1']?>"><?=$ro['con_phone1']?></a></li>
                  </ul>
                </nav>
                <div class="widget-social-icons">
                  <ul class="list-inline">
                    <?php if($ro['con_twitter']>''){ ?><li class="list-inline-item"><a href="<?=$ro['con_twitter']?>" target="_blank"><i class="fa fa-twitter"></i></a></li><?php } ?>
                    <?php if($ro['con_instagram']>''){ ?><li class="list-inline-item"><a href="<?=$ro['con_instagram']?>" target="_blank"><i class="fa fa-instagram"></i></a></li><?php } ?>
                    <?php if($ro['con_facebook']>''){ ?><li class="list-inline-item"><a href="<?=$ro['con_facebook']?>" target="_blank"><i class="fa fa-facebook-f"></i></a></li><?php } ?>
                    <?php if($ro['con_pinterest']>''){ ?><li class="list-inline-item"><a href="<?=$ro['con_pinterest']?>" target="_blank"><i class="fa fa-pinterest-p"></i></a></li><?php } ?>
                    <?php if($ro['con_linkedin']>''){ ?><li class="list-inline-item"><a href="<?=$ro['con_linkedin']?>" target="_blank"><i class="fa fa-youtube"></i></a></li><?php } ?>
                    <?php if($ro['con_whatsaap']>''){ ?><li class="list-inline-item"><a href="https://wa.me/<?=$ro['con_whatsaap']?>" target="_blank"><i class="fa fa-whatsapp"></i></a></li><?php } ?>
                  </ul>
                </div>
              </div>
            </div>
            <div class="col-sm-6 col-lg-3">
              <div class="widget-item">
                <h4>Quick Links</h4>
                <nav class="widget-menu-wrap">
                  <ul class="nav-menu nav">
                    <li><a href="<?=SITE_URL?>">Home</a></li>
                    <li><a href="<?=SITE_URL?>about">About</a></li>
                    <li><a href="<?=SITE_URL?>blogs">Blog</a></li>
                    <li><a href="<?=SITE_URL?>contact">Contact Us</a></li>

                  </ul>
                </nav>
              </div>
            </div>
            <?php
            $category= mysqli_query($conn,"SELECT * FROM `tbl_category` WHERE `status`='1' ORDER BY sort ASC");
            while($categories=mysqli_fetch_array($category)){
            ?> 
            <div class="col-sm-6 col-lg-3">
              <div class="widget-item ml-39 ml-md-0 mt-xs-30">
                <h4>For <?=$categories['name']?></h4>
                <nav class="widget-menu-wrap">
                  <ul class="nav-menu nav">
                    <?php
                        $prodsub= mysqli_query($conn,"SELECT * FROM `tbl_subcategory` WHERE `category_id`='$categories[id]' AND `status`='1' ORDER BY sort ASC");
                        while($prodsubs=mysqli_fetch_array($prodsub)){
                        ?> 
                    <li><a href="<?=SITE_URL?>products/<?=$categories['url']?>/<?=$prodsubs['url']?>"><?=$prodsubs['name']?></a></li>
                    <?php } ?>
                  </ul>
                </nav>
              </div>
            </div>
            <?php } ?>

          </div>
        </div>
      </div>
      <div class="footer-bottom">
        <div class="container">
          <div class="row align-items-center">
            <div class="col-lg-12 col-md-12 text-center">
              <p class="mb-0">© 2024 Rivaado | Designd By <a href="https://www.thewebtycoons.com/" target="_blank">Web Tycoon</a>.</p>
            </div>
          </div>
        </div>
      </div>
    </footer>
    <!--== Scroll Top Button ==-->
    <div class="scroll-to-top"><span class="icofont-arrow-up"></span></div>

    <!--== Start Product Quick View ==-->
    <aside class="product-quick-view-modal">
      <div class="product-quick-view-inner">
        <div class="product-quick-view-content">
          <button type="button" class="btn-close">
            <span class="close-icon"><i class="lastudioicon-e-remove"></i></span>
          </button>
          <div class="row row-gutter-0">
            <div class="col-lg-6 col-md-6 col-12">
              <div class="thumb">
                <img src="assets/img/shop/quick-view1.jpg" alt="Moren-Shop">
              </div>
            </div>
            <div class="col-lg-6 col-md-6 col-12">
              <div class="single-product-info">
                <h4 class="title">Product Simple</h4>
                <div class="product-rating">
                  <div class="review">
                    <p><span></span>99 in stock</p>
                  </div>
                </div>
                <div class="prices">
                  <span class="price">£49.90</span>
                </div>
                <p class="product-desc">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fringilla quis ipsum
                  enim viverra. Enim in morbi tincidunt ante luctus tincidunt integer. Sed adipiscing vehicula.</p>
                <div class="quick-product-action">
                  <div class="action-top">
                    <div class="pro-qty-area">
                      <div class="pro-qty">
                        <input type="text" id="quantity" title="Quantity" value="1">
                        <a href="#" class="inc qty-btn">+</a><a href="#" class="dec qty-btn">-</a>
                      </div>
                    </div>
                    <a class="btn-theme btn-black" href="shop-cart.html">Add to cart</a>
                  </div>
                  <div class="action-bottom">
                    <a class="btn-wishlist" href="shop-wishlist.html"><i class="labtn-icon labtn-icon-wishlist"></i>Add
                      to wishlist</a>
                    <a class="btn-compare" href="shop-compare.html"><i class="labtn-icon labtn-icon-compare"></i>Add to
                      compare</a>
                  </div>
                </div>
                <div class="product-ratting">
                  <div class="product-sku">
                    SKU: <span>REF. LA-276</span>
                  </div>
                </div>
                <div class="product-categorys">
                  <div class="product-category">
                    Category: <span>Uncategorized</span>
                  </div>
                </div>
                <div class="widget">
                  <h3 class="title">Tags:</h3>
                  <div class="widget-tags">
                    <ul>
                      <li><a href="#">Blazer,</a></li>
                      <li><a href="#">Fashion,</a></li>
                      <li><a href="#">wordpress,</a></li>
                    </ul>
                  </div>
                </div>
                <div class="product-social-info">
                  <a href="#"><span class="lastudioicon-b-facebook"></span></a>
                  <a href="#"><span class="lastudioicon-b-twitter"></span></a>
                  <a href="#"><span class="lastudioicon-b-linkedin"></span></a>
                  <a href="#"><span class="lastudioicon-b-pinterest"></span></a>
                </div>
                <div class="product-nextprev">
                  <a href="shop-single-product.html">
                    <i class="lastudioicon-arrow-left"></i>
                  </a>
                  <a href="shop-single-product.html">
                    <i class="lastudioicon-arrow-right"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="canvas-overlay"></div>
    </aside>
    <!--== End Product Quick View ==-->

    <!--== Start Aside Search Menu ==-->
    <div class="search-box-wrapper">
      <div class="search-box-content-inner">
        <div class="search-box-form-wrap">
          <div class="search-note">
            <p>Fill The Form </p>
          </div>
          <div class="contact-form">
                                <form class="contact-form-wrapper form-style" id="contact-form" action="http://whizthemes.com/mail-php/raju/arden/mail.php" method="post">
                                    <div class="row">

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <input class="form-control" type="text" name="con_name" placeholder="Name*">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <input class="form-control" type="email" name="con_email" placeholder="Email*">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <input class="form-control" type="text" name="con_phone" placeholder="Phone Number">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group mb-0">
                                                <textarea class="form-control textarea" name="con_message" placeholder="How can we help?"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group mb-0 mt-5 text-center">
                                                <button class="button btn2-new link ">Submit<span class="icon-wrap"></span></button>

                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <!-- Message Notification -->
                                <div class="form-message"></div>
                            </div>
        </div>
      </div>
      <!--== End Aside Search Menu ==-->
      <a href="javascript:;" class="search-close"><i class="lastudioicon-e-remove"></i></a>
    </div>
    <!--== End Aside Search Menu ==-->

    <!--== Start Sidebar Cart Menu ==-->
    <aside class="sidebar-cart-modal">
      <div class="sidebar-cart-inner">
        <div class="sidebar-cart-content">
          <a class="cart-close" href="javascript:void(0);"><i class="lastudioicon-e-remove"></i></a>
          <div class="sidebar-cart">
            <h4 class="sidebar-cart-title">Shopping Cart</h4>
            <div class="product-cart">
              <div class="product-cart-item">
                <div class="product-img">
                  <a href="#"><img src="assets/img/shop/cart/1.jpg" alt=""></a>
                </div>
                <div class="product-info">
                  <h4 class="title"><a href="#">I’m a Unicorn Earrings</a></h4>
                  <span class="info">1 × £69.00</span>
                </div>
                <div class="product-delete"><a href="#/">×</a></div>
              </div>
              <div class="product-cart-item">
                <div class="product-img">
                  <a href="#"><img src="assets/img/shop/cart/2.jpg" alt=""></a>
                </div>
                <div class="product-info">
                  <h4 class="title"><a href="#">Knit cropped cardigan</a></h4>
                  <span class="info">1 × £29.90</span>
                </div>
                <div class="product-delete"><a href="#/">×</a></div>
              </div>
            </div>
            <div class="cart-total">
              <h4>Subtotal: <span class="money">£98.90</span></h4>
            </div>
            <div class="shipping-info">
              <div class="loading-bar">
                <div class="load-percent"></div>
                <div class="label-free-shipping">
                  <div class="free-shipping svg-icon-style">
                    <span class="svg-icon" id="svg-icon-shipping" data-svg-icon="assets/img/icons/shop1.svg"></span>
                  </div>
                  <p>Spend £101.10 to get Free Shipping</p>
                </div>
              </div>
            </div>
            <div class="cart-checkout-btn">
              <a class="btn-theme" href="shop-cart.html">View cart</a>
              <a class="btn-theme" href="shop-checkout.html">Checkout</a>
            </div>
          </div>
        </div>
      </div>
    </aside>
    <div class="sidebar-cart-overlay"></div>
    <!--== End Sidebar Cart Menu ==-->

    <!--== Start Side Menu ==-->
    <aside class="off-canvas-wrapper">
      <div class="off-canvas-inner">
        <div class="off-canvas-overlay d-none"></div>
        <!-- Start Off Canvas Content Wrapper -->
        <div class="off-canvas-content">
          <!-- Off Canvas Header -->
          <div class="off-canvas-header">
            <div class="close-action">
              <button class="btn-close"><i class="icofont-close-line"></i></button>
            </div>
          </div>

          <div class="off-canvas-item">
            <!-- Start Mobile Menu Wrapper -->
            <div class="res-mobile-menu">
              <!-- Note Content Auto Generate By Jquery From Main Menu -->
            </div>
            <!-- End Mobile Menu Wrapper -->
          </div>
          <!-- Off Canvas Footer -->
          <div class="off-canvas-footer"></div>
        </div>
        <!-- End Off Canvas Content Wrapper -->
      </div>
    </aside>
    <!--== End Side Menu ==-->