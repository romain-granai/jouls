<?php get_header(); ?>
<?php get_template_part('template-parts/page-header'); ?>
<main id="main">
<div class="text-content">
<?php while( have_rows('components') ): the_row(); ?>
    <!-- TEXT -->
        <?php if( get_row_layout() == 'text' ): 
            $title = get_sub_field('title');
            $classComponentSize = get_sub_field('component_size') ? ' component--'.get_sub_field('component_size') : '';
            $classHideTitle = get_sub_field('hide_title') ? ' component__title--hidden' : '';
            $content = get_sub_field('text');
        ?>
            <div class="component component--text <?php echo $classComponentSize; ?>" data-barba-prevent="all">
                <h2 class="component__title<?php echo $classHideTitle; ?>"><?php echo $title; ?></h2>
                <div class="component__content"><?php echo $content; ?></div>
            </div>
    <!-- LIST -->
        <?php elseif( get_row_layout() == 'list' ): 
            $title = get_sub_field('title');
            $classComponentSize = get_sub_field('component_size') ? ' component--'.get_sub_field('component_size') : '';
            $classHideTitle = get_sub_field('hide_title') ? ' component__title--hidden' : '';
            $listType = get_sub_field('list_type') ? ' component--list--'.get_sub_field('list_type') : '';
        ?>
            <div class="component component--list <?php echo $classComponentSize; echo $listType ?>"  data-barba-prevent="all">
                <h2 class="component__title<?php echo $classHideTitle; ?>"><?php echo $title; ?></h2>
                <div class="component__content">
                <?php if( have_rows('the_list') ): ?>
                    <ul>
                    <?php while( have_rows('the_list') ): the_row(); 
                        $label = get_sub_field('label');
                        $image = get_sub_field('image');
                        $imgUrl = $image['sizes'][ 'large' ];
                        $link = get_sub_field('link');
                        $linkTarget = $link['target'] ? $link['target'] : '_self';
                    ?>
                        <li><a href="<?php echo $link['url']; ?>"  target="<?php echo esc_attr( $linkTarget ); ?> title="<?php echo $link['title']; ?>" data-img="<?php echo $imgUrl; ?>"><?php echo $label; ?></a></li>
                    <?php endwhile; ?>
                    </ul>
                <?php endif; ?>
                </div>
            </div>
    <!-- IMAGE -->
        <?php elseif( get_row_layout() == 'image' ): 
            $image = get_sub_field('image');
            $imgUrl = $image['sizes'][ 'large' ];
            $imgAlt = $image['alt'];
            $imgSize = get_sub_field('image_size') ? ' component--img--'.get_sub_field('image_size'): '';
            $imgAlignment = get_sub_field('image_layout') ? ' component--img--'.get_sub_field('image_layout'): '';
        ?>
            <div class="component component--img <?php echo $imgSize; echo $imgAlignment; ?>">
                <img src="<?php echo $imgUrl; ?>" alt="<?php echo $imgAlt; ?>">
            </div>
    <!-- DROPDOWN -->
        <?php elseif( get_row_layout() == 'dropdown' ): 
            $title = get_sub_field('title');
            $classComponentSize = get_sub_field('component_size') ? ' component--'.get_sub_field('component_size') : '';
            $classHideTitle = get_sub_field('hide_title') ? ' component__title--hidden' : '';
        ?>
            <div class="component component--dropdown <?php echo $classComponentSize; ?>" data-barba-prevent="all">
                <h2 class="component__title<?php echo $classHideTitle; ?>"><?php echo $title; ?></h2>
                <?php if( have_rows('dropdown_list') ): ?>
                    <div class="component__content">
                    <?php while( have_rows('dropdown_list') ): the_row(); 
                            $label = get_sub_field('title');
                            $content = get_sub_field('content');
                        ?>
                        <div class="dropdown">
                            <button class="dropdown__button dropdown__button--close"><h3><?php echo $label; ?></h3><span></span></button>
                            <div class="dropdown__content">
                                <div><?php echo $content; ?></div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                    </div>
                <?php endif; ?>
            </div>
    <!-- TEXT AND IMAGE -->
        <?php elseif( get_row_layout() == 'text_and_image' ): 
            $title = get_sub_field('title');
            $classComponentSize = get_sub_field('component_size') ? ' component--'.get_sub_field('component_size') : '';
            $classHideTitle = get_sub_field('hide_title') ? ' component__title--hidden' : '';
            $content = get_sub_field('text');
            $image = get_sub_field('image');
            $imgUrl = $image['sizes'][ 'large' ];
            $imgAlt = $image['alt'];
            $alignmentClass = get_sub_field('alignment') ? ' component--text-img--'.get_sub_field('alignment'): '';
        ?>
            <div class="component component--text-img <?php echo $classComponentSize; echo $alignmentClass; ?>"  data-barba-prevent="all">
                <h2 class="component__title<?php echo $classHideTitle; ?>"><?php echo $title; ?></h2>
                <div class="component__content">
                    <div><?php echo $content; ?></div>
                    <div>
                        <img src="<?php echo $imgUrl ?>" alt="<?php echo $imgAlt ?>">
                    </div>
                </div>
            </div>
    <!-- CV -->
        <?php elseif( get_row_layout() == 'cv' ): 
            $title = get_sub_field('title');
            $classComponentSize = get_sub_field('component_size') ? ' component--'.get_sub_field('component_size') : '';
            $classHideTitle = get_sub_field('hide_title') ? ' component__title--hidden' : '';
        ?>
            <div class="component component--cv <?php echo $classComponentSize; ?> component--cv--center" data-barba-prevent="all">
                <h2 class="component__title<?php echo $classHideTitle; ?>"><?php echo $title; ?></h2>
                <div class="component__content">
                <?php if( have_rows('cv_item') ): ?>
                    <ul>
                    <?php while( have_rows('cv_item') ): the_row();
                        $content = get_sub_field('content');
                    ?>
                        <li class="cv-item">
                            <!-- <h3 class="cv-item__title">Education</h3>
                            <p>2010 BFA, Otis College of Art and Design, Los Angeles</p> -->
                            <?php echo $content; ?>
                        </li>
                    <?php endwhile; ?>
                    </ul>
                    <?php endif; ?>
                </div>
            </div>
    <!-- CONTACT -->
        <?php elseif( get_row_layout() == 'contact' ): 
            $title = get_sub_field('title');
            $classHideTitle = get_sub_field('hide_title') ? ' component__title--hidden' : '';
        ?>
            <div class="component component--sm component--contact component--contact--multiple">
                <h2 class="component__title<?php echo $classHideTitle; ?>"><?php echo $title; ?></h2>
                <?php if( have_rows('contact_list') ): ?>
                <div class="component__content">
                <?php while( have_rows('contact_list') ): the_row(); 
                            $label = get_sub_field('title');
                            $content = get_sub_field('content');
                        ?>
                    <div class="contact-item">
                        <h3 class="contact-item__title"><?php echo $label; ?></h3>
                        <div>
                            <?php echo $content; ?>
                        </div>
                    </div>
                <?php endwhile; ?>

                </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    <?php endwhile; ?>
    </div>
</main>
<?php get_footer(); ?>