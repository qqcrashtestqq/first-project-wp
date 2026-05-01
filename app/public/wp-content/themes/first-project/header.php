<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package first-project
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'first-project' ); ?></a>
<header class="header @activeClass">
  <div class="header__container container">
    <a href="/" class="header__logo">
      <img src="/img/static/logo.svg" alt="logo comapy" />
      <img src="/img/static/logo-alternative.svg" alt="" />
    </a>
    <nav class="header__nav">
      <ul id="menu-main-menu-ua" class="header__list">
        <li
          id="menu-item-22"
          class="menu-item menu-item-type-post_type menu-item-object-page menu-item-22"
        >
          <a href="https://wp-e.dev.webnauts.pro/about-us/">Про компанію</a>
        </li>
        <li
          id="menu-item-21"
          class="menu-item menu-item-type-post_type menu-item-object-page menu-item-has-children menu-item-21"
        >
          <a href="https://wp-e.dev.webnauts.pro/directions/">Напрямки</a>
          <ul class="sub-menu">
            <li
              id="menu-item-24"
              class="menu-item menu-item-type-custom menu-item-object-custom menu-item-24"
            >
              <a href="#">Інтервенційна кардіологія</a>
            </li>
            <li
              id="menu-item-25"
              class="menu-item menu-item-type-custom menu-item-object-custom menu-item-25"
            >
              <a href="#">Інтервенційна периферія</a>
            </li>
            <li
              id="menu-item-26"
              class="menu-item menu-item-type-custom menu-item-object-custom menu-item-26"
            >
              <a href="#">Інтервенційна нейрорадіологія</a>
            </li>
            <li
              id="menu-item-27"
              class="menu-item menu-item-type-custom menu-item-object-custom menu-item-27"
            >
              <a href="#">Емболізація</a>
            </li>
            <li
              id="menu-item-28"
              class="menu-item menu-item-type-custom menu-item-object-custom menu-item-28"
            >
              <a href="#">Проктологія</a>
            </li>
            <li
              id="menu-item-29"
              class="menu-item menu-item-type-custom menu-item-object-custom menu-item-29"
            >
              <a href="#">Лазерна хірургія</a>
            </li>
            <li
              id="menu-item-30"
              class="menu-item menu-item-type-custom menu-item-object-custom menu-item-30"
            >
              <a href="#">Малоінвазивна хірургія</a>
            </li>
            <li
              id="menu-item-31"
              class="menu-item menu-item-type-custom menu-item-object-custom menu-item-31"
            >
              <a href="#">Ренгензахист</a>
            </li>
          </ul>
        </li>
        <li
          id="menu-item-20"
          class="menu-item menu-item-type-post_type menu-item-object-page menu-item-20"
        >
          <a href="https://wp-e.dev.webnauts.pro/partners/">Партнери</a>
        </li>
        <li
          id="menu-item-19"
          class="menu-item menu-item-type-post_type menu-item-object-page menu-item-19"
        >
          <a href="https://wp-e.dev.webnauts.pro/contacts/">Контакти</a>
        </li>
      </ul>
    </nav>
    <div class="header__langs">
      <ul class="lang-dropdown">
        <li class="current"><a href="https://wp-e.dev.webnauts.pro/sample-page/">UA</a></li>
        <li class=""><a href="https://wp-e.dev.webnauts.pro/en/home/">EN</a></li>
      </ul>
    </div>
    <button class="header__burger">
      <span class="header__burger-span"></span>
      <span class="header__burger-span"></span>
      <span class="header__burger-span"></span>
    </button>
  </div>
</header>

	
