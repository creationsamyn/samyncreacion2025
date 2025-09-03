<?php
/**
 * The front-page : ACCUEIL 
 *
 * @package WordPress
 * @subpackage samyncreation theme
 */

    get_header();
?>
    <?php get_template_part('templates_parts/apropos'); ?>
    <?php get_template_part('templates_parts/durabilite'); ?>
    <?php get_template_part('templates_parts/services'); ?>
    <?php get_template_part('templates_parts/methode'); ?>
    <?php get_template_part('templates_parts/portfolio'); ?>
    <?php get_template_part('templates_parts/designs'); ?>
    <?php get_template_part('templates_parts/contact'); ?>
 

<?php get_footer(); ?>
