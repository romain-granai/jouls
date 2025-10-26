<?php /* Template Name: Client */ ?>
<?php get_header(); ?>
<header class="header header--full">
    <?php 
        $headerImg = get_field('header_image');

        if($headerImg):
    ?>
    <div class="header__img" style="background-image: url(<?php echo $headerImg['url'] ?>);">
        <img src="<?php echo $headerImg['url'] ?>" alt="<?php echo $headerImg['alt'] ?>">
    </div>
    <?php endif; ?>
    <div class="header__content">
        <div class="container">
            <div class="row">
                <div class="header__text">
                    <?php if(get_field('header_titre_superieur')): ?>
                        <span class="sup"><?php echo get_field('header_titre_superieur'); ?></span>
                    <?php endif; ?>
                    <?php if(get_field('header_titre_principal')): ?>
                        <h1><?php echo get_field('header_titre_principal'); ?></h1>
                    <?php endif; ?>
                </div>
                <?php if(get_field('header_bouton')): 
                    $bouton = get_field('header_bouton');
                    $boutonTarget = $bouton['target'] ? $bouton['target'] : '_self';
                ?>
                <div class="header__cta">
                    <a href="<?php echo $bouton['url']; ?>" class="btn btn--light" title="<?php echo $bouton['title']; ?>" target="<?php echo $boutonTarget; ?>"><?php echo $bouton['title']; ?></a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>
<main id="main">
<?php get_template_part( 'template-parts/block-client-contenu'); ?>
<?php get_template_part( 'template-parts/block-liste-de-services'); ?>
</main>

<?php get_footer(); ?>