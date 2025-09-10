<?php

/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package oldshakespeare
 */

?>
<footer class="footer">
	<div class="container">
		<div class="footer-wrapper">
			<div class="footer-inner">

				<h1>Openning Hourse</h1>
				<p>Wednesday - Monday: 12:00 - 24:00</p>
				<p>Tuesday: Closed
				<p>Kitchen Open: 12:00 - 22:00</p>
				</p>

			</div>

			<div class="footer-inner">
				<h1>Conctats / <a href="<?php echo esc_url(home_url('/reservation')); ?>">Reservation</a></h1>
				<p><a href="tel:+905428514499">+905428514499</a></p>
				<p><a href="mailto:oldshakespearepub@gmail.com">oldshakespearepub@gmail.com</a></p>
				<p>Also you can make reservation on this <a href="<?php echo esc_url(home_url('/reservation')); ?>">
						<p>page</p>
					</a></p>
			</div>

			<div class="footer-inner">
				<h1>Adress</h1>
				<p><a href="https://goo.gl/maps/GRi6fAPF6KPx9YLt7" target="_blank">
						<p>Turtle Bay Sitesi 99400, Esentepe, TRNC</p>
					</a></p>
			</div>
		</div>

		<div class="copyright">
			Privacy Policy / Village Bistro Bar © 2023 / All Rights Reserved
		</div>

		<div class="developer">
			Website Development By&nbsp;<a href="https://t.me/wssrmln">Yan Tech.</a>
		</div>
	</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/js/main.js"></script>


<?php wp_footer(); ?>

</body>

</html>