<?php
/**
 * page-contact.php
 * Template Name: お問い合わせ
 *
 * 使用プラグイン: Contact Form 7
 **/
 
// ★ここにCF7のショートコードを貼り付ける
$cf7_shortcode = '[contact-form-7 id="3f391d3" title="お問い合わせ"]';

get_header();
?>

<!-- BREADCRUMB -->
<nav class="breadcrumb">
  <div class="breadcrumb-in">
    <a href="<?php echo esc_url( home_url('/') ); ?>">TOP</a>
    <span class="sep">/</span>
    <span class="cur">お問い合わせ</span>
  </div>
</nav>

<!-- PAGE HERO -->
<div class="pg-hero">
  <canvas class="pg-hero-canvas" id="pgHeroCanvas"></canvas>
  <div class="pg-hero-grid"></div>
  <div class="pg-hero-inner">
    <p class="pg-hero-label" data-r="up">Contact</p>
    <h1 class="pg-hero-title" data-r="up" data-d="1">お問い合わせ</h1>
    <p class="pg-hero-en" data-r="up" data-d="2">Feel free to contact us anytime.</p>
  </div>
</div>

<!-- CONTACT MAIN -->
<section class="contact-wrap">
  <div class="contact-inner">

    <!-- 左カラム: 説明 -->
    <div class="contact-info" data-r="left">
      <p class="lbl">Get in Touch</p>
      <h2 class="contact-title">お気軽に<br><em>ご相談ください</em></h2>
      <p class="contact-body">
        サービスに関するご質問、出店・オーナー募集のご相談、
        採用・取材に関するお問い合わせなど、
        どんなことでもお気軽にご連絡ください。<br><br>
        通常2〜3営業日以内にご返信いたします。
      </p>

      <!-- 問い合わせ種別カード -->
      <div class="contact-types">
        <div class="ct-item">
          <div class="ct-icon">💇</div>
          <div>
            <p class="ct-title">サービスについて</p>
            <p class="ct-desc">各サロン・プロダクトへのご質問</p>
          </div>
        </div>
        <div class="ct-item">
          <div class="ct-icon">🏪</div>
          <div>
            <p class="ct-title">出店・オーナー募集</p>
            <p class="ct-desc">店舗運営支援・REMENTE加盟のご相談</p>
          </div>
        </div>
        <div class="ct-item">
          <div class="ct-icon">👥</div>
          <div>
            <p class="ct-title">採用について</p>
            <p class="ct-desc">求人・エントリーに関するご質問</p>
          </div>
        </div>
        <div class="ct-item">
          <div class="ct-icon">📷</div>
          <div>
            <p class="ct-title">メディア・取材</p>
            <p class="ct-desc">報道・掲載・コラボレーションのご依頼</p>
          </div>
        </div>
      </div>
    </div>

    <!-- 右カラム: フォーム -->
    <div class="contact-form-wrap" data-r="right">
      <div class="contact-form-card">
        <p class="form-card-label">Contact Form</p>
        <?php echo do_shortcode( $cf7_shortcode ); ?>
      </div>
    </div>

  </div>
</section>

<?php get_footer(); ?>