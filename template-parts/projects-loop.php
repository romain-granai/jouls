
<div class="padding-gutter">
    <section class="section section--projects-list">
        <div class="projects-header">
            <h2>Projets</h2> 
            <div class="grid-switch">
                <button class="grid-switch__button grid-switch__button--active" data-grid="4" title="4"></button>
                <button class="grid-switch__button" data-grid="3" title="3"></button>
                <button class="grid-switch__button" data-grid="2" title="2">2</button>
            </div>
        </div>
        <div class="projects-filters">
            <button class="open-filter" title="Filtrer les projets">Filtrer les projets</button>
            <div class="filters-container">
                <div>
                    <div class="filter filter--materiaux" data-filter-group>
                        <button class="open-single-filter is-closed">Type</button>
                        <div>
                            <div class="filter__list">
                            <?php
                                $types = get_terms( array(
                                    'taxonomy'   => 'type', // Swap in your custom taxonomy name
                                    'hide_empty' => true, 
                                ));
                                foreach ($types as $type) :
                                    $typeName = $type->name;
                                    $lowerTypeName = strtolower($typeName);
                            ?>
                            <div class="filter__list__item">
                                <input type="checkbox" id="<?php echo $lowerTypeName ?>" name="<?php echo $lowerTypeName ?>" value=".<?php echo $lowerTypeName ?>">
                                <label for="<?php echo $lowerTypeName ?>"><?php echo $typeName ?></label>
                            </div>
                        <?php endforeach; ?>

                            </div>
                        </div>
                    </div>
                    <div class="filter filter--objects" data-filter-group>
                        <button class="open-single-filter is-closed">Categorie</button>
                        <div>
                            <div class="filter__list">
                            <?php
                                $categories = get_terms( array(
                                    'taxonomy'   => 'categorie', // Swap in your custom taxonomy name
                                    'hide_empty' => true, 
                                ));
                                foreach ($categories as $cat) :
                                    $catName = $cat->name;
                                    $lowerCatName = strtolower($catName);
                            ?>
                                <div class="filter__list__item">
                                    <input type="checkbox" id="<?php echo $lowerCatName ?>" name="<?php echo $lowerCatName ?>" value=".<?php echo $lowerCatName ?>">
                                    <label for="<?php echo $lowerCatName ?>"><?php echo $catName ?></label>
                                </div>
                            <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <div class="filter filter--ordre">
                        <button class="open-single-filter is-closed">Ordre</button>
                        <div>
                            <div class="filter__list">
                                <div class="filter__list__item">
                                    <input type="radio" id="no" name="order" value="no" data-sort="default" checked>
                                    <label for="no">Ordre original</label>
                                </div>
                                <div class="filter__list__item">
                                    <input type="radio" id="price-asc" name="order" value="price-asc" data-sort="price:asc">
                                    <label for="price-asc">Prix petit - grand</label>
                                </div>
                                <div class="filter__list__item">
                                    <input type="radio" id="price-desc" name="order" value="price-desc" data-sort="price:desc">
                                    <label for="price-desc">Prix grand - petit</label>
                                </div>
                                <div class="filter__list__item">
                                    <input type="radio" id="year-asc" name="order" value="year-asc" data-sort="year:asc">
                                    <label for="year-asc">Annee ASC</label>
                                </div>
                                <div class="filter__list__item">
                                    <input type="radio" id="year-desc" name="order" value="year-desc" data-sort="year:desc">
                                    <label for="year-desc">Annee DESC</label>
                                </div>
                                <!-- <div class="filter__list__item">
                                    <input type="radio" id="dispo-desc" name="order" value="dispo-desc" data-sort="dispo:asc">
                                    <label for="dispo-desc">Disponible</label>
                                </div> -->
                            </div>
                        </div>
                    </div>
                    <div class="filter filter--disponibilite" data-filter-group>
                        <button class="open-single-filter is-closed">Disponible</button>
                        <div>
                            <div class="filter__list">
                                <div class="filter__list__item">
                                    <!-- <input type="radio" id="dispo-desc" name="dispo" value="dispo-desc" data-sort="dispo:asc"> -->
                                    <input type="checkbox" id="available" name="available" value=".available">
                                    <label for="available">Disponible</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="projects-list">
        <?php 
            $args = array(
                'post_type' => 'projets',
                'posts_per_page' => -1
            ); 

            $projects_query = new WP_Query($args);

            if($projects_query->have_posts()):
            //$titles = array();
        ?>
            <ul class="list-grid list-grid--4">
                <?php while($projects_query->have_posts()) : $projects_query->the_post(); 
                    // Var
                    $theID = get_the_ID();
                    $image = get_field('image_principale');
                    $imageUrl = $image['url'];
                    $imageSmaller = $image['sizes']['large'];
                    $imageAlt = $image['alt'];
                    $price = get_field('prix') ? get_field('prix') : 0;
                    $year = get_field('annee') ? get_field('annee') : 0;
                    $types = get_the_terms($theID, 'type');
                    $categories = get_the_terms($theID, 'categorie');
                    $dispo = get_field('disponibilite') == 'non' ? 'sold-out' : 'available';
                    $orderDispo = get_field('disponibilite') == 'non' ? '0' : '1';
                ?>
                <li class="list-grid__item <?php echo $dispo; ?> 
                    <?php foreach( $types as $type ) {
                        echo strtolower($type->name) . ' ';
                    } ?>
                    <?php foreach( $categories as $cat ) {
                        echo strtolower($cat->name) . ' ';
                    } ?>
                    "
                    data-dispo="<?php echo $dispo; ?>" data-price="<?php echo $price; ?>" data-year="<?php echo $year; ?>" 
                    data-order-dispo="<?php echo $orderDispo; ?>" 
                    data-index="<?php echo $projects_query->current_post; ?>">
                    <div>
                        <a href="<?php the_permalink(); ?>" class="item__link" title="<?php the_title(); ?>"><h3 class="item__title"><?php the_title(); ?></h3></a>
                        <div class="item__img" style="background-image: url(<?php echo esc_url($imageSmaller); ?>);">
                            <img src="<?php echo esc_url($imageSmaller); ?>" alt="<?php echo $imageAlt; ?>">
                        </div>
                        <?php if( get_field('affiche_prix') ) : ?>
                            <div class="item__price"><?php echo $price; ?> €</div>
                        <?php endif; ?>
                    </div>
                </li>
                <?php endwhile; ?>
            </ul>
        </div>
        <ul class=title-list>
            <?php while($projects_query->have_posts()) : $projects_query->the_post();?>
                <li class="title-list__item" data-related-item="<?php echo $projects_query->current_post; ?>"><?php the_title(); ?></li>
            <?php endwhile; ?>
        </ul>
        <?php endif; wp_reset_postdata(); ?>
    </section>
</div>