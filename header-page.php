<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php wp_title('|', true, 'right'); ?><?php bloginfo('name'); ?></title>
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- CURSOR -->
<div id="cur"></div>
<div id="curR"></div>

<!-- PROGRESS BAR -->
<div id="prog"></div>

<!-- ======================================================
     HEADER / NAV — 全ページ共通
     ====================================================== -->
<header id="hdr" class="hdr-page">
  <div class="hdr-in">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
      <span class="sc">✂</span><span class="t">LamuRe</span>
    </a>
    <nav>
      <ul class="nav-list">
        <li><a href="<?php echo esc_url(home_url('/philosophy')); ?>" class="nav-a <?php if(is_page('philosophy')) echo 'active'; ?>">Philosophy</a></li>
        <li><a href="<?php echo esc_url(home_url('/service')); ?>"    class="nav-a <?php if(is_page('service'))    echo 'active'; ?>">Service</a></li>
        <li><a href="<?php echo esc_url(home_url('/brand')); ?>"      class="nav-a <?php if(is_page('brand'))      echo 'active'; ?>">Brand</a></li>
        <li><a href="<?php echo esc_url(home_url('/owner')); ?>"      class="nav-a <?php if(is_page('owner'))      echo 'active'; ?>">Store Support</a></li>
        <li><a href="<?php echo esc_url(home_url('/news')); ?>"       class="nav-a <?php if(is_page('news') || is_category() || is_single()) echo 'active'; ?>">News</a></li>
      </ul>
    </nav>
    <div style="display:flex;align-items:center;gap:14px;">
      <div class="lang">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="on">JP</a>
        <!-- WPML使用時: <a href="<?php /* echo icl_get_home_url(); */ ?>">EN</a> -->
        <a href="#">EN</a>
      </div>
      <a href="<?php echo esc_url(home_url('/contact')); ?>" class="hcta">お問い合わせ</a>
    </div>
    <div class="hbg" id="hbg"><span></span><span></span><span></span></div>
  </div>
</header>

<!-- MOBILE DRAWER -->
<div class="drw" id="drw">
  <ul>
    <li><a href="<?php echo esc_url(home_url('/philosophy')); ?>" onclick="clsDrw()">私たちについて</a></li>
    <li><a href="<?php echo esc_url(home_url('/service')); ?>"    onclick="clsDrw()">Service</a></li>
    <li><a href="<?php echo esc_url(home_url('/brand')); ?>"      onclick="clsDrw()">Brand</a></li>
    <li><a href="<?php echo esc_url(home_url('/owner')); ?>"      onclick="clsDrw()">店舗運営支援</a></li>
    <li><a href="<?php echo esc_url(home_url('/news')); ?>"       onclick="clsDrw()">News</a></li>
    <li><a href="<?php echo esc_url(home_url('/contact')); ?>"    onclick="clsDrw()">お問い合わせ</a></li>
  </ul>
</div>

<!-- ======================================================
     PAGE HERO — 個別ページ用ヘッダービジュアル
     各ページで define('PAGE_HERO_LABEL', ...) などを定義して呼び出す
     または page-*.php 内で直接記述
     ====================================================== -->