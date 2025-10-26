<?php

// Enregistrement d'un type de contenu supplémentaire
function atelierjouls_custom_post_types_projets() {

	$labels = array(
		'name'              => 'Projets',
		'singular_name'     => 'Projet',
		'add_new_item'      => 'Ajouter un projet',
		'menu_name'			=> 'Projets'
	);

	$args = array(
		'public' => true,
		'labels'  => $labels,
		'rewrite' => array(
			'slug' => 'projets',
			'with_front' => false
		),
		'menu_icon' => 'dashicons-edit-large',
		'supports' => array('title', 'editor')
	);

	// Ajout du CPT
	register_post_type( 'projets', $args );
}

function atelierjouls_custom_taxonomies_projets(){
	register_taxonomy(
		'type',
		'projets',
		array(
		  'label' => 'Types',
		  'labels' => array(
		  'name' => 'Types',
		  'singular_name' => 'Type',
		  'all_items' => 'Tous les types',
		  'edit_item' => 'Éditer le type',
		  'view_item' => 'Voir le type',
		  'update_item' => 'Mettre à jour le type',
		  'add_new_item' => 'Ajouter un type',
		  'new_item_name' => 'Nouveau type',
		  'search_items' => 'Rechercher parmi les types',
		  'popular_items' => 'Types les plus utilisés'
		),
		'hierarchical' => true
		)
	  );
	  register_taxonomy(
		'categorie',
		'projets',
		array(
		  'label' => 'Categories',
		  'labels' => array(
		  'name' => 'Categories',
		  'singular_name' => 'Categorie',
		  'all_items' => 'Toutes les categories',
		  'edit_item' => 'Éditer la categorie',
		  'view_item' => 'Voir la categorie',
		  'update_item' => 'Mettre à jour la categorie',
		  'add_new_item' => 'Ajouter une categorie',
		  'new_item_name' => 'Nouvelle categorie',
		  'search_items' => 'Rechercher parmi les categories',
		  'popular_items' => 'Categories les plus utilisées'
		),
		'hierarchical' => true
		)
	  );
	  register_taxonomy_for_object_type( 'type', 'projets' );
	  register_taxonomy_for_object_type( 'categorie', 'projets' );
}

add_action( 'init', 'atelierjouls_custom_post_types_projets' );
add_action( 'init', 'atelierjouls_custom_taxonomies_projets' );



?>