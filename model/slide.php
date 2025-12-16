<?php
    require_once('connect.php');
    error_reporting(2);
?>
<content>
    <div class="container">
        <div class="col-sm-12 col-md-12 wow zoomIn">
            <div id="myCarousel" class="carousel slide" data-ride="carousel">
                <!-- Indicators -->
                <ol class="carousel-indicators">
                    <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
                    <li data-target="#myCarousel" data-slide-to="1"></li>
                    <li data-target="#myCarousel" data-slide-to="2"></li>
                    <li data-target="#myCarousel" data-slide-to="3"></li>
                </ol>

                <!-- Wrapper for slides -->
                <div class="carousel-inner">
                    <?php
                    try {
                        $sql = "SELECT image FROM slides WHERE status=1";
                        $stmt = $conn->prepare($sql);
                        $stmt->execute();
                        
                        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        
                        if (count($result) > 0) {
                            $i = 0;
                            foreach ($result as $kq) {
                                $i++;
                                $image_path = $kq['image'];
                                
                                if (strpos($image_path, 'images/') === 0) {
                                    $filename = basename($image_path);
                                    $image_path = "../" . $image_path;
                                }
                    ?>
                    <div class="item" id="a<?php echo $i; ?>">
                        <img src="<?php echo htmlspecialchars($image_path); ?>" alt="Slideshow" style="width:100%; height: 100%;">
                    </div>
                    <?php 
                            }
                        } else {
                            echo "<p>No slides found</p>";
                        }
                    } catch(PDOException $e) {
                        echo "<p>Error loading slides: " . $e->getMessage() . "</p>";
                    }
                    ?>
                </div>

                <!-- Left and right controls -->
                <a class="left carousel-control" href="#myCarousel" data-slide="prev">
                    <!-- <span class="fa fa-chevron-left"></span> -->
                    <span class="sr-only">Previous</span>
                </a>
                <a class="right carousel-control" href="#myCarousel" data-slide="next">
                    <!-- <span class="fa fa-chevron-right"></span> -->
                    <span class="sr-only">Next</span>
                </a>
            </div>
        </div><!-- /col -->
    </div><!-- /row -->

    <script type="text/javascript">
    // Kích hoạt slide đầu tiên
    document.addEventListener('DOMContentLoaded', function() {
var firstSlide = document.getElementById('a1');
        if (firstSlide) {
            firstSlide.classList.add("active");
        }
        
        // Cập nhật indicators nếu có ít hơn 4 slides
        var slides = document.querySelectorAll('.carousel-inner .item');
        var indicators = document.querySelectorAll('.carousel-indicators li');
        
        // Ẩn indicators thừa
        for (var i = slides.length; i < indicators.length; i++) {
            indicators[i].style.display = 'none';
        }
    });
    </script>

    </div><!-- /container -->
</content>