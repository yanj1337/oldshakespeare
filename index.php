<?php

/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package oldshakespeare
 */

get_header();
?>

<div class="swiper">
	<!-- Additional required wrapper -->
	<div class="swiper-wrapper">
		<div class="swiper-slide">
			<div class="swiper-slide-inner slider-1">

				<h1>Ready to prepare delicious food for you!</h1>
			</div>
		</div>

		<div class="swiper-slide">
			<div class="swiper-slide-inner slider-3">
				<div class="container">
					<h1>Wonderful atmosphere and surroundings for a pleasant evening!</h1>
				</div>
			</div>
		</div>
		<div class="swiper-slide">
			<div class="swiper-slide-inner slider-4">
				<div class="container"></div>
			</div>
		</div>

		<div class="swiper-slide">
			<div class="swiper-slide-inner slider-6">
				<div class="container"></div>
			</div>
		</div>
	</div>
	<div class="swiper-pagination"></div>
	<div class="swiper-button-prev"></div>
	<div class="swiper-button-next"></div>
</div>

<!-- <main>
	<div class="container">
		<div class="content">
			<h1>Old Shakespeare</h1>
		</div>
		<div class="content">
			<h2>PUB & RESTAURANT</h2>
		</div>

		<div class="index-wrapper">
			<a href="<?php echo esc_url(home_url('/menuTemp')); ?>" class="index-wrapper-btn menu">
				<h1 class="index-wrapper-btn-text">Menu</h1>
				<div class="index-wrapper-btn-overlay"></div>
			</a>

			<a href="<?php echo esc_url(home_url('/about')); ?>" class="index-wrapper-btn about">
				<h1 class="index-wrapper-btn-text">About us</h1>
				<div class="index-wrapper-btn-overlay"></div>
			</a>
		</div>

		<div class="index-wrapper notfull">
			<a href="<?php echo esc_url(home_url('/reservation')); ?>" class="index-wrapper-btn reservation">
				<h1 class="index-wrapper-btn-text">Reservation</h1>
				<div class="index-wrapper-btn-overlay"></div>
			</a>
		</div>
	</div>
</main> -->

<div class="google-map">
	<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1568.4692866537932!2d33.5293684112149!3d35.34063953224!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14de47904146bb15%3A0x51f8b427376ec901!2sOld%20Shakespeare%20Pub%26Restaurant!5e0!3m2!1sru!2s!4v1678835314519!5m2!1sru!2s" width="600" height="300" style="border: 0" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</div>

<?php
get_footer();
