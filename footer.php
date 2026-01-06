<?php include 'link.php'; ?>
<style>
    /* Footer Styles */
    .footer {
        background-color: #000000ff;
        color: #fff;
        padding: 60px 0 30px;
    }

    .footer-title {
        color: #fff;
        font-size: 1.5rem;
        margin-bottom: 25px;
        position: relative;
        padding-bottom: 10px;
        font-weight: 600;
    }

    .footer-title1 {
        color: #fff;
        font-size: 1.5rem;
        margin-bottom: 25px;
        position: relative;
        padding-bottom: 10px;
        font-weight: 600;
    }

    .footer-title::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        height: 2px;
        width: 40px;
        background: #d18b61;
    }

    .footer-title1::after {
        content: '';
        position: absolute;
        left: 100px;
        bottom: 0;
        height: 2px;
        width: 40px;
        background: #d18b61;
    }

    .footer-about p {
        color: #b3b3b3;
        margin-bottom: 20px;
    }

    .footer-links ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-links li {
        margin-bottom: 12px;
    }

    .footer-links a {
        color: #b3b3b3;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .footer-links a:hover {
        color: #d18b61;
        padding-left: 5px;
    }

    .footer-services ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-services li {
        margin-bottom: 12px;
        color: #b3b3b3;
        position: relative;
        padding-left: 15px;
    }

    .footer-services li::before {
        content: "•";
        color: #d18b61;
        position: absolute;
        left: 0;
    }

    .contact-info {
        color: #b3b3b3;
    }

    .contact-info p {
        margin-bottom: 15px;
        display: flex;
        align-items: flex-start;
    }

    .contact-info i {
        color: #d18b61;
        margin-right: 10px;
        margin-top: 5px;
    }

    .social-icons {
        margin-top: 20px;
    }

    .social-icons a {
        display: inline-block;
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        text-align: center;
        line-height: 40px;
        color: #fff;
        margin-right: 10px;
        transition: all 0.3s ease;
    }

    .social-icons a:hover {
        background: #d18b61;
        transform: translateY(-3px);
    }

    /* Footer link arrow styles */
    .footer-links ul {
        padding-left: 0;
        margin: 0;
        list-style: none;
    }

    .footer-links li {
        margin-bottom: 12px;
    }

    .footer-links a {
        color: #b3b3b3;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        transition: all .25s ease;
    }

    .footer-links a:hover {
        color: #d18b61;
    }

    .footer-arrow {
        color: #d18b61;
        margin-right: 10px;
        font-size: 0.95rem;
        transition: transform .25s ease;
    }

    .footer-links a:hover .footer-arrow {
        transform: translateX(3px);
    }

    .footer-bottom {
        background: rgba(0, 0, 0, 0.2);
        padding: 20px 0;
        margin-top: 40px;
    }

    .footer-bottom p {
        margin: 0;
        color: #b3b3b3;
        text-align: center;
    }

    .algin-change {
        padding-left: 90px;
    }

    @media (max-width: 1100px) {
        .algin-change {
            padding-left: 15px;
        }
    }

    /* Responsive adjustments */
    @media (max-width: 992px) {
        .footer {
            padding: 50px 0 20px;
        }

        .footer-col {
            margin-bottom: 30px;
        }

        .footer-title1::after {
            content: '';
            position: absolute;
            left: 0px;
            bottom: 0;
            height: 2px;
            width: 40px;
            background: #d18b61;
        }

    }

    @media (max-width: 768px) {
        .footer-title {
            font-size: 1.3rem;
        }
    }
</style>
<footer class="footer">
    <div class="container">

        <div class="row d-flex justify-content-between align-items-stretch">

            <div class="col-lg-3 col-md-6 footer-col d-flex flex-column">
                <img src="images/logo/footer.png" width="250px" alt="logo image">
                <!-- <h4 class="footer-title">About Us</h4> -->
                <div class="footer-about">
                    <p>Trusted name in construction & real estate <br>development in Nagercoil for over a decade.</p>
                </div>
                <div class="social-icons mt-auto">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://www.instagram.com/mahalakshmihomes8888/?igsh=MWV6d2hid2o1bGxzNw%3D%3D&utm_source=qr#" target="_blank"><i class="fab fa-instagram"></i></a>
               
                </div>
            </div>
            <div class="col-lg-3 col-md-6 footer-col d-flex flex-column algin-change ">
                <h4 class="footer-title">Quick Links</h4>
                <div class="footer-links">
                    <ul>
                        <li><a href="index.php"><i class="fas fa-angle-right footer-arrow" aria-hidden="true"></i>
                                Home</a></li>
                        <li><a href="about.php"><i class="fas fa-angle-right footer-arrow" aria-hidden="true"></i> About
                                Us</a></li>
                        <li><a href="projects.php"><i class="fas fa-angle-right footer-arrow" aria-hidden="true"></i>
                                Projects</a></li>
                        <li><a href="service.php"><i class="fas fa-angle-right footer-arrow" aria-hidden="true"></i>
                                Services</a></li>
                        <li><a href="contact.php"><i class="fas fa-angle-right footer-arrow" aria-hidden="true"></i>
                                Contact</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 footer-col d-flex flex-column">
                <h4 class="footer-title">Our Services</h4>
                <div class="footer-links">
                    <ul>
                        <li><a href="residential-construction.php"><i class="fas fa-angle-right footer-arrow"
                                    aria-hidden="true"></i>Residential Construction</a></li>
                        <li><a href="real-estate-development.php"><i class="fas fa-angle-right footer-arrow"
                                    aria-hidden="true"></i>Real Estate Development</a></li>
                        <li><a href="joint-venture-projects.php"><i class="fas fa-angle-right footer-arrow"
                                    aria-hidden="true"></i>Joint Venture Projects</a></li>
                        <li><a href="interior-renovation-works.php"><i class="fas fa-angle-right footer-arrow"
                                    aria-hidden="true"></i>Interior & Renovation</a></li>
                                    <li><a href="commercial.php"><i class="fas fa-angle-right footer-arrow"
                                    aria-hidden="true"></i>Commercial Works</a></li>
                    </ul>
                  
                </div>
            </div>
            <div class="col-lg-3 col-md-6 footer-col d-flex flex-column">
                <h4 class="footer-title">Contact Info</h4>
                <div class="contact-info">
                    <p>
                        <i class="fas fa-map-marker-alt"></i>
                        <span><a href="#">93, Vattavalai,<br>
                                Edalakudy Post,<br>
                                Nagercoil – 629002, </a></span>
                    </p>
                    <p>
                        <i class="fas fa-phone"></i>
                        <span><a href="tel:8879888426">+91 88798 88426</a></span>
                    </p>
                     <p>
                        <i class="fas fa-phone"></i>
                        <span><a href="tel:8489731608">+91 84897 31608</a></span>
                    </p>
                    <p>
                        <i class="fas fa-envelope"></i>
                        <span><a href="mailto:drvikneshsekar@gmail.com">drvikneshsekar@gmail.com</a></span>
                    </p>
                </div>
            </div>
        </div>

        <div class="footer-bottom" style="background:rgb(122 119 119 / 20%);">
            <div class="container">
                <p>&copy; Copyright © 2025 <a href="https://artic9.com/" target="_blank">Artic9 Creative Agency</a> All
                    Rights Reserved</p>
            </div>
        </div>
    </div>
</footer>