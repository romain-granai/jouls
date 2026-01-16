<?php get_header(); ?>
<?php get_template_part('template-parts/project-header'); ?>
<main id="main">
<?php 
    $ctaBgColor = get_field('cta_bg-color') ? get_field('cta_bg-color') : '#003944';
    $ctaLink = get_field('cta_url');
    $ctaUrl = $ctaLink ? $ctaLink['url'] : 'mailto:atelierjouls@gmail.com';
    $ctaButtonText = $ctaLink ? $ctaLink['title'] : 'Ici';
    $ctaTarget = $ctaLink['target'] ? $ctaLink['target'] : '_self';
    $images = get_field('gallerie_photo');
if( $images ): ?>
<section class="section section--project-gallery">
  <div class="swiper project-gallery">
    <div class="swiper-wrapper">
      <?php foreach ( $images as $image ) :
        $imageSmaller = $image['sizes']['large'];
      ?>
        <div class="swiper-slide">
          <img src="<?php echo esc_url( $imageSmaller ); ?>" alt="<?php echo esc_attr( $image['alt'] ); ?>">
        </div>
      <?php endforeach; ?>
      <?php foreach ( $images as $image ) :
        $imageSmaller = $image['sizes']['large'];
      ?>
        <div class="swiper-slide">
          <img src="<?php echo esc_url( $imageSmaller ); ?>" alt="<?php echo esc_attr( $image['alt'] ); ?>">
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Optional Navigation -->
    <div class="swiper-button-prev"></div>
    <div class="swiper-button-next"></div>

    <!-- Optional Pagination -->
    <div class="swiper-pagination"></div>
  </div>
</section>
<?php endif; ?>
<section class="section section-project-description">
    <div class="description-wrapper">
        <div class="description__content"><?php the_content(); ?></div>
        <?php if( have_rows('details') ): 
            $singleClass = count( get_field('details') ) < 2 ? 'description__details--single': '';    
        ?>
        <div class="description__details <?php echo $singleClass;?>">
        <?php while( have_rows('details') ): the_row(); ?>
            <div>
                <span class="description__title"><?php echo get_sub_field('titre'); ?></span>
                <?php echo get_sub_field('contenu'); ?>
            </div>
        <?php endwhile; ?>
        </div>
        <?php endif; ?>
    </div>
    
</section>
<section class="section section-big-cta" style="background-color: <?php echo $ctaBgColor; ?>;">
    <div>
        <p><?php echo get_field('cta_message'); ?></p>
        <a href="<?php echo $ctaUrl; ?>" class="btn" target="<?php echo $ctaTarget; ?>" title="<?php echo $ctaButtonText; ?>"><?php echo $ctaButtonText; ?></a>
    </div>
</section>
</main>
<?php get_template_part('template-parts/projects-loop'); ?>
<?php get_footer(); ?>