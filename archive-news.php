<?php
/**
 * Template Name: ニュース一覧
 * File: page-news.php
 */
get_header();

// -------------------------------------------------------
// カテゴリーフィルター用パラメーター取得
// -------------------------------------------------------
$current_cat = isset($_GET["cat"]) ? sanitize_text_field($_GET["cat"]) : "";
$current_page = max(
  1,
  get_query_var("paged") ?: (isset($_GET["p"]) ? intval($_GET["p"]) : 1),
);
$posts_per_page = 12;

// -------------------------------------------------------
// WP_Query 組み立て
// -------------------------------------------------------
$args = [
  "post_type" => "news", // カスタム投稿の場合。通常投稿なら 'post'
  "post_status" => "publish",
  "posts_per_page" => $posts_per_page,
  "paged" => $current_page,
  "orderby" => "date",
  "order" => "DESC",
];

if ($current_cat) {
  $args["tax_query"] = [
    [
      "taxonomy" => "news_cat", // 上記タクソノミースラッグ
      "field" => "slug",
      "terms" => $current_cat,
    ],
  ];
}

$news_query = new WP_Query($args);

// -------------------------------------------------------
// カテゴリー一覧取得（フィルターUI用）
// -------------------------------------------------------
$cats = get_terms([
  "taxonomy" => "news_cat",
  "hide_empty" => true,
  "orderby" => "name",
]);
?>

<!-- PAGE HERO -->
<div class="pg-hero">
  <canvas class="pg-hero-canvas" id="pgHeroCanvas"></canvas>
  <div class="pg-hero-grid"></div>
  <div class="pg-hero-inner">
    <p class="pg-hero-label">News &amp; Topics</p>
    <h1 class="pg-hero-title">ニュース・<em>トピックス</em></h1>
    <p class="pg-hero-en">Latest News from LamuRe Group</p>
  </div>
</div>

<!-- BREADCRUMB -->
<nav class="breadcrumb">
  <div class="breadcrumb-in">
    <a href="<?php echo esc_url(home_url("/")); ?>">TOP</a>
    <span class="sep">/</span>
    <?php if ($current_cat && !is_wp_error($cats)): ?>
      <a href="<?php echo esc_url(home_url("/news")); ?>">ニュース一覧</a>
      <span class="sep">/</span>
      <span class="cur">
        <?php
        $current_cat_obj = get_term_by("slug", $current_cat, "news_cat");
        echo $current_cat_obj ? esc_html($current_cat_obj->name) : "";
        ?>
      </span>
    <?php else: ?>
      <span class="cur">ニュース一覧</span>
    <?php endif; ?>
  </div>
</nav>

<!-- ======================================================
     NEWS ARCHIVE
     ====================================================== -->
<section class="news-archive">
  <div class="news-archive-inner">

    <!-- カテゴリーフィルター -->
    <?php if (!empty($cats) && !is_wp_error($cats)): ?>
    <div class="news-filter">
      <span class="news-filter-label">Category</span>
      <a href="<?php echo esc_url(home_url("/news")); ?>"
         class="filter-btn <?php echo !$current_cat ? "active" : ""; ?>">
        すべて
      </a>
      <?php foreach ($cats as $cat): ?>
        <a href="<?php echo esc_url(
          add_query_arg("cat", $cat->slug, home_url("/news")),
        ); ?>"
           class="filter-btn <?php echo $current_cat === $cat->slug
             ? "active"
             : ""; ?>"
           style="<?php echo $current_cat === $cat->slug ? "" : ""; ?>">
          <?php echo esc_html($cat->name); ?>
        </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- 件数表示 -->
    <p class="news-count">
      全 <strong><?php echo $news_query->found_posts; ?></strong> 件
      <?php if ($news_query->max_num_pages > 1): ?>
        （<?php echo $current_page; ?> / <?php echo $news_query->max_num_pages; ?> ページ）
      <?php endif; ?>
    </p>

    <!-- ニュース一覧 -->
    <?php if ($news_query->have_posts()): ?>
    <div class="news-grid">

      <?php
      $post_count = 0;
      while ($news_query->have_posts()):
        $news_query->the_post();
        $post_count++;
        $post_cats = get_the_terms(get_the_ID(), "news_cat");
        $first_cat =
          !empty($post_cats) && !is_wp_error($post_cats) ? $post_cats[0] : null;

        // カテゴリーごとの色設定
        $cat_colors = [
          "brand" => ["bg" => "#eef1fa", "color" => "#2c4f9e"],
          "sumigurt" => ["bg" => "#edf8f2", "color" => "#3daa72"],
          "elfin" => ["bg" => "#edf8fd", "color" => "#2499c8"],
          "recruit" => ["bg" => "#f2eefc", "color" => "#7c5cbf"],
          "beyond" => ["bg" => "#f2eefc", "color" => "#7c5cbf"],
          "store" => ["bg" => "#fdf0ef", "color" => "#d93025"],
        ];
        $cat_style = "";
        if ($first_cat) {
          $slug = $first_cat->slug;
          $color = $cat_colors[$slug] ?? [
            "bg" => "#f5f7ff",
            "color" => "#8f96b0",
          ];
          $cat_style = "background:{$color["bg"]};color:{$color["color"]};";
        }

        // 最初の1件はFEATURED表示
        if ($post_count === 1 && $current_page === 1): ?>
      <a href="<?php the_permalink(); ?>" class="news-card news-featured" data-r="fade">
        <div class="news-card-thumb">
          <?php if (has_post_thumbnail()): ?>
            <?php the_post_thumbnail("large"); ?>
          <?php else: ?>
            <div class="news-card-thumb-placeholder"><span>📰</span></div>
          <?php endif; ?>
        </div>
        <div class="news-card-body">
          <div class="news-card-meta">
            <span class="news-card-date"><?php echo get_the_date(
              "Y.m.d",
            ); ?></span>
            <?php if ($first_cat): ?>
              <span class="news-card-cat" style="<?php echo esc_attr(
                $cat_style,
              ); ?>">
                <?php echo esc_html($first_cat->name); ?>
              </span>
            <?php endif; ?>
          </div>
          <h2 class="news-card-title"><?php the_title(); ?></h2>
          <p class="news-card-excerpt">
            <?php echo wp_trim_words(
              get_the_excerpt() ?: strip_tags(get_the_content()),
              60,
              "…",
            ); ?>
          </p>
          <span class="news-card-more">続きを読む</span>
        </div>
      </a>

      <?php else: ?>

      <!-- 通常カード -->
      <a href="<?php the_permalink(); ?>" class="news-card"
         data-r="up" data-d="<?php echo min(($post_count % 3) + 1, 3); ?>">
        <div class="news-card-thumb">
          <?php if (has_post_thumbnail()): ?>
            <?php the_post_thumbnail("medium_large"); ?>
          <?php else: ?>
            <div class="news-card-thumb-placeholder"><span>📰</span></div>
          <?php endif; ?>
        </div>
        <div class="news-card-body">
          <div class="news-card-meta">
            <span class="news-card-date"><?php echo get_the_date(
              "Y.m.d",
            ); ?></span>
            <?php if ($first_cat): ?>
              <span class="news-card-cat" style="<?php echo esc_attr(
                $cat_style,
              ); ?>">
                <?php echo esc_html($first_cat->name); ?>
              </span>
            <?php endif; ?>
          </div>
          <h2 class="news-card-title"><?php the_title(); ?></h2>
          <p class="news-card-excerpt">
            <?php echo wp_trim_words(
              get_the_excerpt() ?: strip_tags(get_the_content()),
              40,
              "…",
            ); ?>
          </p>
          <span class="news-card-more">続きを読む</span>
        </div>
      </a>

      <?php endif;
      endwhile;
      wp_reset_postdata();
      ?>

    </div><!-- /.news-grid -->

    <!-- ページネーション -->
    <?php if ($news_query->max_num_pages > 1): ?>
    <nav class="news-pagination" aria-label="ニュース ページナビゲーション">

      <!-- 前へ -->
      <a href="<?php echo $current_page > 1
        ? esc_url(
          add_query_arg(
            ["p" => $current_page - 1, "cat" => $current_cat ?: null],
            home_url("/news"),
          ),
        )
        : "#"; ?>"
         class="page-btn prev <?php echo $current_page <= 1
           ? "disabled"
           : ""; ?>">前へ</a>

      <?php
      $total = $news_query->max_num_pages;
      for ($i = 1; $i <= $total; $i++):
        // 省略表示
        if ($i > 2 && $i < $total - 1 && abs($i - $current_page) > 2) {
          if ($i === 3 || $i === $total - 2) {
            echo '<span class="page-btn dots">…</span>';
          }
          continue;
        } ?>
        <a href="<?php echo esc_url(
          add_query_arg(
            ["p" => $i, "cat" => $current_cat ?: null],
            home_url("/news"),
          ),
        ); ?>"
           class="page-btn <?php echo $i === $current_page ? "active" : ""; ?>">
          <?php echo $i; ?>
        </a>
      <?php
      endfor;
      ?>

      <!-- 次へ -->
      <a href="<?php echo $current_page < $total
        ? esc_url(
          add_query_arg(
            ["p" => $current_page + 1, "cat" => $current_cat ?: null],
            home_url("/news"),
          ),
        )
        : "#"; ?>"
         class="page-btn next <?php echo $current_page >= $total
           ? "disabled"
           : ""; ?>">次へ</a>

    </nav>
    <?php endif; ?>

    <?php else: ?>
    <!-- 投稿なし -->
    <div class="news-grid">
      <div class="news-empty">
        <div class="news-empty-icon">📭</div>
        <p>現在表示できるニュースはありません。</p>
      </div>
    </div>
    <?php endif; ?>

  </div>
</section>

<script>
// Page hero mini canvas
(function(){
  const c=document.getElementById('pgHeroCanvas');
  if(!c)return;
  const ctx=c.getContext('2d');
  function resize(){c.width=c.offsetWidth;c.height=c.offsetHeight;}
  resize(); window.addEventListener('resize',resize);
  const blobs=[
    {x:.75,y:-.1,r:.45,col:'74,111,192',speed:.00015,phase:0},
    {x:.1, y:.9, r:.35,col:'91,189,228',speed:.00012,phase:2},
    {x:.4, y:.4, r:.2, col:'217,48,37', speed:.00020,phase:4},
  ];
  function draw(ts){
    const W=c.width,H=c.height;
    ctx.clearRect(0,0,W,H);
    blobs.forEach(b=>{
      const px=(b.x+Math.sin(ts*b.speed+b.phase)*.05)*W;
      const py=(b.y+Math.cos(ts*b.speed*.7+b.phase)*.05)*H;
      const r=b.r*Math.max(W,H);
      const g=ctx.createRadialGradient(px,py,0,px,py,r);
      g.addColorStop(0,`rgba(${b.col},0.5)`);
      g.addColorStop(.5,`rgba(${b.col},0.15)`);
      g.addColorStop(1,`rgba(${b.col},0)`);
      ctx.save();ctx.filter='blur(40px)';
      ctx.fillStyle=g;ctx.beginPath();
      ctx.ellipse(px,py,r*.9,r,0,0,Math.PI*2);ctx.fill();
      ctx.restore();
    });
    requestAnimationFrame(draw);
  }
  requestAnimationFrame(draw);
})();

// Scroll reveal
const ro2=new IntersectionObserver(es=>{
  es.forEach(e=>{if(e.isIntersecting){e.target.classList.add('in');ro2.unobserve(e.target);}});
},{threshold:.08,rootMargin:'0px 0px -16px 0px'});
document.querySelectorAll('[data-r]').forEach(el=>ro2.observe(el));
</script>

<?php get_footer(); ?>
