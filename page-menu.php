<?php get_header(); ?>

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
 * @package oldshakespear
 */

/* Template Name: menu */

?>

<?php
require_once 'data.php';
?>
<main class="menu">
    <div class="wrapper menu">

        <?php
        for ($i = 0; $i < count($main_menu_db); $i++) { ?>
            <div class="category">
                <h1><?php echo $main_menu_db[$i]['name_category'] ?></h1>
                <div class="category-inner">
                    <?php for ($j = 0; $j < count($main_menu_db[$i]['base']); $j++) { ?>
                        <?php $currCard = $main_menu_db[$i]['base'] ?>
                        <div class='card'>

                            <img class='card-img' loading="lazy" src='<?php echo get_template_directory_uri(); ?>/food/<?php echo $currCard[$j]['src'] ?>'>
                            <div class="zoom"></div>

                            <div class='card-title'><?php echo $currCard[$j]['title'] ?></div>

                            <div class='card-sub'>
                                <?php echo $currCard[$j]['desc'] ?>
                            </div>

                            <div class='card-price'>
                                ₺<?php echo $currCard[$j]['price'] ?>
                            </div>

                            <!-- <div class='btn-keeper'>
                                <a class='btn' href='#'>More detailed</a>
                            </div> -->
                        </div><?php } ?>
                </div>
            </div>
        <?php } ?>
    </div>
</main>



<?php get_footer(); ?>