<?php /* Template Name: Interface */ ?>
<?php get_header(); ?>
<header class="header header--regular">
    <div class="container">
        <div class="row">
            <h1>
                <span class="header__sup">Interface</span>    
                <?php echo get_field('titre_principal'); ?>
            </h1>
        </div>
    </div>
</header>
<main id="main">
    <?php get_template_part( 'template-parts/block-interface-sup'); ?>
    <?php get_template_part( 'template-parts/block-interface-sub'); ?>
    <?php get_template_part( 'template-parts/block-video'); ?>
</main>
<?php 
    set_query_var( 'footerClass', 'grey' );
    get_footer(); 
?>