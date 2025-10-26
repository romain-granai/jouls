<?php /* Template Name: Portfolio */ ?>
<?php get_header(); ?>
<header class="header header--regular">
    <div class="container">
        <div class="row">
            <h1>
                <span class="header__sup">Portfolio</span>    
                <?php echo get_field('titre_principal'); ?>
            </h1>
        </div>
    </div>
</header>
<main id="main">
    <?php get_template_part('template-parts/block-video-carousel'); ?>
    <section class="section section--portfolio-list">
        <ul class="categories">
            <li class="active"><a href="#" title="Tous" data-filter="*">Tous</a></li>
            <?php foreach((get_categories()) as $cat): ?>
            <li><a href="#" title="<?php echo $cat->cat_name ?>" data-filter="<?php echo $cat->slug ?>"><span><?php echo $cat->cat_name ?></span></a></li>
            <?php endforeach; ?>
        </ul>
        <?php 
            // the query
            $portfolioQuery = new WP_Query(array('post_type'=>'portfolio', 'posts_per_page'=>-1)); 
        ?>
        <?php if ( $portfolioQuery->have_posts() ) : ?>
        <div class="portfolio">
            <ul class="portfolio__list">
            <?php while ( $portfolioQuery->have_posts() ) : $portfolioQuery->the_post();
                $image = get_field('photo_principale');
                $imageUrl = $image['url'];
                $imageAlt = $image['alt'];
                $catList = "";
                foreach((get_the_category()) as $category) { 
                    //echo $category->cat_name . ' ';
                    $catList.= $category->slug . ' ';
                };

            ?>
                <li class="portfolio__item  <?php echo $catList; ?>">
                    <div>
                        <a href="<?php the_permalink(); ?>" title="<?php the_title(); ?>"></a>
                        <div class="portfolio__title">
                            <div>
                                <!-- <span>cool</span> -->
                                <h4><?php the_title(); ?></h4>
                            </div>
                        </div>
                        <div class="portfolio__img">
                            <div class="img"style="background-image: url(<?php echo $imageUrl; ?>);">
                                <img src="<?php echo $imageUrl; ?>" alt="<?php echo $imageAlt; ?>">
                            </div>
                        </div>
                    </div>
                </li>
            <?php endwhile; ?>
            </ul>
        </div>
        <?php endif; ?>
    </section>
</main>
<?php 
    set_query_var( 'footerClass', 'grey' );
    get_footer(); 
?>