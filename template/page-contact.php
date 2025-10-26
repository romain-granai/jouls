<?php /* Template Name: Contact */ ?>
<?php get_header(); ?>
<main id="main">
    <?php get_template_part( 'template-parts/block-contact-showroom'); ?>
    <?php get_template_part( 'template-parts/block-contact-formulaire'); ?>
</main>
<?php 
    set_query_var( 'footerClass', 'grey' );
    get_footer(); 
?>