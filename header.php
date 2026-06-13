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

<!-- LOADER -->
<div id="loader">
  <div class="ld-logo"><span class="sc">✂</span><span>LamuRe</span></div>
  <div class="ld-bar-bg"><div class="ld-bar"></div></div>
</div>

<!-- CURSOR -->
<div id="cur"></div>
<div id="curR"></div>

<!-- PROGRESS BAR -->
<div id="prog"></div>

<!-- PICKUP BAR> pickup_text -->
<?php
// カスタマイザーで設定したPickupテキストを取得（functions.php のヘルパー関数を使用）
$pickup_text = lamure_get_pickup_text();
$pickup_url  = lamure_get_pickup_url();
?>
<?php if ( $pickup_text ) : ?>
<div class="pickup" id="pickup">
  <div class="pickup-in">
    <span class="pickup-tag">Pick up</span>
    <?php if ( $pickup_url ) : ?>
      <a href="<?php echo esc_url( $pickup_url ); ?>" class="pickup-text">
        <?php echo esc_html( $pickup_text ); ?>
      </a>
    <?php else : ?>
      <span class="pickup-text"><?php echo esc_html( $pickup_text ); ?></span>
    <?php endif; ?>
    <span class="pickup-close" id="pickupClose">×</span>
  </div>
</div>
<?php endif; ?>

<!-- ======================================================
     HEADER / GLOBAL NAVIGATION
     ====================================================== -->
<header id="hdr" class="<?php echo is_front_page() ? '' : 'hdr-page'; ?>">
  <div class="hdr-in">

    <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
      <span class="sc">✂</span><span class="t">LamuRe</span>
    </a>

    <nav aria-label="グローバルナビゲーション">
      <ul class="nav-list">
        <?php
        /*
         * TOPページではアンカーリンク、他ページからはフルURLで遷移する。
         * is_front_page() を使って出し分け。
         */
        $base = is_front_page() ? '' : esc_url(home_url('/'));
        ?>
        <li>
          <a href="<?php echo $base; ?>#purpose"
             class="nav-a <?php echo is_page('philosophy') ? 'active' : ''; ?>">
            Philosophy
          </a>
        </li>
        <li>
          <a href="<?php echo $base; ?>#service"
             class="nav-a <?php echo is_page('service') ? 'active' : ''; ?>">
            Service
          </a>
        </li>
        <li>
          <a href="<?php echo $base; ?>#brand"
             class="nav-a <?php echo is_page('brand') ? 'active' : ''; ?>">
            Brand
          </a>
        </li>
        <li>
          <a href="<?php echo esc_url(home_url('/owner')); ?>"
             class="nav-a <?php echo is_page('owner') ? 'active' : ''; ?>">
            Store Support
          </a>
        </li>
        <li>
          <a href="<?php echo esc_url(home_url('/news')); ?>"
             class="nav-a <?php echo (is_post_type_archive('news') || is_singular('news')) ? 'active' : ''; ?>">
            News
          </a>
        </li>
      </ul>
    </nav>

    <div style="display:flex;align-items:center;gap:14px;">
      <div class="lang">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="on">JP</a>
        <?php /* WPML使用時: <a href="<?php echo esc_url(icl_get_home_url()); ?>">EN</a> */ ?>
        <a href="#">EN</a>
      </div>
      <a href="<?php echo esc_url(home_url('/contact')); ?>" class="hcta">
        お問い合わせ
      </a>
    </div>

    <div class="hbg" id="hbg" aria-label="メニューを開く" role="button" tabindex="0">
      <span></span><span></span><span></span>
    </div>

  </div>
</header>

<!-- MOBILE DRAWER -->
<div class="drw" id="drw" aria-hidden="true">
  <ul>
    <?php $base = is_front_page() ? '' : esc_url(home_url('/')); ?>
    <li><a href="<?php echo $base; ?>#purpose"   onclick="clsDrw()">Philosophy</a></li>
    <li><a href="<?php echo $base; ?>#service"   onclick="clsDrw()">Service</a></li>
    <li><a href="<?php echo $base; ?>#brand"     onclick="clsDrw()">Brand</a></li>
    <li><a href="<?php echo esc_url(home_url('/owner')); ?>" onclick="clsDrw()">店舗運営支援</a></li>
    <li><a href="<?php echo esc_url(home_url('/news')); ?>"  onclick="clsDrw()">News</a></li>
    <li><a href="<?php echo esc_url(home_url('/contact')); ?>" onclick="clsDrw()">お問い合わせ</a></li>
  </ul>
</div>