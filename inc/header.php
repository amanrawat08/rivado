<header class="">
      <div class="container header-area header-default header-style2 header-transparent sticky-header">
        <div class="row row-gutter-0 align-items-center">
          <div class="col-12">
            <div class="header-align">
              <div class="header-logo-area">
                <a href="<?=SITE_URL?>"><img class="logo-main  d-sm-block" src="<?=SITE_URL?>uploads/<?=$pro['pro_logo']?>" alt="Logo" /></a>
             
              </div>
              <div class="header-navigation-area d-none d-xl-block">
                <ul class="main-menu nav justify-content-center position-relative">
                  <li class="active"><a href="<?=SITE_URL?>">Home</a></li>
                  <li class=""><a href="<?=SITE_URL?>about">About Us</a></li>
                  
                  
                  <li class="has-submenu"><a href="javascript:void(0)">Products</a>
                    <ul class="submenu-nav">
                    <?php
                    $catservice = mysqli_query($conn, "SELECT * FROM `tbl_category` WHERE `status`='1' ORDER BY sort ASC");
                    while($catservices = mysqli_fetch_assoc($catservice)) {
                    ?>
                      <li><a href="<?=SITE_URL?>products/<?=$catservices['url']?>"><?=$catservices['name']?></a></li>
                      <?php } ?>
                    </ul>
                  </li>
                  
                  <li class="has-submenu"><a href="javascript:void(0)">accessories</a>
                    <ul class="submenu-nav">
                      <?php
                        $acc_catservice = mysqli_query($conn, "SELECT * FROM `tbl_acc_category` WHERE `status`='1' ORDER BY sort ASC");
                        while($acc_catservices = mysqli_fetch_assoc($acc_catservice)) {
                        ?>
                      <li><a href="<?=SITE_URL?>accessories/<?=$acc_catservices['url']?>"><?=$acc_catservices['name']?></a></li>
                      <?php } ?>
                    </ul>
                  </li>
                  
                  <li class=""><a href="<?=SITE_URL?>blogs">Blogs</a></li>
                  <li><a href="<?=SITE_URL?>contact">Contact</a></li>
                </ul>
              </div>
                 <button class="btn-menu d-xl-none">
                    <i class="lastudioicon-menu-3-1"></i>
                  </button>
            </div>
          </div>
        </div>
      </div>
    </header>
    
