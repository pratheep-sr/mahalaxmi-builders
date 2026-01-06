

<div id="header" class="htc-header">
    <!-- Start Header Top -->
    <div class="htc__header__top bg__cat--1">
        <div class="container">
            <div class="row">
                <div class="col-md-6 col-lg-6 col-sm-6 col-xs-12">
                    <ul class="heaher__top__left">
                        <li><a href="mailto:drvikneshsekar@gmail.com"><i
                                    class="fa fa-envelope"></i>drvikneshsekar@gmail.com</a></li>
                        <li><a href="tel:8879888426"><i class="fa fa-phone"></i>+91 88798 88426</a></li>
                    </ul>
                </div>
                <div class="col-md-6 col-lg-6 col-sm-6 col-xs-12">
                    <div class="header__top__right">
                        <ul class="login-register">
                            <li style="color: white;">DTCP Certified </li>
                            <li class="separator">/</li>
                            <li style="color: white;"> RERA Approved</li>
                        </ul>
                        <!-- <div class="heaher__top__btn">
                                    <a href="#">Buy Now</a>
                                </div> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Header Top -->
    <!-- Start Mainmenu Area -->
    <div id="sticky-header-with-topbar" class="mainmenu__wrap sticky__header paddin-mobile">
        <div class="container">
            <div class="row">
                <div class="col-md-2 col-sm-6 col-xs-7">
                    <div class="logo">
                        <a href="index.php">
                            <img src="images/logo/sinply-construction.png" alt="logo image">
                        </a>
                    </div>
                </div>
                <div class="col-md-8 col-sm-6 col-xs-5">
                    <nav class="main__menu__nav  hidden-xs hidden-sm">
                        <ul class="main__menu">
                            <li  ><a href="index.php"class=" <?php echo ($current_page == 'index.php') ? 'current' : ''; ?> " >HOME</a></li>
                            <li ><a class=" <?php echo ($current_page == 'about.php') ? 'current' : ''; ?> " href="about.php">ABOUT</a></li>
                            <li class="drop">
                                <a class=" <?php echo ($current_page == 'service.php') ? 'current' : ''; ?> " href="service.php">
                                    SERVICES <i class="fa fa-angle-down dropdown-icon" ></i>
                                </a>
                                <ul class="dropdown">
                                    <li><a href="residential-construction.php">Residential Construction</a></li>
                                    <li><a href="real-estate-development.php">Real Estate Development</a></li>
                                    <li><a href="joint-venture-projects.php">Joint Venture Projects</a></li>
                                    <li><a href="interior-renovation-works.php">Interior & Renovation Works</a></li>
                                      <li><a href="commercial.php">Commercial Works</a></li>
                                </ul>
                            </li>
                            <li ><a class=" <?php echo ($current_page == 'projects.php') ? 'current' : ''; ?> " href="projects.php">projects</a></li>
                            <li ><a class=" <?php echo ($current_page == 'contact.php') ? 'current' : ''; ?> " href="contact.php">CONTACT</a></li>
                        </ul>
                    </nav>
                    <div class="mobile-menu clearfix visible-xs visible-sm">
                        <nav id="mobile_dropdown">
                            <ul>
                              <li><a href="index.php" class=" <?php echo ($current_page == 'index.php') ? 'current' : ''; ?> " >HOME</a></li>
                                <li><a href="about.php" class=" <?php echo ($current_page == 'about.php') ? 'current' : ''; ?> " href="about.php" >ABOUT</a></li>
                                 <li class="drop">
                                <a  class=" <?php echo ($current_page == 'service.php') ? 'current' : ''; ?> "  href="service.php">
                                    SERVICES 
                                </a>
                             <ul class="dropdown">
                                    <li><a href="residential-construction.php">Residential Construction</a></li>
                                    <li><a href="real-estate-development.php">Real Estate Development</a></li>
                                    <li><a href="joint-venture-projects.php">Joint Venture Projects</a></li>
                                    <li><a href="interior-renovation-works.php">Interior & Renovation Works</a></li>
                                      <li><a href="commercial.php">Commercial Works</a></li>
                                </ul>
                            </li>
                                <li><a href="projects.php" class=" <?php echo ($current_page == 'projects.php') ? 'current' : ''; ?> " >projects</a></li>
                            <li><a href="contact.php" class=" <?php echo ($current_page == 'contact.php') ? 'current' : ''; ?> " >CONTACT</a></li>
                            </ul>
                        </nav>
                    </div>
                </div>
                <div class="mobile-hide main__menu__nav">
                    
                </div>
                   <div class="col-md-2 col-sm-6 col-xs-7 mobile-hide display-mobile" style="">
                    <div class="logo" style="display: flex;align-items: center;">
                       <a class="htc__btn" href="#" id="enquireBtn">Enquire now <i class="fas fa-arrow-right"></i></a>
                    </div>
                    <!-- Enquiry Popup Modal -->
                    <div id="enquiryModal" class="enquiry-modal">
                        <div class="enquiry-modal-content">
                            <span class="enquiry-close" id="enquiryClose">&times;</span>
                            <h3>Enquire Now</h3>
                            <form id="contactForm">
                                <div class="form-group">
                                    <input type="text" name="name" placeholder="Your Name" required class="form-control" />
                                </div>
                                <div class="form-group">
                                    <input type="email" name="email" placeholder="Your Email" required class="form-control" />
                                </div>
                                <div class="form-group">
                                    <input type="tel" name="phone" placeholder="Your Phone" required class="form-control" />
                                </div>
                                <div class="form-group">
                                    <textarea name="message" placeholder="Your Message" required class="form-control"></textarea>
                                </div>
                                <button type="submit" class="htc__btn" style="width:100%">Send Enquiry</button>
                            </form>
                        </div>
                    </div>
                    <style>
                    .enquiry-modal {
                        display: none;
                        position: fixed;
                        z-index: 9999;
                        left: 0;
                        top: 0;
                        width: 100vw;
                        height: 100vh;
                        overflow: auto;
                        background: rgba(0,0,0,0.5);
                        justify-content: center;
                        align-items: center;
                    }
                    .enquiry-modal-content {
                        background: #fff;
                        margin: 5% auto;
                        padding: 30px 25px 20px 25px;
                        border-radius: 10px;
                        max-width: 400px;
                        width: 90%;
                        position: relative;
                        box-shadow: 0 8px 32px rgba(0,0,0,0.2);
                        animation: fadeIn 0.3s;
                    }
                    .enquiry-close {
                        position: absolute;
                        top: 10px;
                        right: 18px;
                        font-size: 28px;
                        color: #333;
                        cursor: pointer;
                        font-weight: bold;
                        z-index: 2;
                    }
                    .enquiry-modal-content h3 {
                        margin-top: 0;
                        margin-bottom: 18px;
                        color: #222;
                        text-align: center;
                    }
                    .enquiry-modal-content .form-group {
                        margin-bottom: 15px;
                    }
                    .enquiry-modal-content .form-control {
                        width: 100%;
                        padding: 10px 12px;
                        border: 1px solid #ccc;
                        border-radius: 5px;
                        font-size: 1rem;
                        margin-bottom: 5px;
                    }
                    .enquiry-modal-content textarea.form-control {
                        min-height: 70px;
                        resize: vertical;
                    }
                    @keyframes fadeIn {
                        from { opacity: 0; transform: translateY(40px); }
                        to { opacity: 1; transform: translateY(0); }
                    }
                    </style>
                    <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        var modal = document.getElementById('enquiryModal');
                        var btn = document.getElementById('enquireBtn');
                        var closeBtn = document.getElementById('enquiryClose');
                        btn.onclick = function(e) {
                            e.preventDefault();
                            modal.style.display = 'flex';
                        }
                        closeBtn.onclick = function() {
                            modal.style.display = 'none';
                        }
                        window.onclick = function(event) {
                            if (event.target == modal) {
                                modal.style.display = 'none';
                            }
                        }
                    });
                    </script>
                    </div>
                </div>
            </div>
            <div class="mobile-menu-area"></div>
        </div>
    </div>
    <!-- End Mainmenu Area -->
</div>


<script>
    (function () {
        emailjs.init("ApAZy2btS0z7_W9LJ"); // paste your EmailJS public key
    })();

    function sendMail(e) {
        e.preventDefault();

        emailjs.sendForm("service_9t35rad", "template_ovd47kx", "#contactForm")
            .then(() => {
                alert("Message sent successfully!");
                location.reload(); // reloads the page
                document.getElementById("contactForm").reset();
            }, (err) => {
                alert("Failed to send: " + JSON.stringify(err));
            });
    }

</script>