<?php get_header(); ?>


<?php
/*
 * Template Name: reservation 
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
 * @package oldshakespear
 */



?>

<main>
    <div class="wrapper">
        <div class="wrapper-inner reservation">
            <?php echo apply_shortcodes('[contact-form-7 id="542e41c" title="Reservation Form"]');
            ?>

        </div>
    </div>
</main>

<?php get_footer(); ?>