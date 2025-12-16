<?php
session_start();
error_reporting(E_ALL ^ E_DEPRECATED);
require_once('connect.php');

// Tính tổng số lượng sản phẩm trong giỏ hàng
$total_cart_items = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $total_cart_items += $item['quantity'];
    }
}

if (isset($_GET['ls'])) {
    echo "<script type=\"text/javascript\">alert(\"Bạn đã đăng nhập thành công!\");</script>";
}
?>

<header>
    <div class="container-fluid header_top wow bounceIn" data-wow-delay="0.1s">
        <div class="col-sm-2 col-md-2">
            <div class="header_top_right">
                <a href="https://www.facebook.com/" target="_blank" title="facebook"><i class="fa fa-facebook"></i></a>
                <a href="https://twitter.com/" target="_blank" title="twitter"><i class="fa fa-twitter"></i></a>
                <a href="https://www.rss.com/" target="_blank" title="rss"><i class="fa fa-rss"></i></a>
                <a href="https://www.youtube.com/" target="_blank" title="youtube"><i class="fa fa-youtube"></i></a>
                <a href="https://plus.google.com/" target="_blank" title="google"><i class="fa fa-google-plus"></i></a>
                <a href="https://linkedin.com/" target="_blank" title="linkedin"><i class="fa fa-linkedin"></i></a>
            </div>
        </div>
        <div class="clear-fix"></div>
    </div>
    <!-- /header-top -->
    <!-- Menu ngang header -->
    <div class="container">
        <!-- Logo -->
        <div class="title">
            <a href="index.php" title="MyLiShop"> <img src="images/lilyshop.jpg" width="260px;" height="180px;"> </a>
        </div>
        <!-- /logo -->
        <div class="col-sm-12 col-md-12 account">
            <div class="row">
                <?php
                    if(isset($_SESSION['username']))
                    {
                ?>
                <i class="fa fa-user fa-lg"></i>
                <span><?php echo $_SESSION['username']?></span> &nbsp;
                <span><i class="fa fa-sign-out"></i><a href="user/logout.php"> Đăng xuất </a></span>
                <?php   }
                    else {
            ?>
                <i class="fa fa-user fa-lg"></i>
                <a href="user/login.php"> Đăng nhập </a> &nbsp;
                <i class="fa fa-users fa-lg"></i>
                <a href="user/register.php"> Đăng ký </a>
                <?php
                    }
                ?>
            </div>
        </div>
        <div class="clearfix"></div>

        <!-- Menu -->
        <nav class="navbar navbar-default" role="navigation">
            <div class="container-fluid">
                <!-- Brand and toggle get grouped for better mobile display -->
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse"
                        data-target="#bs-example-navbar-collapse-1"> <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span> <span class="icon-bar"></span> <span class="icon-bar"></span>
                    </button>
                </div>
                <!-- Collect the nav links, forms, and other content for toggling -->
                <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                    <ul class="nav navbar-nav">
                        <li><a href="index.php"> Trang Chủ </a></li>
                        <li><a href="introduceshop.php"> Dịch Vụ </a></li>
                        <li class="dropdown"> 
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown">Sản Phẩm <b class="fa fa-caret-down"></b></a>
                            <ul class="dropdown-menu">
                                <li><a href="fashionboy.php"><i class="fa fa-caret-right"></i> Thời Trang Nam</a></li>
                                <li class="divider"></li>
                                <li><a href="fashiongirl.php"><i class="fa fa-caret-right"></i> Thời Trang Nữ</a></li>
                                <li class="divider"></li>
                                <li><a href="newproduct.php"><i class="fa fa-caret-right"></i> Hàng Mới Về</a></li>
                            </ul>
                        </li>
                        <li><a href="lienhe.php"> Liên Hệ </a></li>
                        
                        <!-- THÊM LIÊN KẾT GIỎ HÀNG TRONG MENU -->
                        <li class="visible-xs"> <!-- Chỉ hiển thị trên mobile -->
                            <a href="view-cart.php">
                                <i class="fa fa-shopping-cart"></i> Giỏ hàng
                                <span class="badge" style="background: #d9534f;"><?php echo $total_cart_items; ?></span>
                            </a>
                        </li>
                    </ul>
                    
                    <!-- search area -->
                    <ul class="nav navbar-nav navbar-right">
                        <form role="search" action="search.php" method="POST">
                            <div class="input-group header-search">
                                <!-- form search -->
                                <input type="text" maxlength="50" name="search" id="searchs" class="form-control"
                                    placeholder="Nhập từ khóa..." style="font-size: 14px;">
                                <span class="input-group-btn">
                                    <button class="btn btn-default btn-search" type="submit"><span
                                            class="fa fa-search"></span></button>
                                </span>
                            </div>
                            <!-- /input-group -->
                            <div class="cart-total">
                                <a class="bg_cart" href="view-cart.php" title="Giỏ hàng">
                                    <button type="button" class="btn header-cart">
                                        <span class="fa fa-shopping-cart"></span>&nbsp;
                                        <span id="cart-total"><?php echo $total_cart_items; ?></span> sản phẩm
                                        <!-- THÊM BADGE NHỎ MÀU ĐỎ HIỂN THỊ SỐ LƯỢNG -->
                                        <?php if($total_cart_items > 0): ?>
                                        <span class="badge" style="
                                            background: #d9534f;
                                            color: white;
                                            padding: 3px 8px;
                                            border-radius: 10px;
                                            font-size: 12px;
                                            margin-left: 5px;
                                        "><?php echo $total_cart_items; ?></span>
                                        <?php endif; ?>
                                    </button>
                                </a>
                                
                                <!-- MINI CART PREVIEW (tùy chọn) -->
                                <div class="mini-cart-content shopping_cart" style="
                                    display: none;
                                    position: absolute;
                                    background: white;
                                    border: 1px solid #ddd;
                                    padding: 15px;
                                    width: 300px;
                                    z-index: 1000;
                                    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                                ">
                                    <?php if($total_cart_items > 0): ?>
                                        <h5><i class="fa fa-shopping-cart"></i> Sản phẩm trong giỏ</h5>
                                        <div style="max-height: 200px; overflow-y: auto;">
                                        <?php 
                                        $mini_total = 0;
                                        $i = 0;
                                        foreach($_SESSION['cart'] as $id => $item): 
                                            if($i >= 3) break; // Chỉ hiển thị 3 sản phẩm
                                            $item_total = $item['price'] * $item['quantity'];
                                            $mini_total += $item_total;
                                        ?>
                                            <div style="display: flex; margin-bottom: 10px; border-bottom: 1px solid #eee; padding-bottom: 10px;">
                                                <div style="width: 50px; margin-right: 10px;">
                                                    <img src="<?php echo $item['image'] ? 'images/products/' . $item['image'] : 'images/no-image.jpg'; ?>" 
                                                        alt="<?php echo $item['name']; ?>" 
                                                        style="width: 100%; height: auto;">
                                                </div>
                                                <div style="flex: 1;">
                                                    <div style="font-weight: bold; font-size: 13px;"><?php echo $item['name']; ?></div>
                                                    <div style="font-size: 12px; color: #666;">
                                                        <?php echo number_format($item['price']); ?>đ x <?php echo $item['quantity']; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php $i++; endforeach; ?>
                                        </div>
                                        <div style="border-top: 1px solid #eee; padding-top: 10px; margin-top: 10px;">
                                            <div style="display: flex; justify-content: space-between; font-weight: bold;">
                                                <span>Tổng cộng:</span>
                                                <span style="color: #d9534f;"><?php echo number_format($mini_total); ?>đ</span>
                                            </div>
                                            <a class="bg_cart" href="cart.php" title="Giỏ hàng">
                                                <i class="fa fa-shopping-cart"></i> Xem giỏ hàng
                                            </a>
                                        </div>
                                    <?php else: ?>
                                        <p style="text-align: center; color: #999; padding: 20px 0;">
                                            <i class="fa fa-shopping-cart fa-2x"></i><br>
                                            Giỏ hàng trống
                                        </p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </form>
                    </ul>
                </div>
                <!-- /.navbar-collapse -->
            </div>
            <!-- /.container-fluid -->
        </nav>
    </div>
    <!-- /Menu ngang header -->
</header>
<!-- /header -->

<!-- THÊM JAVASCRIPT ĐỂ HIỂN THỊ MINI CART KHI HOVER -->
<script>
$(document).ready(function() {
    // Hiển thị mini cart khi hover
    $('.cart-total').hover(
        function() {
            $(this).find('.mini-cart-content').stop(true, true).fadeIn(200);
        },
        function() {
            $(this).find('.mini-cart-content').stop(true, true).fadeOut(200);
        }
    );
    
    // Cập nhật số lượng giỏ hàng real-time (nếu cần)
    function updateCartCount() {
        $.ajax({
            url: 'get-cart-count.php',
            method: 'GET',
            success: function(response) {
                $('#cart-total').text(response);
                // Cập nhật badge nếu có
                $('.header-cart .badge').text(response);
            }
        });
    }
    
    // Cập nhật mỗi 10 giây (tùy chọn)
    // setInterval(updateCartCount, 10000);
});
</script>

<!-- Tạo file get-cart-count.php nếu muốn cập nhật real-time -->
<?php
/*
// File: get-cart-count.php
session_start();
$total = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['quantity'];
    }
}
echo $total;
*/
?>