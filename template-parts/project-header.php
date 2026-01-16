<header class="header header--project">
    <h1><?php the_title(); ?></h1>
    <?php
        $post_id = get_the_ID();
        $types = get_the_terms(get_the_ID(), 'type');
        $categories = get_the_terms(get_the_ID(), 'categorie');
        $year = get_field('annee');
        $showPrice = get_field('affiche_prix');
        $price = get_field('prix');
    ?>
    <div class="project-details">
        <ul class="project-details__list">
            <?php if (!empty($types) && !is_wp_error($types)): ?>
            <li class="one-detail">
                <h2>Type</h2>
                <ul>
                    <?php foreach ($types as $type): ?>
                        <li><?php echo esc_html($type->name); ?></li>
                    <?php endforeach; ?>
                </ul>
            </li>
            <?php endif; ?>
            <?php if (!empty($categories) && !is_wp_error($categories)): ?>
            <li class="one-detail">
                <h2>Type</h2>
                <ul>
                    <?php foreach ($categories as $categorie): ?>
                        <li><?php echo esc_html($categorie->name); ?></li>
                    <?php endforeach; ?>
                </ul>
            </li>
            <?php endif; ?>
            <?php if($year):?>
            <li class="one-detail">
                <h2>Année</h2>
                <ul>
                    <li><?php echo $year; ?></li>
                </ul>
            </li>
            <?php endif; ?>
            <?php if($showPrice && $price): ?>
            <li class="one-detail one-detail--price">
                <h2>Prix</h2>
                <ul>
                    <li><?php echo $price; ?></li>
                </ul>
            </li>
            <?php endif; ?>
        </ul>
    </div>
</header>