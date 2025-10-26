<?php /* Template Name: Process */ ?>
<?php get_header(); ?>
<?php get_template_part( 'template-parts/block-screen-nav-process'); ?>
<div id="fullpage">
    <header class="section header--process" data-section="header">
        <div>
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
        </div>
    </header>
    <?php if( have_rows('process_blocks') ): ?>
        <?php while( have_rows('process_blocks') ): the_row(); 
            // vars
            $titre = get_sub_field('titre');
            $contenu = get_sub_field('contenu');
            $image = get_sub_field('image');
            $dataSection = str_replace(' ','-',strtolower($titre));
        ?>
        <div class="section section--process" data-section="<?php echo $dataSection; ?>">
            <div>
                <div class="process-bg">
                    <div style="background-image: url(<?php echo $image['url']; ?>);">
                        <img src="img/<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
                    </div>
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <div class="process-block">
                                <h2><?php echo $titre; ?></h2>
                                <div><?php echo $contenu; ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    <?php endif; ?>
<?php get_template_part( 'template-parts/footer-process'); ?>