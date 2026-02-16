<?php
/*
Template Name: Start Test
*/
if (!defined('ABSPATH')) exit;
get_header();
?>

<!-- منوی استاندارد وردپرس -->
<div class="mbti-menu">
    <?php
    wp_nav_menu(array(
        'theme_location' => 'primary', // منوی اصلی قالب
        'container' => 'nav',
        'container_class' => 'mbti-nav',
        'menu_class' => 'mbti-menu-list'
    ));
    ?>
</div>

<div class="mbti-wrapper">
    <div class="progress-container">
        <div class="progress-bar" id="progressBar"></div>
    </div>
    <div id="mbtiApp"></div>
</div>

<?php get_footer(); ?>
