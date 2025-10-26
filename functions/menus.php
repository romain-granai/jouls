<?php

// Ajout du menu principal
	function atelierjouls_register_my_menu() {
		register_nav_menus( array(
			'primary'	=> __( 'principal', 'atelierjouls' ),
			'social'	=> __( 'social', 'atelierjouls' ),
		));
	}
	add_action( 'after_setup_theme', 'atelierjouls_register_my_menu' );
