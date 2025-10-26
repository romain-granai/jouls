<?php /* Template Name: Services */ ?>
<?php get_header(); ?>
<header class="header header--full">
    <div class="header__img" style="background-image: url(<?php echo get_field('header_image')['url']; ?>);">
        <img src="<?php echo get_field('header_image')['url']; ?>" alt="<?php echo get_field('header_image')['alt']; ?>">
    </div>
    <div class="header__content">
        <div class="container">
            <div class="row">
                <div class="header__text">
                <?php if(get_field('header_titre_superieur')): ?>
                    <span class="sup"><?php echo get_field('header_titre_superieur'); ?></span>
                <?php endif; ?>
                    <h1><?php echo get_field('header_titre_principal'); ?></h1>
                </div>
                <?php if(get_field('header_bouton')): 
                    $bouton = get_field('header_bouton');
                    $boutonUrl = $bouton['url'];
                    $boutonTitre = $bouton['title'];
                    $boutonTarget = $bouton['target'] ? $bouton['target'] : '_self';
                ?>
                <div class="header__cta">
                    <a href="<?php echo $boutonUrl; ?>" class="btn btn--light" title="<?php echo $boutonTitre; ?>" target="<?php echo $boutonTarget; ?>"><?php echo $boutonTitre; ?></a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>
<main id="main">
    <?php get_template_part( 'template-parts/block-liste-de-services-2'); ?>
    <?php get_template_part( 'template-parts/block-big-cta-services'); ?>
</main>
<?php get_footer(); ?>