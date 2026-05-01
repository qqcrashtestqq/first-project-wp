<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package first-project
 */

?>

<footer class="footer">
  <div class="footer__container container">
    <div class="footer__block">
      <div class="footer__element">
        <a href="" class="footer__logo">
          <img src="/img/static/logo-footer.svg" alt="" />
        </a>

        <ul class="footer__list">
          <li class="footer__item">
            <div class="footer__item-icon">
              <svg>
                <use xlink:href="/img/sprite.svg#phone"></use>
              </svg>
            </div>
            <div class="footer__item-text">
              <a href="tel:044420480">044 242 04 80</a>
            </div>
          </li>
          <li class="footer__item">
            <div class="footer__item-icon">
              <svg>
                <use xlink:href="/img/sprite.svg#email"></use>
              </svg>
            </div>
            <div class="footer__item-text">
              <a href="mailto:office@kandia.com.ua">office@kandia.com.ua</a>
            </div>
          </li>
        </ul>
      </div>

      <ul id="menu-footer-menu-ua" class="footer__menu">
        <li
          id="menu-item-44"
          class="menu-item menu-item-type-post_type menu-item-object-page menu-item-44"
        >
          <a href="https://wp-e.dev.webnauts.pro/about-us/">Про компанію</a>
        </li>
        <li
          id="menu-item-54"
          class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-54"
        >
          <a href="#">Напрямки</a>
          <ul class="sub-menu">
            <li
              id="menu-item-47"
              class="menu-item menu-item-type-custom menu-item-object-custom menu-item-47"
            >
              <a href="#">Інтервенційна кардіологія</a>
            </li>
            <li
              id="menu-item-48"
              class="menu-item menu-item-type-custom menu-item-object-custom menu-item-48"
            >
              <a href="#">Інтервенційна нейрорадіологія</a>
            </li>
            <li
              id="menu-item-49"
              class="menu-item menu-item-type-custom menu-item-object-custom menu-item-49"
            >
              <a href="#">Проктологія</a>
            </li>
            <li
              id="menu-item-50"
              class="menu-item menu-item-type-custom menu-item-object-custom menu-item-50"
            >
              <a href="#">Лазерна хірургія</a>
            </li>
            <li
              id="menu-item-51"
              class="menu-item menu-item-type-custom menu-item-object-custom menu-item-51"
            >
              <a href="#">Малоінвазивна хірургія</a>
            </li>
            <li
              id="menu-item-52"
              class="menu-item menu-item-type-custom menu-item-object-custom menu-item-52"
            >
              <a href="#">Ренгензахист</a>
            </li>
          </ul>
        </li>
        <li
          id="menu-item-43"
          class="menu-item menu-item-type-post_type menu-item-object-page menu-item-43"
        >
          <a href="https://wp-e.dev.webnauts.pro/partners/">Партнери</a>
        </li>
        <li
          id="menu-item-41"
          class="menu-item menu-item-type-post_type menu-item-object-page menu-item-41"
        >
          <a href="https://wp-e.dev.webnauts.pro/contacts/">Контакти</a>
        </li>
        <li
          id="menu-item-40"
          class="menu-item menu-item-type-post_type menu-item-object-page menu-item-privacy-policy menu-item-40"
        >
          <a rel="privacy-policy" href="https://wp-e.dev.webnauts.pro/privacy-policy/"
            >Політика конфіденційності</a
          >
        </li>
      </ul>

      <div class="footer__box">
        <button class="footer__button" data-open-modal="form">зв’язатись з нами</button>

        <button class="footer__top">
          <svg>
            <use xlink:href="/img/sprite.svg#arrowTop"></use>
          </svg>
        </button>
      </div>

      <div class="footer__text">
        <p>© 2013 — 2025 KANDIA. ALL RIGHTS RESERVED</p>
      </div>
    </div>
  </div>
</footer>



</div>

<?php wp_footer(); ?>

</body>
</html>
