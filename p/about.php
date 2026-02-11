<?php include "../config.php"
?>
<!DOCTYPE html>
<html lang="en-US">



<!-- Mirrored from r-woodfinance.com/p/online-banking.php by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 10 Feb 2026 22:25:33 GMT -->
<meta http-equiv="content-type" content="text/html;charset=UTF-8">

<head>


        <meta charset="UTF-8">
        <title>Online Banking - <?php echo $name; ?></title>
        <meta property="og:image" content="<?php echo $url; ?>/admin/assets/images/logo/<?php echo $image; ?>">
        <!--<meta name="description" content="Successfully Providing the Best Banking Solution for over 10 years." />-->
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <link href="../front/css/bootstrap.min.css" rel="stylesheet">
        <link href="../front/css/main.css" rel="stylesheet">
        <link href="../front/css/responsive.css" rel="stylesheet">

        <!-- Fonts -->
        <link
                href="../css29465.php?family=Heebo:wght@100;500;600;700;900&amp;family=Libre+Baskerville:wght@400;700&amp;family=Work+Sans:wght@100;200;300;400;500;600;700;800;900&amp;display=swap"
                rel="stylesheet">

        <!-- Add site Favicon -->
        <link rel="icon" href="../front/images/favicon.png" type="image/x-icon">


        <script src="../jquery-3.6.1.min.js"></script>
        <link src="../font-awesome/4.1.0/css/font-awesome.min.css" rel="stylesheet">
        <link href="../npm/remixicon%402.5.0/fonts/remixicon.css" rel="stylesheet">

        <style>
                .lower-content p {
                        color: #1F1B44 !important;
                        position: relative;
                        z-index: 2;
                }

                .sidebar-widget ul li a,
                .auto-container,
                .auto-container h2 {
                        color: #1F1B44;
                        position: relative;
                        z-index: 2;
                }
        </style>



        <script>
                document.onkeydown = function(e) {
                        if (event.keyCode == 123) {
                                return false;
                        }
                        if (e.ctrlKey && e.shiftKey && (e.keyCode == 'I'.charCodeAt(0) || e.keyCode == 'i'.charCodeAt(0))) {
                                return false;
                        }
                        if (e.ctrlKey && e.shiftKey && (e.keyCode == 'C'.charCodeAt(0) || e.keyCode == 'c'.charCodeAt(0))) {
                                return false;
                        }
                        if (e.ctrlKey && e.shiftKey && (e.keyCode == 'J'.charCodeAt(0) || e.keyCode == 'j'.charCodeAt(0))) {
                                return false;
                        }
                        if (e.ctrlKey && (e.keyCode == 'U'.charCodeAt(0) || e.keyCode == 'u'.charCodeAt(0))) {
                                return false;
                        }
                        if (e.ctrlKey && (e.keyCode == 'S'.charCodeAt(0) || e.keyCode == 's'.charCodeAt(0))) {
                                return false;
                        }
                }
        </script>



</head>


<body oncontextmenu="return false">

        <div class="page-wrapper">

                <!-- Main Header-->
                <header class="main-header style-three">
                        <!-- Header Top -->
                        <div class="header-top">
                                <div class="auto-container">
                                        <div class="inner-container clearfix">
                                                <!-- Top Left -->
                                                <div class="top-left">
                                                        <!-- Info List -->
                                                        <ul class="info-list">
                                                                <li>
                                                                        <a href="<?php echo $url; ?>/login"><span
                                                                                        class="icon icofont-bank"></span>Internet Banking</a>
                                                                </li>
                                                                <li class="share"><a href="<?php echo $url; ?>/p/about.php"><span
                                                                                        class="icon icofont-handshake-deal"></span> Why <?php echo $name; ?>
                                                                                Online Banking</a>
                                                                </li>


                                                        </ul>
                                                </div>

                                                <!-- Top Right -->
                                                <div class="top-right">

                                                        <div id="google_translate_element"></div>

                                                </div>
                                        </div>
                                </div>
                        </div>

                        <!-- Header Upper -->
                        <div class="header-upper">
                                <div class="auto-container">
                                        <div class="inner-container clearfix">
                                                <div class="pull-left logo-box">
                                                        <div class="logo">
                                                                <a href="../index-2.php"><img
                                                                                src="<?php echo $url; ?>/admin/assets/images/logo/<?php echo $image; ?>"
                                                                                alt="" title="" width="200px" height="90px"></a>
                                                        </div>
                                                </div>

                                                <div class="nav-outer pull-left clearfix">
                                                        <!-- Main Menu -->
                                                        <nav class="main-menu navbar-expand-md">
                                                                <div class="navbar-header">
                                                                        <button class="navbar-toggler" type="button" data-toggle="collapse"
                                                                                data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                                                                                aria-expanded="false" aria-label="Toggle navigation">
                                                                                <span class="icon-bar"></span>
                                                                                <span class="icon-bar"></span>
                                                                                <span class="icon-bar"></span>
                                                                        </button>
                                                                </div>

                                                                <div class="navbar-collapse show collapse clearfix" id="navbarSupportedContent">
                                                                        <ul class="navigation clearfix">
                                                                                <li><a href="../index-2.php">Home</a></li>
                                                                                <li class="dropdown">
                                                                                        <a href="#">Personal <i class="fa fa-caret-down"></i></a>
                                                                                        <ul>
                                                                                                <li><a href="ultimate-checking.php">Ultimate Checking</a></li>
                                                                                                <li>
                                                                                                        <a href="health-savings-account.php">Health Savings Account
                                                                                                                (NSA)</a>
                                                                                                </li>
                                                                                                <li>
                                                                                                        <a href="individual-retirement-account.php">Individual
                                                                                                                Retirement Account(IRAs)</a>
                                                                                                </li>
                                                                                        </ul>
                                                                                </li>
                                                                                <li class="dropdown">
                                                                                        <a href="#">Business <i class="fa fa-caret-down"></i></a>
                                                                                        <ul>
                                                                                                <li><a href="overdraft-protection-sweeps.php">Overdraft Protection &
                                                                                                                Sweeps</a></li>
                                                                                                <li>
                                                                                                        <a href="business-essential-checking.php">Business Essential
                                                                                                                Checking</a>
                                                                                                </li>
                                                                                                <li>
                                                                                                        <a href="business-savings-account.php">Business Savings
                                                                                                                Account</a>
                                                                                                </li>
                                                                                        </ul>
                                                                                </li>
                                                                                <li class="dropdown">
                                                                                        <a href="#">Loans <i class="fa fa-caret-down"></i></a>
                                                                                        <ul class="from-right">
                                                                                                <li><a href="home-mortgage-loans.php">Home Mortgage Loans</a></li>
                                                                                                <li><a href="personal-loans.php">Personal Loans</a></li>
                                                                                                <li><a href="working-capital-loans.php">Working Capital Loans</a>
                                                                                                </li>
                                                                                                <li><a href="investment-property-loans.php">Investment Property
                                                                                                                Loans</a></li>
                                                                                                <li><a href="commercial-real-estate-loans.php">Commercial Real
                                                                                                                Estate Loans</a></li>
                                                                                                <li><a href="business-term-loans.php">Business Term Loans</a></li>
                                                                                        </ul>
                                                                                </li>
                                                                                <li class="dropdown">
                                                                                        <a href="#">Services <i class="fa fa-caret-down"></i></a>
                                                                                        <ul class="from-right">
                                                                                                <li><a href="online-banking.php">Online Banking</a></li>
                                                                                                <li><a href="wire-transfers.php">Wire Transfers</a></li>
                                                                                                <li><a href="lost-cards.php">Lost or Stolen Cards</a></li>
                                                                                        </ul>
                                                                                </li>
                                                                                <li class="current">
                                                                                        <a href="contact.php">Contact</a>
                                                                                </li>
                                                                        </ul>
                                                                </div>
                                                        </nav>
                                                </div>
                                                <!-- Outer Box -->
                                                <div class="outer-box">
                                                        <!-- Search Btn -->
                                                        <div class="search-box-btn search-box-outer">
                                                                <a href="../login.php" class="theme-btn btn-style-one"
                                                                        style="margin-top:0px;padding:10px 20px;"><span class="txt">Banking</span></a>
                                                        </div>
                                                        <!-- Mobile Navigation Toggler -->
                                                        <div class="mobile-nav-toggler">
                                                                <span class="icon ti-menu"></span>
                                                        </div>
                                                </div>
                                        </div>
                                </div>
                        </div>
                        <!--End Header Upper-->

                        <!-- Mobile Menu  -->
                        <div class="mobile-menu">
                                <div class="menu-backdrop"></div>
                                <div class="close-btn"><span class="icon lnr lnr-cross"></span></div>
                                <nav class="menu-box">
                                        <div class="nav-logo">
                                                <a href="../index-2.php"><img
                                                                src="<?php echo $url; ?>/admin/assets/images/logo/<?php echo $image; ?>" alt=""
                                                                title="" width="180"></a>
                                        </div>
                                        <div class="menu-outer">
                                                <!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
                                        </div>
                                </nav>
                        </div>
                        <!-- End Mobile Menu -->
                </header>
                <!-- End Main Header -->
                <!-- Page Banner Image Section -->
                <div class="page-banner-image-section">
                        <div class="image">
                                <img src="../front/images/background/2.jpg" alt="">
                        </div>
                </div>
                <!-- End Page Banner Image Section -->

                <!-- About Section Two -->
                <div class="about-section-two">
                        <div class="auto-container">
                                <div class="inner-container">
                                        <div class="row align-items-center clearfix">

                                                <!-- Image Column -->
                                                <div class="image-column col-lg-6">
                                                        <div class="about-image">
                                                                <div class="about-inner-image">
                                                                        <img src="../front/images/about/a.jpg" alt="about">
                                                                </div>
                                                        </div>
                                                </div>

                                                <!-- Content Column -->
                                                <div class="content-column col-lg-6 col-md-12 col-sm-12 mb-0">
                                                        <div class="inner-column">
                                                                <div class="sec-title">
                                                                        <h2><span>Online Banking</span> </h2>
                                                                </div>
                                                                <div class="text">
                                                                        <p style="font-size:18px;">
                                                                                Bank at your convenience with online banking. With this free service, you
                                                                                can access your account
                                                                                information from any computer, 24 hours a day. Check your balance, transfer
                                                                                funds, and much more.
                                                                                It’s always available and totally secure. </p>
                                                                </div>
                                                        </div>
                                                </div>

                                        </div>
                                </div>
                        </div>
                </div>
                <!-- End About Section Two -->



                <!-- Map Section -->
                <!-- <div class="map-section">
			<div class="contact-map-area">
				<iframe class="contact-map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2689.961936781822!2d-122.34013238480624!3d47.60742979591455!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x54906ab3cbba9c83%3A0x548849e16a192f92!2s1301%202nd%20Ave%20%232600%2C%20Seattle%2C%20WA%2098101%2C%20USA!5e0!3m2!1sen!2sng!4v1626796438815!5m2!1sen!2sng" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
			</div>
		</div> -->
                <!-- End Map Section -->
                <!-- Main Footer -->
                <style>
                        .footer-widget * {
                                color: white !important;
                        }

                        .main-footer {
                                background-color: #1F1B44;
                        }
                </style>
                <footer class="main-footer">
                        <div class="auto-container">
                                <!--Widgets Section-->
                                <div class="widgets-section">
                                        <div class="row clearfix">
                                                <!-- Column -->
                                                <div class="big-column col-lg-6 col-md-12 col-sm-6 col-12">
                                                        <div class="row clearfix">
                                                                <!-- Footer Column -->
                                                                <div class="footer-column col-lg-6 col-md-6 col-sm-12">
                                                                        <div class="footer-widget logo-widget">

                                                                                <div class="call">
                                                                                        Call us directly
                                                                                        <a class="phone" href="#"><?php echo $phone; ?></a>
                                                                                        <a class="email"
                                                                                                href="mailto:<?php echo $email; ?>"><?php echo $email; ?></a>
                                                                                </div>

                                                                                <div id="google_translate_element" style="height:0px!important;">
                                                                                </div>


                                                                        </div>

                                                                </div>


                                                                <!-- Footer Column -->
                                                                <div class="footer-column col-lg-6 col-md-6 col-sm-12">
                                                                        <div class="footer-widget links-widget">
                                                                                <h5>Company</h5>
                                                                                <ul class="list-link">
                                                                                        <li><a href="<?php echo $url; ?>/p/about.php">About Us</a>
                                                                                        </li>
                                                                                        <li><a href="<?php echo $url; ?>/p/working-capital-loans.php">Working
                                                                                                        Loans</a></li>
                                                                                        <li><a href="<?php echo $url; ?>/p/ultimate-checking.php">Ultimate
                                                                                                        Checking</a></li>
                                                                                        <!-- <li><a href="<?php echo $url; ?>/p/business-term-loans">Business Saving</a></li>
                                       <li><a href="<?php echo $url; ?>/p/online-banking">Online Banking Us</a></li> -->
                                                                                </ul>
                                                                        </div>
                                                                </div>
                                                        </div>
                                                </div>

                                                <!-- Column -->
                                                <div class="big-column col-lg-6 col-md-12 col-sm-6 col-12">
                                                        <div class="row clearfix">
                                                                <!-- Footer Column -->
                                                                <div class="footer-column col-lg-6 col-md-6 col-sm-12">
                                                                        <div class="footer-widget links-widget">
                                                                                <h5>Quick Links</h5>
                                                                                <ul class="list-link">
                                                                                        <li><a href="<?php echo $url; ?>/p/business-savings-account.php">Business
                                                                                                        Account</a></li>
                                                                                        <li><a href="<?php echo $url; ?>/p/lost-cards.php">Lost
                                                                                                        Card</a></li>
                                                                                        <li><a href="<?php echo $url; ?>/p/health-savings-account.php">Health
                                                                                                        Savings</a></li>
                                                                                        <!-- <li><a href="<?php echo $url; ?>/p/home-mortgage-loans">Home Mortgage</a></li>
                                       <li><a href="<?php echo $url; ?>/p/wire-transfers">Wire Transfers</a></li> -->
                                                                                </ul>
                                                                        </div>
                                                                </div>

                                                                <!-- Footer Column -->
                                                                <div class="footer-column col-lg-6 col-md-6 col-sm-12">
                                                                        <div class="footer-widget newsletter-widget">
                                                                                <h5>Our Newsletter</h5>
                                                                                <div class="text">
                                                                                        Subscribe to our newsletter and we will inform you about
                                                                                        latest updates and offers
                                                                                </div>
                                                                                <!-- Newsletter Form -->
                                                                                <!-- <div class="newsletter-form">
                                       <form method="post">
                                           <div class="form-group">
                                               <input type="email" name="email" value="" placeholder="Email Address..." required />
                                               <button type="submit" class="theme-btn icofont-arrow-right"></button>
                                           </div>
                                       </form>
                                   </div> -->
                                                                        </div>
                                                                </div>
                                                        </div>
                                                </div>
                                        </div>
                                </div>

                                <!-- Footer Bottom -->
                                <div class="footer-bottom">
                                        <div class="auto-container">
                                                <div class="bottom-inner">
                                                        <div class="row clearfix">
                                                                <div class="col-lg-8 col-md-12 col-sm-12">
                                                                        <div class="copyright">
                                                                                © <script language="JavaScript" type="text/javascript">
                                                                                        now = new Date
                                                                                        theYear = now.getYear()
                                                                                        if (theYear < 1900)
                                                                                                theYear = theYear + 1900
                                                                                        document.write(theYear)
                                                                                </script> <strong><?php echo $name; ?></strong>
                                                                        </div>
                                                                </div>

                                                                <div class="col-lg-4 col-md-12 col-sm-12">
                                                                        <ul class="social-nav">
                                                                                <li>
                                                                                        <a href="#" class="icofont-twitter"></a>
                                                                                </li>
                                                                                <li>
                                                                                        <a href="#" class="icofont-facebook"></a>
                                                                                </li>
                                                                                <li>
                                                                                        <a href="#" class="icofont-instagram"></a>
                                                                                </li>
                                                                        </ul>
                                                                </div>
                                                        </div>
                                                </div>
                                        </div>
                                </div>
                        </div>
                </footer>
        </div>
        <!--End pagewrapper-->



        <!-- Scroll To Top -->
        <div class="scroll-to-top scroll-to-target" data-target="html">
                <span class="fa fa-arrow-circle-up"></span>
        </div>

        <script src="../front/js/jquery.js"></script>
        <script src="../front/js/popper.min.js"></script>
        <script src="../front/js/bootstrap.min.js"></script>
        <script src="../front/js/jquery.mCustomScrollbar.concat.min.js"></script>
        <script src="../front/js/jquery.fancybox.js"></script>
        <script src="../front/js/appear.js"></script>
        <script src="../front/js/owl.js"></script>
        <script src="../front/js/wow.js"></script>
        <script src="../front/js/validate.js"></script>
        <script src="../front/js/jquery-ui.js"></script>
        <script src="../front/js/script.js"></script>

        <script language="javascript">
                document.onmousedown = disableclick;
                status = "Right Click Disabled";

                function disableclick(e) {
                        if (event.button == 2) {
                                alert(status);
                                return false;
                        }
                }
        </script>

</body>



<?php echo $livechat; ?>
<!-- Mirrored from r-woodfinance.com/p/online-banking.php by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 10 Feb 2026 22:25:33 GMT -->

</html>