<!doctype html>
<html <?php language_attributes(); ?> class="no-js">
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="<?php echo get_template_directory_uri(); ?>/assets/img/favicon.ico" type="image/x-icon">
    <link rel="icon" href="<?php echo get_template_directory_uri(); ?>/assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/css/main.min.css">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/css/more.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/modernizr/2.8.3/modernizr.min.js"></script>
    <?php wp_head(); ?>
</head>
<?php 
    $textColor = get_field('txt-color', 'option') ? get_field('txt-color', 'option') : '#003944';
    $bgColor = get_field('bg-color', 'option') ? get_field('bg-color', 'option') : '#003944'; 
?>
<body <?php body_class(); ?> style="color:<?php echo $textColor; ?>; --block-bg-color: <?php echo $bgColor; ?>">
    <?php wp_body_open(); ?>
    <div class="curtain"></div>
    <?php get_template_part('template-parts/top-bar'); ?>
    <?php $nameSpace = is_front_page() ? "home" : "projects" ?>
    <div data-barba="wrapper">
        <div data-barba="container" data-barba-namespace="<?php echo $nameSpace; ?>">