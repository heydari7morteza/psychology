<?php

// بارگذاری استایل قالب والد و استایل چایلد
function colormag_child_enqueue_parent() {
	wp_enqueue_style( 'colormag-parent-style', get_template_directory_uri() . '/style.css' );

	wp_enqueue_style(
		'colormag-child-style',
		get_stylesheet_directory_uri() . '/style.css',
		array( 'colormag-parent-style' ),
		'1.1'
	);
}
add_action( 'wp_enqueue_scripts', 'colormag_child_enqueue_parent' );

// بارگذاری CSS و JS تست MBTI فقط در صفحه start-test
function mbti_assets() {
	if ( is_page( 'start-test' ) ) {
		wp_enqueue_style(
			'mbti-style',
			get_stylesheet_directory_uri() . '/assets/css/mbti.css',
			array(),
			'1.1'
		);

		wp_enqueue_script(
			'mbti-script',
			get_stylesheet_directory_uri() . '/assets/js/mbti.js',
			array(),
			'1.1',
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'mbti_assets' );

// شخصی‌سازی منوی اصلی: تغییر عنوان‌ها و اضافه کردن آیتم‌های جدید با آیکن
function colormag_child_customize_primary_menu( $items, $args ) {
	if ( empty( $args->theme_location ) || 'primary' !== $args->theme_location ) {
		return $items;
	}

	// جایگزینی برچسب‌های پیش‌فرض منو
	$items = str_replace( '>Sample Page<', '><span class="cm-nav-icon cm-nav-icon-home"></span>Home<', $items );
	$items = str_replace( '>Start Test<', '><span class="cm-nav-icon cm-nav-icon-mbti"></span>MBTI Test<', $items );

	// اضافه کردن آیتم ثابت "Who I Am"
	$who_i_am  = '<li class="menu-item menu-item-type-custom menu-item-object-custom cm-nav-extra cm-nav-who-i-am">';
	$who_i_am .= '<a href="' . esc_url( home_url( '/who-i-am' ) ) . '">';
	$who_i_am .= '<span class="cm-nav-icon cm-nav-icon-user"></span>Who I Am';
	$who_i_am .= '</a></li>';

	// می‌توانید بعداً آیتم‌های دیگری را با ویرایش همین بخش اضافه/تغییر دهید
	return $items . $who_i_am;
}
add_filter( 'wp_nav_menu_items', 'colormag_child_customize_primary_menu', 10, 2 );

