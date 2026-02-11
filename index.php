<?php include "config.php"
?>
<!DOCTYPE html>
<html lang="en-US">



<!-- Mirrored from r-woodfinance.com/ by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 10 Feb 2026 22:23:54 GMT -->
<meta http-equiv="content-type" content="text/html;charset=UTF-8">

<head>


	<meta charset="UTF-8">
	<title>Home - <?php echo $name; ?></title>
	<meta property="og:image" content="<?php echo $url; ?>/admin/assets/images/logo/<?php echo $image; ?>">
	<!--<meta name="description" content="Successfully Providing the Best Banking Solution for over 10 years." />-->
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<link href="front/css/bootstrap.min.css" rel="stylesheet">
	<link href="front/css/main.css" rel="stylesheet">
	<link href="front/css/responsive.css" rel="stylesheet">

	<!-- Fonts -->
	<link
		href="css29465.php?family=Heebo:wght@100;500;600;700;900&amp;family=Libre+Baskerville:wght@400;700&amp;family=Work+Sans:wght@100;200;300;400;500;600;700;800;900&amp;display=swap"
		rel="stylesheet">

	<!-- Add site Favicon -->
	<link rel="icon" href="front/images/favicon.png" type="image/x-icon">


	<script src="jquery-3.6.1.min.js"></script>
	<link src="font-awesome/4.1.0/css/font-awesome.min.css" rel="stylesheet">
	<link href="npm/remixicon%402.5.0/fonts/remixicon.css" rel="stylesheet">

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
								<li class="share"><a href="p/about.php"><span
											class="icon icofont-handshake-deal"></span> Why <?php echo $name; ?>
										Home</a></li>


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
								<a href="index-2.php"><img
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
										<li><a href="index-2.php">Home</a></li>
										<li class="dropdown">
											<a href="#">Personal <i class="fa fa-caret-down"></i></a>
											<ul>
												<li><a href="p/ultimate-checking.php">Ultimate Checking</a></li>
												<li>
													<a href="p/health-savings-account.php">Health Savings Account
														(NSA)</a>
												</li>
												<li>
													<a href="p/individual-retirement-account.php">Individual
														Retirement Account(IRAs)</a>
												</li>
											</ul>
										</li>
										<li class="dropdown">
											<a href="#">Business <i class="fa fa-caret-down"></i></a>
											<ul>
												<li><a href="p/overdraft-protection-sweeps.php">Overdraft Protection
														& Sweeps</a></li>
												<li>
													<a href="p/business-essential-checking.php">Business Essential
														Checking</a>
												</li>
												<li>
													<a href="p/business-savings-account.php">Business Savings
														Account</a>
												</li>
											</ul>
										</li>
										<li class="dropdown">
											<a href="#">Loans <i class="fa fa-caret-down"></i></a>
											<ul class="from-right">
												<li><a href="p/home-mortgage-loans.php">Home Mortgage Loans</a></li>
												<li><a href="p/personal-loans.php">Personal Loans</a></li>
												<li><a href="p/working-capital-loans.php">Working Capital Loans</a>
												</li>
												<li><a href="p/investment-property-loans.php">Investment Property
														Loans</a></li>
												<li><a href="p/commercial-real-estate-loans.php">Commercial Real
														Estate Loans</a></li>
												<li><a href="p/business-term-loans.php">Business Term Loans</a></li>
											</ul>
										</li>
										<li class="dropdown">
											<a href="#">Services <i class="fa fa-caret-down"></i></a>
											<ul class="from-right">
												<li><a href="p/online-banking.php">Online Banking</a></li>
												<li><a href="p/wire-transfers.php">Wire Transfers</a></li>
												<li><a href="p/lost-cards.php">Lost or Stolen Cards</a></li>
											</ul>
										</li>
										<li class="current">
											<a href="p/contact.php">Contact</a>
										</li>
									</ul>
								</div>
							</nav>
						</div>
						<!-- Outer Box -->
						<div class="outer-box">
							<!-- Search Btn -->
							<div class="search-box-btn search-box-outer">
								<a href="<?php echo $url; ?>/login" class="theme-btn btn-style-one"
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
						<a href="index-2.php"><img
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
		<!-- Banner Section -->
		<div class="banner-section">
			<div class="main-slider-carousel owl-carousel owl-theme" style="height:620px;">

				<div class="slide" data-bg-image="<?php echo $url; ?>/front/images/main-slider/intro-1.jpg"
					style="height:620px;">
					<div class="auto-container w-100">
						<div class="row clearfix">
							<!-- Content Column -->
							<div class="content-column col-lg-7 col-md-12 col-sm-12">
								<div class="inner-column">
									<h1> <span>Offering Financial Inclusion for all</span> </h1>
									<div class="text" style="color:#1F1B44;"><?php echo $name; ?> continues to
										offer diverse financial products <br>through our many product lines.</div>
									<div class="btn-box">
										<a href="<?php echo $url; ?>/opening.php" class="theme-btn btn-style-one"><span
												class="txt">Open Account
												Now</span></a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>



			</div>


		</div>
		<!-- End Banner Section -->

		<!-- CTA Section Start -->
		<div class="cta-section" style="background:#1F1B44;">
			<div class="auto-container">
				<div class="row align-items-center">
					<div class="col-lg-7">
						<!-- CTA Content Start -->
						<div class="cta-content">
							<h3 class="title">For Enquires Or Support <span class="text-bold">Call us now!</span>
							</h3>
							<p>We prodive a dedicated support 24/7 for any your question</p>
						</div>
						<!-- CTA Content End -->
					</div>
					<div class="col-lg-5">
						<!-- CTA Phone Number Start -->
						<div class="cta-phone text-lg-end text-strat">
							<h2 class="title"><?php echo $phone; ?></h2>
						</div>
						<!-- CTA Phone Number Start -->
					</div>
				</div>
			</div>
		</div>
		<!-- CTA Section End -->

		<!-- About Section -->
		<div class="about-section">
			<div class="auto-container">
				<div class="inner-container">
					<div class="row align-items-center clearfix">
						<!-- Image Column -->
						<div class="image-column col-lg-6">
							<div class="about-image">
								<div class="about-inner-image">
									<img src="front/images/about/home-about.png" alt="about">
								</div>
							</div>
						</div>

						<!-- Content Column -->
						<div class="content-column col-lg-6 col-md-12 col-sm-12 mb-0">
							<div class="about-column">
								<div class="sec-title">
									<div class="title">about us</div>
									<h2> <span><?php echo $name; ?></span> <br></h2>
								</div>
								<div class="text">
									<p>
										<?php echo $name; ?> continues to serve the financial needs of
										individuals, farmers, businesses, and industries by offering the traditional
										banking products, as well as online, mobile and telephone banking products.
									</p>
								</div>
								<div class="signature">Winsthood</div>
							</div>
						</div>

					</div>
				</div>
			</div>
		</div>
		<!-- End About Section -->

		<!-- Services Section -->
		<div class="services-section">
			<div class="auto-container">
				<div class="sec-title">
					<div class="title">our services</div>
					<h2><span>Best Solutions</span> For Your Business</h2>
				</div>
				<div class="inner-container">
					<div class="row g-0">

						<!-- Service Block -->
						<div class="service-block col-lg-3 col-md-6 col-sm-12">
							<div class="inner-box">
								<div class="icon-box">
									<span class="icon ti-shield"></span>
								</div>
								<h5><a>Secure Transactions</a></h5>
								<div class="text">Very secured and supervised means to save, invest and transfer
									your funds at full guarantee.</div>
							</div>
						</div>

						<!-- Service Block -->
						<div class="service-block col-lg-3 col-md-6 col-sm-12">
							<div class="inner-box">
								<div class="icon-box">
									<span class="icon ti-home"></span>
								</div>
								<h5><a>Real Estate</a></h5>
								<div class="text">Invest in the Real Estate Industry, the Fastest and largest income
									generator. <?php echo $name; ?> gives you this superior and unique edge.</div>
							</div>
						</div>

						<!-- Service Block -->
						<div class="service-block col-lg-3 col-md-6 col-sm-12">
							<div class="inner-box">
								<div class="icon-box">
									<span class="fab fa-bitcoin"></span>
								</div>
								<h5><a>Digital Assets</a></h5>
								<div class="text">Digital assets, like bitcoin, are an emerging asset class for
									investors.Our digital asset fund offers investors exposure to bitcoin and other
									assets.</div>
							</div>
						</div>

						<!-- Service Block -->
						<div class="service-block col-lg-3 col-md-6 col-sm-12">
							<div class="inner-box">
								<div class="icon-box">
									<span class="icon ti-money"></span>
								</div>
								<h5><a> Quick Loans</a></h5>
								<div class="text">We have great loan offers to help meet your needs with very low
									interest rates. Also available to every one regardless of your status.</div>
							</div>
						</div>

					</div>

				</div>
			</div>
		</div>
		<!-- End Services Section -->

		<!-- Project Section -->
		<div class="project-section">
			<div class="auto-container">

				<!-- Sec Title -->
				<div class="sec-title">
					<div class="clearfix">
						<div class="pull-left">
							<h2>See Our <span>Successful Strategies</span></h2>
						</div>
					</div>
				</div>

			</div>
			<div class="outer-container">
				<div class="row clearfix">

					<!-- Column -->
					<div class="column col-lg-6 col-md-12 col-sm-12">
						<div class="row clearfix">

							<!-- Inner Column -->
							<div class="inner-column col-lg-6 col-md-6 col-sm-12">
								<div class="gallery-block">
									<div class="inner-box">
										<div class="image">
											<img src="front/images/gallery/2.jpg" alt="">
											<div class="overlay-box">
												<div class="overlay-inner">
													<h3><a><?php echo $name; ?></a></h3>
													<div class="designation">Banking & Financial</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>

							<!-- Inner Column -->
							<div class="inner-column col-lg-6 col-md-6 col-sm-12">
								<div class="gallery-block">
									<div class="inner-box">
										<div class="image">
											<img src="front/images/gallery/3.jpg" alt="">
											<div class="overlay-box">
												<div class="overlay-inner">
													<h3><a><?php echo $name; ?></a></h3>
													<div class="designation">Business Consultation</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>

							<!-- Inner Column -->
							<div class="inner-column col-lg-12 col-md-12 col-sm-12">
								<div class="gallery-block">
									<div class="inner-box">
										<div class="image">
											<img src="front/images/gallery/4.jpg" alt="">
											<div class="overlay-box">
												<div class="overlay-inner">
													<h3><a><?php echo $name; ?></a></h3>
													<div class="designation">Saving & Strategy</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>

						</div>
					</div>

					<!-- Column -->
					<div class="column col-lg-6 col-md-12 col-sm-12">
						<div class="gallery-block">
							<div class="inner-box">
								<div class="image">
									<img src="front/images/gallery/1.jpg" alt="">
									<div class="overlay-box">
										<div class="overlay-inner">
											<h3><a><?php echo $name; ?></a></h3>
											<div class="designation">Home & Business Loan</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>

				</div>
			</div>
		</div>
		<!-- End Project Section -->



		<!-- Sponsors Section -->
		<div class="sponsors-section">
			<div class="auto-container">

				<div class="carousel-outer">
					<!--Sponsors Slider-->
					<ul class="sponsors-carousel owl-carousel owl-theme">
						<li>
							<div class="image-box"><a href="#"><img src="front/images/clients/1.png" alt=""></a>
							</div>
						</li>
						<li>
							<div class="image-box"><a href="#"><img src="front/images/clients/2.png" alt=""></a>
							</div>
						</li>
						<li>
							<div class="image-box"><a href="#"><img src="front/images/clients/4.png" alt=""></a>
							</div>
						</li>
						<li>
							<div class="image-box"><a href="#"><img src="front/images/clients/5.png" alt=""></a>
							</div>
						</li>
						<li>
							<div class="image-box"><a href="#"><img src="front/images/clients/1.png" alt=""></a>
							</div>
						</li>
						<li>
							<div class="image-box"><a href="#"><img src="front/images/clients/2.png" alt=""></a>
							</div>
						</li>
					</ul>
				</div>

			</div>
		</div>
		<!--End Sponsors Section-->

		<!-- Reputation Section Two -->
		<div class="reputation-section-two style-two">
			<div class="auto-container">
				<div class="row clearfix">

					<!-- Form Column -->
					<div class="form-column col-lg-5 col-md-12 col-sm-12">
						<div class="inner-column">
							<div class="form-boxed">
								<!-- <h5>Our Values</h5> -->
								<div class="text">The mission of <?php echo $name; ?> is to contribute to the
									sustainable development of the international banking sector by
									providing. Below are our core values</div>

								<div class="consult-form">
									<div class="sidebar-widget categories-blog">
										<div class="sidebar-title">
											<h4>Our Values</h4>
										</div>
										<ul>
											<li><a>Integrity and honesty </a></li>
											<li><a>Loyalty </a></li>
											<li><a>Teamwork</a></li>
											<li><a>Community </a></li>
											<li><a>Accountability </a></li>
											<li><a>Excellence </a></li>
											<li><a>Confidentiality </a></li>
											<li><a>Relationship </a></li>
										</ul>
									</div>
								</div>
							</div>

						</div>
					</div>

					<!-- Content Column -->
					<div class="content-column col-lg-7 col-md-12 col-sm-12">
						<div class="inner-column">
							<div class="sec-title">
								<div class="title">why choose us</div>
								<h2><span>Your Success </span>Means<br> a lot To Us</h2>
							</div>
							<div class="blocks-outer">

								<!-- Reputation Block -->
								<div class="reputation-block">
									<div class="inner-box">
										<h5>Our Vision</h5>
										<div class="text">To be a leading bank in the World, supporting the
											development of small businesses and financial inclusion around the
											world.</div>
									</div>
								</div>

								<!-- Reputation Block -->
								<div class="reputation-block">
									<div class="inner-box">
										<h5>Our Mission</h5>
										<div class="text">The mission of <?php echo $name; ?> is to contribute to
											the
											sustainable development of the international banking sector by
											providing responsible financial services and solutions to households and
											micro, small and medium enterprises, using internationally
											recognized best banking practices. We are committed to delivering value
											for our clients, shareholders, employees, and society at large.
											The mission is based on our values: integrity and openness,
											professionalism, commitment to customers, team work, and social and
											environmental responsibility.</div>
									</div>
								</div>



							</div>
						</div>
					</div>

				</div>
			</div>
		</div>
		<!-- End Reputation Section -->



		<!-- Blog Section -->
		<div class="blog-section">
			<div class="auto-container">
				<!-- Sec Title -->

				<div class="inner-container">
					<div class="clearfix row g-0">
						<!-- Column -->
						<div class="column col-lg-8 col-md-12 col-sm-12">

							<!-- News Block -->
							<div class="news-block">
								<div class="inner-box">
									<div class="clearfix">
										<!-- Image Column -->
										<div class="image-column col-lg-6 col-md-6 col-sm-12">
											<div class="inner-column">
												<div class="image">
													<a><img src="front/images/resource/news-1.jpg" alt=""></a>
												</div>
											</div>
										</div>
										<!-- Content Column -->
										<div class="content-column col-lg-6 col-md-6 col-sm-12">
											<div class="inner-column">
												<div class="arrow-one"></div>
												<div class="title">Home Mortgage Loans</div>
												<h4><a>The keys to your dream home are within reach — and we can
														help you get them with affordable and flexible rates.</a>
												</h4>
												<div class="post-date">December 14th, 2020 by <span>Admin</span>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>

							<!-- News Block -->
							<div class="news-block">
								<div class="inner-box">
									<div class="clearfix row g-0">
										<!-- Content Column -->
										<div class="content-column col-lg-6 col-md-6 col-sm-12 order-lg-1 order-2">
											<div class="inner-column">
												<div class="arrow-two"></div>
												<div class="title">Personal Needs</div>
												<h4><a>Whether it's a sudden expense or just vacation to get away
														from everything, <?php echo $name; ?> can make it
														happen.</a>
												</h4>
												<div class="post-date">June 6th, 2003 by <span>Admin</span></div>
											</div>
										</div>
										<!-- Image Column -->
										<div class="image-column col-lg-6 col-md-6 col-sm-12 order-lg-2 order-1">
											<div class="inner-column">
												<div class="image">
													<a><img src="front/images/resource/news-2.jpg" alt=""></a>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>

						</div>

						<!-- Column -->
						<div class="column col-lg-4 col-md-12 col-sm-12">
							<!-- News Block Two -->
							<div class="news-block-two">
								<div class="inner-box">
									<div class="image">
										<a><img src="front/images/resource/news-3.jpg" alt=""></a>
										<div class="arrow"></div>
									</div>
									<div class="lower-content">
										<div class="title">HSA</div>
										<h4><a>An HSA (Health Saving Account) helps employees save in advance for
												future medical expenses.</a></h4>
										<div class="post-date">May 13th, 2013 by <span>Admin</span></div>
									</div>
								</div>
							</div>
						</div>

					</div>
				</div>
			</div>
		</div>
		<!-- End Blog Section -->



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
											<li><a href="p/about.php">About Us</a></li>
											<li><a href="p/working-capital-loans.php">Working Loans</a></li>
											<li><a href="p/ultimate-checking.php">Ultimate Checking</a></li>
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
											<li><a href="p/business-savings-account.php">Business Account</a></li>
											<li><a href="p/lost-cards.php">Lost Card</a></li>
											<li><a href="p/health-savings-account.php">Health Savings</a></li>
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

	<script src="front/js/jquery.js"></script>
	<script src="front/js/popper.min.js"></script>
	<script src="front/js/bootstrap.min.js"></script>
	<script src="front/js/jquery.mCustomScrollbar.concat.min.js"></script>
	<script src="front/js/jquery.fancybox.js"></script>
	<script src="front/js/appear.js"></script>
	<script src="front/js/owl.js"></script>
	<script src="front/js/wow.js"></script>
	<script src="front/js/validate.js"></script>
	<script src="front/js/jquery-ui.js"></script>
	<script src="front/js/script.js"></script>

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
<!-- Mirrored from r-woodfinance.com/ by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 10 Feb 2026 22:24:24 GMT -->

</html>