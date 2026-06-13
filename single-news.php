<?php
/**
 * single-news.php
 * カスタム投稿タイプ「news」の個別記事テンプレート
 * CSS → lamure.css / JS → lamure.js に格納済み
 */

// カテゴリー色マッピング
$cat_colors = [
  "brand" => ["bg" => "#eef1fa", "color" => "#2c4f9e"],
  "sumigurt" => ["bg" => "#edf8f2", "color" => "#3daa72"],
  "elfin" => ["bg" => "#edf8fd", "color" => "#2499c8"],
  "recruit" => ["bg" => "#f2eefc", "color" => "#7c5cbf"],
  "beyond" => ["bg" => "#f2eefc", "color" => "#7c5cbf"],
  "store" => ["bg" => "#fdf0ef", "color" => "#d93025"],
];

get_header();
?>

<!-- BREADCRUMB -->
<nav class="breadcrumb">
  <div class="breadcrumb-in">
    <a href="<?php echo esc_url(home_url("/")); ?>">TOP</a>
    <span class="sep">/</span>
    <a href="<?php echo esc_url(home_url("/news")); ?>">ニュース一覧</a>
    <span class="sep">/</span>
    <span class="cur"><?php the_title(); ?></span>
  </div>
</nav>

<!-- ARTICLE -->
<main class="news-single">
  <div class="news-single-inner">

    <?php if (have_posts()):
      while (have_posts()):
        the_post(); ?>

    <article class="ns-article">

      <!-- ヘッダー -->
      <header class="ns-header">
        <div class="ns-meta">
          <span class="ns-date"><?php echo get_the_date("Y.m.d"); ?></span>
          <?php
          $terms = get_the_terms(get_the_ID(), "news_cat");
          if ($terms && !is_wp_error($terms)):
            foreach ($terms as $term):

              $slug = $term->slug;
              $color = $cat_colors[$slug] ?? [
                "bg" => "#f5f7ff",
                "color" => "#8f96b0",
              ];
              ?>
            <span class="ns-cat"
              style="background:<?php echo esc_attr(
                $color["bg"],
              ); ?>;color:<?php echo esc_attr($color["color"]); ?>;">
              <?php echo esc_html($term->name); ?>
            </span>
          <?php
            endforeach;
          endif;
          ?>
        </div>

        <h1 class="ns-title"><?php the_title(); ?></h1>

        <?php if (has_post_thumbnail()): ?>
        <div class="ns-thumbnail-wrap">
          <?php the_post_thumbnail("large"); ?>
        </div>
        <?php endif; ?>
      </header>

      <!-- 本文 -->
      <div class="ns-body">
        <?php the_content(); ?>
      </div>

      <!-- シェアボタン -->
      <div class="ns-share">
        <span class="ns-share-label">Share</span>
        <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(
          get_permalink(),
        ); ?>&text=<?php echo urlencode(get_the_title()); ?>"
           target="_blank" rel="noopener" class="share-btn tw">X / Twitter</a>
        <a href="https://social-plugins.line.me/lineit/share?url=<?php echo urlencode(
          get_permalink(),
        ); ?>"
           target="_blank" rel="noopener" class="share-btn line">LINE</a>
      </div>

    </article>

    <!-- 前後ナビ -->
    <?php
    $prev = get_previous_post(false, "", "news_cat");
    $next = get_next_post(false, "", "news_cat");
    ?>
    <?php if ($prev || $next): ?>
    <nav class="ns-nav">
      <?php if ($prev): ?>
        <a href="<?php echo get_permalink($prev); ?>" class="ns-nav-item prev">
          <p class="ns-nav-dir">前の記事</p>
          <p class="ns-nav-title"><?php echo esc_html(
            get_the_title($prev),
          ); ?></p>
        </a>
      <?php else: ?>
        <div></div>
      <?php endif; ?>

      <?php if ($next): ?>
        <a href="<?php echo get_permalink($next); ?>" class="ns-nav-item next">
          <p class="ns-nav-dir">次の記事</p>
          <p class="ns-nav-title"><?php echo esc_html(
            get_the_title($next),
          ); ?></p>
        </a>
      <?php endif; ?>
    </nav>
    <?php endif; ?>

    <?php
      endwhile;
    endif; ?>

    <!-- 一覧へ戻る -->
    <div class="ns-back">
      <a href="<?php echo esc_url(home_url("/news")); ?>">ニュース一覧へ戻る</a>
    </div>

  </div>
</main>

<script>
const ro2 = new IntersectionObserver(es => {
  es.forEach(e => { if(e.isIntersecting){e.target.classList.add('in'); ro2.unobserve(e.target);} });
}, {threshold:.1});
document.querySelectorAll('[data-r]').forEach(el => ro2.observe(el));
</script>

<?php get_footer(); ?>
