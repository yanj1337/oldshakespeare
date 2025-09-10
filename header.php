<?php

/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package oldshakespeare
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">


	<link rel="preconnect" href="https://fonts.googleapis.com" />
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
	<link href="https://fonts.googleapis.com/css2?family=Gothic+A1:wght@800&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous" />
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />

	<link rel="icon" type="image/x-icon" href="<?php echo get_template_directory_uri(); ?>/img/logo.png" />
	<link href="<?php echo get_template_directory_uri(); ?>/css/style.css" rel="stylesheet" type="text/css" />
	<title>Old Shakespeare Pub&Restaurant</title>

	<style>

	</style>
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>
	<header>
		<div class="header">
			<div class="container text-center">
				<div class="info row align-items-center gy-2">
					<div class="logo col-md">
						<a href="/">
							<img src="<?php echo get_template_directory_uri(); ?>/img/logo.png" alt="Logo" width="140px" /></a>
					</div>

					<div class="col-md location">
						<ul class="firstul">
							<li>
								<img src="<?php echo get_template_directory_uri(); ?>/img/location.png" width="14px" alt="Location" />
							</li>
						</ul>
						<ul class="locationul">
							<li id="location">Turtle Bay, Esentepe</li>
						</ul>
					</div>

					<div class="timetable col-md">
						<ul>
							<li>
								<img src="<?php echo get_template_directory_uri(); ?>/img/clock.png" width="18px" alt="Opening time" />
							</li>
						</ul>
						<ul class="timetableul">
							<li id="time">Weekdays: 11.00 - 24.00</li>
							<li id="time">Weekend: 11.00 - 01.00</li>
						</ul>
					</div>

					<div class="col-md phone">
						<ul class="firstul">
							<li><img src="<?php echo get_template_directory_uri(); ?>/img/phone.png" width="16px" alt="Phones" /></li>
						</ul>
						<ul>
							<li id="phone">
								<a href="tel:+905428514499">+90 (542) 851 44 99</a>
							</li>
						</ul>
					</div>

					<div class="col-md social">
						<a class="social-link" href="https://www.instagram.com/oldshakespearepub/" target="_blank">
							<ul class="firstul">
								<li>
									<img src="<?php echo get_template_directory_uri(); ?>/img/instagram.png" width="24px" alt="Instagram" />
								</li>
							</ul>
							<ul>
								<li id="social">Instagram</li>
							</ul>
						</a>
					</div>
				</div>
			</div>
		</div>


	</header>

	<nav>
		<div><a href="<?php echo esc_url(home_url('/menuTemp')); ?>">Menu</a></div>
		<div><a href="<?php echo esc_url(home_url('/about')); ?>">About us</a></div>
		<div><a href="<?php echo esc_url(home_url('/reservation')); ?>">Reservation</a></div>
	</nav>