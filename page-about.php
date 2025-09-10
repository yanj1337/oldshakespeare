<?php get_header(); ?>


<?php
/*
 * Template Name: about 
 *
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



?>


<main>
    <div class="wrapper">
        <div class="wrapper-inner">
            <div class="content about">
                <div><img id="interier1" src="<?php echo get_template_directory_uri(); ?>/img/DSC_1215.JPG" alt="" />
                </div>
                <div>We invite you to visit an unforgettable restaurant with a pleasant
                    atmosphere in English style</div>
            </div>

            <div class="content about">
                <div><img id="interier2" src="<?php echo get_template_directory_uri(); ?>/img/DSC_1217.JPG" alt="" />
                </div>
                <div>With very interesting antiques and pleasant music, here you can
                    relax and enjoy the dishes prepared by our team</div>
            </div>

            <div class="content about">
                <div><img id="bar-img" src="<?php echo get_template_directory_uri(); ?>/img/DSC_1226.JPG" alt="" />
                </div>
                <div>We have an amazing bar, you can comfortably sit in the evening in
                    the pleasant company of a bartender</div>
            </div>

            <div class="content about">
                <div><img id="food-img" src="<?php echo get_template_directory_uri(); ?>/img/ourfood.jpg" alt="" />
                </div>
                <div>We prepare delicious and professional food of high quality. we
                    invite you to try and make sure of it!</div>
            </div>

        </div>
    </div>
</main>

<?php get_footer(); ?>