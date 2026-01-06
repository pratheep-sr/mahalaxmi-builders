<?php
// Get current page filename
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Services | Mahalaxmi Builders & Real Estater – Construction & Interior Experts </title>
    <meta name="description" content="Explore our full range of services at Mahalaxmi Builders & Real Estater, including residential and commercial construction, interior design, renovations, and turnkey solutions — all delivered with quality and on-time execution.">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
   <?php include 'link.php.';?>
</head>

<body>
    <!--[if lt IE 8]>
        <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
    <![endif]-->  

    <!-- Body main wrapper start -->
    <div class="wrapper">
       <?php include 'header.php';?>
        <!-- Start Bradcaump area -->
        <div class="ht__bradcaump__area" data--black__overlay="6" style="background: rgba(0, 0, 0, 0) url(images/bg/5.jpg) no-repeat scroll center center / cover ;">
            <div class="ht__bradcaump__wrap">
                <div class="container">
                    <div class="row">
                        <div class="col-xs-12">
                            <div class="bradcaump__inner text-center">
                                <h2 class="bradcaump-title">SERVICES</h2>
                                <nav class="bradcaump-inner">
                                 <a class="breadcrumb-item" href="index.php">Home</a>
                                  <span class="brd-separetor">-</span>
                                  <span class="breadcrumb-item active">SERVICES</span>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Bradcaump area -->
    <!-- Start Service Area -->
       <section class="htc__service__area bg__gray ptb--100">
            <div class="container">
                <div class="row">
                    <div class="col-xs-12">
                        <div class="section__title text-center">
                            <h2 class="title__line">OUR <span class="text--theme">SERVICES</span></h2>
                            <p>From concept to completion, we deliver exceptional construction and real estate solutions
                                that blend traditional craftsmanship with modern innovation.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="service__section__wrap clearfix mt--60">
                        <!-- Start Single Service -->
                        <div class="col-md-3 col-lg-3 col-sm-4 col-xs-12">
                            <div class="service foo">
                                <div class="service__thumb">
                                    <a href="residential-construction.php">
                                        <img src="images/service/1.jpg" alt="service images">
                                    </a>
                                    <div class="service__hover">
                                        <div class="service__action">
                                            <a href="residential-construction.php">Complete residential construction
                                                services
                                                from planning to execution.</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="service__details">
                                    <h2><a href="residential-construction.php" style="font-size: large;">Residential
                                            Construction</a></h2>
                                </div>
                            </div>
                        </div>
                        <!-- End Single Service -->
                        <!-- Start Single Service -->
                        <div class="col-md-3 col-lg-3 col-sm-4 col-xs-12">
                            <div class="service foo">
                                <div class="service__thumb">
                                    <a href="real-estate-development.php">
                                        <img src="images/service/2.jpg" alt="service images">
                                    </a>
                                    <div class="service__hover">
                                        <div class="service__action">
                                            <a href="real-estate-development.php">Comprehensive real estate development
                                                with
                                                DTCP and RERA approvals.</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="service__details">
                                    <h2><a href="real-estate-development.php" style="font-size: large;">Real Estate
                                            Development</a></h2>
                                </div>
                            </div>
                        </div>
                        <!-- End Single Service -->
                        <!-- Start Single Service -->
                        <div class="col-md-3 col-lg-3 col-sm-4 col-xs-12">
                            <div class="service foo">
                                <div class="service__thumb">
                                    <a href="joint-venture-projects.php">
                                        <img src="images/service/3.jpg" alt="service images">
                                    </a>
                                    <div class="service__hover">
                                        <div class="service__action">
                                            <a href="joint-venture-projects.php">Strategic partnerships with landowners
                                                for
                                                mutual benefit.</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="service__details">
                                    <h2><a href="joint-venture-projects.php" style="font-size: large;">Joint Venture
                                            Projects</a></h2>
                                </div>
                            </div>
                        </div>
                        <!-- End Single Service -->
                        <!-- Start Single Service -->
                        <div class="col-md-3 col-lg-3 hidden-sm col-xs-12">
                            <div class="service foo">
                                <div class="service__thumb">
                                    <a href="interior-renovation-works.php">
                                        <img src="images/service/4.jpg" alt="service images">
                                    </a>
                                    <div class="service__hover">
                                        <div class="service__action">
                                            <a href="interior-renovation-works.php">Complete interior design and
                                                renovation
                                                services.</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="service__details">
                                    <h2><a href="interior-renovation-works.php" style="font-size: large;">Interior &
                                            Renovation</a></h2>
                                </div>
                            </div>
                        </div>
                        <!-- End Single Service -->
                    </div>
                </div>
            </div>
        </section>
      <section class="hero-section">
        <div class="container1">
            <div class="hero-content">
                <h1 class="hero-title" style="color: white; padding-bottom: 30px;">Ready to Build Your Dream Home?</h1>
                <p class="hero-subtitle" style="color: wheat; padding-bottom: 20px;">Get in touch with our experts for a free consultation and project estimate.</p>
                <a href="service.php" class="cta-button">Start Your Project <i class="fas fa-arrow-right ms-2"></i></a>
            </div>
        </div>
    </section>
        <!-- Start Footer Area -->
         <?php include 'footer.php';?>
    </div>
    <!-- Body main wrapper end -->

    <!-- Placed js at the end of the document so the pages load faster -->

    <!-- jquery latest version -->
    <script data-cfasync="false" src="../../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script src="js/vendor/jquery-1.12.0.min.js"></script>
    <!-- Bootstrap framework js -->
    <script src="js/bootstrap.min.js"></script>
    <!-- All js plugins included in this file. -->
    <script src="js/plugins.js"></script>
    <script src="js/slick.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <!-- Waypoints.min.js. -->
    <script src="js/waypoints.min.js"></script>
    <!-- Main js file that contents all jQuery plugins activation. -->
    <script src="js/main.js"></script>

</body>




<!-- Mirrored from www.templateshub.net/demo/Simply-Construction-HTML5-bootstrap-Template/service.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 19 Sep 2025 08:37:33 GMT -->
</html>