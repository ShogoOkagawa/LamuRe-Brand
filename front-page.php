<?php
/**
 * front-page.php
 */
get_header();
?>

<!-- ======================================================
     MV — MAIN VISUAL
     ====================================================== -->
<section id="mv">

  <canvas id="mvBlobCanvas"></canvas>
  <canvas id="mvCurveCanvas"></canvas>
  <div class="mv-grid"></div>

  <div class="mv-content">
    <p class="mv-eyebrow">Beauty &amp; Lifestyle Group</p>

    <div class="mv-keywords">
      <div class="kw kw-craft">
        <span class="kw-en">Craft</span>
        <span class="kw-jp">技術への<br>誠実さ</span>
      </div>
      <div class="kw kw-trust">
        <span class="kw-en">Trust</span>
        <span class="kw-jp">寄り添う<br>コミュニティ</span>
      </div>
      <div class="kw kw-beauty">
        <span class="kw-en">Beauty</span>
        <span class="kw-jp">美の<br>再定義</span>
      </div>
    </div>

    <h1 class="mv-h1" aria-label="美しさで、人生に彩りを。">
      <span class="br" id="line1"></span>
      <span class="br" id="line2"></span>
    </h1>

    <p class="mv-en">Beauty that moves your life.</p>

    <div class="mv-btns">
      <a href="#service" class="btn-w">事業を見る →</a>
      <a href="<?php echo esc_url(home_url('/recruit')); ?>" class="btn-ol">採用情報</a>
    </div>
  </div>

  <div class="mv-scroll">
    <div class="mv-scroll-line"></div>
    <span>Scroll</span>
  </div>
  <div class="mv-page">LamuRe Group — <?php echo date('Y'); ?></div>
  <div class="mv-sns">
    <a href="#">Instagram</a>
    <div class="mv-sns-line"></div>
    <a href="#">Twitter</a>
    <div class="mv-sns-line"></div>
    <a href="#">YouTube</a>
  </div>

</section>

<!-- BRAND STRIP TICKER -->
<div class="strip">
  <div class="strip-track">
    <div class="strip-item">Hair Salon LamuRe<span class="dot">·</span></div>
    <div class="strip-item">Nail Salon elfin<span class="dot">·</span></div>
    <div class="strip-item">Nail salon elfin le ciel<span class="dot">·</span></div>
    <div class="strip-item">SUMIGURT. Beauty Protein<span class="dot">·</span></div>
    <div class="strip-item">BEYOND Hair Care<span class="dot">·</span></div>
    <div class="strip-item">REMENTE Store Support<span class="dot">·</span></div>
    <div class="strip-item">Hair Salon LamuRe<span class="dot">·</span></div>
    <div class="strip-item">Nail Salon elfin<span class="dot">·</span></div>
    <div class="strip-item">Nail salon elfin le ciel<span class="dot">·</span></div>
    <div class="strip-item">SUMIGURT. Beauty Protein<span class="dot">·</span></div>
    <div class="strip-item">BEYOND Hair Care<span class="dot">·</span></div>
    <div class="strip-item">REMENTE Store Support<span class="dot">·</span></div>
  </div>
</div>

<!-- ======================================================
     PHILOSOPHY
     ====================================================== -->
<section class="purpose" id="purpose">
  <div class="purpose-grid">

    <div>
      <p class="lbl" data-r="up">Our Philosophy</p>
      <h2 class="ttl" data-r="up" data-d="1"><em>Redefine</em><br>Beauty.</h2>
      <p class="sub" data-r="up" data-d="2">美の再定義</p>
      <p class="purpose-body" data-r="up" data-d="2">
        私たちは「美しさ」を<br>
        見た目だけでなく、<span style="color:var(--blue);font-weight:500;">生き方</span>として捉えています。<br><br>
        ヘアサロン・ネイル・美容プロダクトの<br>
        それぞれの現場から、お客様の日常に<br>
        寄り添い続けるグループです。<br><br>
        高い技術と温かいコミュニティで、<br>
        すべての女性が輝ける場所をつくります。
      </p>
      <a href="<?php echo esc_url(home_url('/about')); ?>" class="purpose-link" data-r="up" data-d="3">
        私たちについて
      </a>
    </div>

    <div class="vals">
      <div class="val" data-r="right" data-d="1">
        <div class="val-n">01</div>
        <div>
          <p class="val-t">技術への誠実さ</p>
          <p class="val-d">妥協なきクラフトマンシップで、すべてのサービスに真摯に向き合います。</p>
        </div>
      </div>
      <div class="val" data-r="right" data-d="2">
        <div class="val-n">02</div>
        <div>
          <p class="val-t">寄り添うコミュニティ</p>
          <p class="val-d">スタッフ・FC加盟店・お客様との長期的な信頼関係を何より大切にします。</p>
        </div>
      </div>
      <div class="val" data-r="right" data-d="3">
        <div class="val-n">03</div>
        <div>
          <p class="val-t">美の可能性を広げる</p>
          <p class="val-d">プロテイン×美容など、新しい美のかたちを常に探求し続けます。</p>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- ======================================================
     SERVICES
     ====================================================== -->
<section class="svcs" id="service">
  <div class="sec-in">
    <p class="lbl" data-r="up">Our Service</p>
    <h2 class="ttl" data-r="up" data-d="1">5つの<em>事業領域</em></h2>
    <p class="sub" data-r="up" data-d="2">Five Business Areas</p>
    <div class="svc-grid">

      <div class="svc" data-r="scale" data-d="1">
        <div class="svc-stripe s-b"></div>
        <span class="svc-badge c-b">Hair Salon</span>
        <div class="svc-logo" style="font-family:'DM Serif Display',serif;">
<!--           <span style="color:var(--red);">✂</span>&nbsp; -->
			<span style="color:var(--blue); font-size:28px;">LamuRe</span>
        </div>
        <p class="svc-tag">美容院 LamuRe<br><span style="font-size:9px;color:#bbb;">Beyond Beautiful Hair.</span></p>
        <div class="svc-hr"></div>
        <p class="svc-desc">トレンドと丁寧な技術の融合。お客様一人ひとりの個性を引き出します。</p>
        <p class="svc-who">30〜60代女性</p>
      </div>

      <div class="svc" data-r="scale" data-d="2">
        <div class="svc-stripe s-r"></div>
        <span class="svc-badge c-r">Nail Salon</span>
        <div class="svc-logo" style="font-family:'DM Serif Display',serif;font-style:italic;font-size:24px;">elfin</div>
        <p class="svc-tag">NailSalon elfin<br><span style="font-size:9px;color:#bbb;">For one self</span></p>
        <div class="svc-hr"></div>
        <p class="svc-desc">妖精のような繊細なアートで、指先から輝く自分へ。</p>
        <p class="svc-who">20〜40代女性</p>
      </div>

      <div class="svc" data-r="scale" data-d="3">
        <div class="svc-stripe s-sky"></div>
        <span class="svc-badge c-sky">Nail Salon</span>
        <div class="svc-logo" style="font-family:'DM Serif Display',serif;font-style:italic;font-size:26px;color:var(--sky);">Le ciel</div>
        <p class="svc-tag">nail salon Le ciel<br><span style="font-size:9px;color:#bbb;">Touching the Sky</span></p>
        <div class="svc-hr"></div>
        <p class="svc-desc">空をイメージした開放的な空間で、上質なネイル体験を。</p>
        <p class="svc-who">20〜40代女性</p>
      </div>

      <div class="svc" data-r="scale" data-d="4">
        <div class="svc-stripe s-sg"></div>
        <span class="svc-badge c-sg">Beauty Protein</span>
        <div class="svc-logo" style="font-size:20px;letter-spacing:.12em;color:#666;font-weight:400;">SUMIGURT.</div>
        <p class="svc-tag" style="margin-top:8px;">美容プロテイン事業<br><span style="font-size:9px;color:#bbb;">Yogurt × Sumi</span></p>
        <div class="svc-hr"></div>
        <p class="svc-desc">備長炭配合で腸活×美容。内側から輝く素肌へ。</p>
        <p class="svc-who">30〜40代女性</p>
      </div>

      <div class="svc" data-r="scale" data-d="5">
        <div class="svc-stripe s-pu"></div>
        <span class="svc-badge c-pu">Original Brand</span>
        <div class="svc-logo" style="letter-spacing:.2em;font-weight:700;font-size:20px;">BEYOND</div>
        <p class="svc-tag">オリジナルブランド事業<br><span style="font-size:9px;color:#bbb;">Hair Care Goods</span></p>
        <div class="svc-hr"></div>
        <p class="svc-desc">ボタニカル成分×サロンの知見。美しさの、その先へ。</p>
        <p class="svc-who">幅広い女性層</p>
      </div>

      <div class="svc svc-join" data-r="fade" data-d="6">
        <div class="j-big">Join<br>Us.</div>
        <p class="j-jp">共に美の世界を<br>創造しましょう</p>
        <a href="<?php echo esc_url(home_url('/recruit')); ?>" class="btn-w" style="font-size:12px;padding:11px 26px;">
          採用情報を見る →
        </a>
      </div>

    </div>
  </div>
</section>

<!-- COUNTER BAND -->
<div class="ctr" id="ctrBand">
  <div class="ctr-in">
    <div class="ctr-it" data-r="up" data-d="1">
      <div class="ctr-n" data-target="5"><span class="cv">0</span><span class="sf">事業</span></div>
      <div class="ctr-l">グループ事業領域</div>
    </div>
    <div class="ctr-it" data-r="up" data-d="2">
      <div class="ctr-n" data-target="6"><span class="cv">0</span><span class="sf">店舗</span></div>
      <div class="ctr-l">直営・FC 合計店舗数</div>
    </div>
    <div class="ctr-it" data-r="up" data-d="3">
      <div class="ctr-n" data-target="20"><span class="cv">0</span><span class="sf" style="font-size:18px;">+年</span></div>
      <div class="ctr-l">美容業界での<br>実績と経験</div>
    </div>
    <div class="ctr-it" data-r="up" data-d="4">
      <div class="ctr-n" data-target="3"><span class="cv">0</span><span class="sf">県</span></div>
      <div class="ctr-l">東海エリアを<br>中心に展開</div>
    </div>
  </div>
</div>

<!-- ======================================================
     BRANDS
     ====================================================== -->
<section class="brands" id="brand">
  <div class="sec-in">
    <p class="lbl" data-r="up">Our Brands</p>
    <h2 class="ttl" data-r="up" data-d="1">グループ<em>ブランド</em></h2>
    <p class="sub" data-r="up" data-d="2">Group Brand Showcase</p>
    <div class="brand-grid">

      <div class="bcard" data-r="up" data-d="1">
        <div class="bcard-top" style="background:linear-gradient(90deg,var(--red),var(--blue));"></div>
        <div class="bcard-head">
          <div class="bcard-name" style="font-family:'DM Serif Display',serif;">
<!--             <span style="color:var(--red);">✂</span>&nbsp; -->
			  <span style="color:var(--blue); font-size:28px;">LamuRe</span>
          </div>
          <span class="bcard-pill c-b">Hair Salon</span>
        </div>
        <div class="bcard-body">
          <p class="bcard-desc">「美しさの、その先へ。」トレンドと技術を融合した美容院。30〜60代女性を中心に幅広い年齢層に対応します。</p>
          <p class="bcard-who">30〜60代女性</p>
          <a href="https://lamure.store" target="_blank" rel="noopener" class="bcard-url u-b">lamure.store →</a>
        </div>
      </div>

      <div class="bcard" data-r="up" data-d="2">
        <div class="bcard-top" style="background:linear-gradient(90deg,#ff8a80,var(--sky));"></div>
        <div class="bcard-head">
          <div class="bcard-name" style="font-family:'DM Serif Display',serif;font-style:italic;">elfin / le ciel</div>
          <span class="bcard-pill c-sky">Nail Salon</span>
        </div>
        <div class="bcard-body">
          <p class="bcard-desc">「For one self」elfin と、空を感じる le ciel。2ブランドで20〜40代女性に彩り豊かなネイル体験を提供します。</p>
          <p class="bcard-who">20〜40代女性 / 2店舗展開</p>
          <a href="#" class="bcard-url u-sky">詳しく見る →</a>
        </div>
      </div>

      <div class="bcard" data-r="up" data-d="3">
        <div class="bcard-top" style="background:linear-gradient(90deg,var(--sage),#a8d9b2);"></div>
        <div class="bcard-head">
          <div class="bcard-name" style="font-size:17px;font-weight:400;letter-spacing:.1em;border:2px solid #ccc;display:inline-block;padding:4px 12px;border-radius:5px;color:#666;">SUMIGURT.</div>
          <span class="bcard-pill c-sg">Protein</span>
        </div>
        <div class="bcard-body">
          <p class="bcard-desc">備長炭×ヨーグルトの美容・ダイエットプロテイン。腸活×美容の新習慣を提案します。</p>
          <p class="bcard-who">30〜40代女性 / 健康意識高め層</p>
          <a href="https://sumigurt.lamure.store" target="_blank" rel="noopener" class="bcard-url u-sg">sumigurt.lamure.store →</a>
        </div>
      </div>

      <div class="bcard" data-r="up" data-d="4">
        <div class="bcard-top" style="background:linear-gradient(90deg,var(--purple),#c9b0d9);"></div>
        <div class="bcard-head">
          <div class="bcard-name" style="letter-spacing:.18em;font-weight:700;">BEYOND</div>
          <span class="bcard-pill c-pu">Hair Care</span>
        </div>
        <div class="bcard-body">
          <p class="bcard-desc">ボタニカルイラスト×ゴールドラインのオリジナルヘアケアブランド。サロンのプロ知見から生まれた処方。</p>
          <p class="bcard-who">幅広い女性層 / こだわり派</p>
          <a href="https://shop.beyond-elg.com" target="_blank" rel="noopener" class="bcard-url u-pu">shop.beyond-elg.com →</a>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ======================================================
     STORE OPERATION SUPPORT
     ====================================================== -->
<section class="fc" id="franchise">
  <div class="fc-in">
    <p class="lbl" data-r="up">Store Operation Support</p>
    <h2 class="ttl" data-r="up" data-d="1">店舗運営<em>支援</em></h2>
    <p class="sub" data-r="up" data-d="2">Location Sourcing &amp; Store Management</p>
    <div class="fc-card" data-r="scale">
      <div class="fc-logo-box">
        <p class="fc-ruby">髪のお手入れ</p>
        <p class="fc-nm">REMENTE</p>
        <p class="fc-en">Hair Care Salon</p>
      </div>
      <div>
        <h3 class="fc-ttl">好立地を、<br>オーナーへ<em>。</em></h3>
        <p class="fc-sub">Powered by 株式会社ELSYS</p>
        <p class="fc-body">
          リメンテはLamuReとは独立したオリジナルブランドです。<br>
          株式会社ELSYSが大型商業施設をはじめとする集客力の高い立地を独自に確保し、オーナー様へ提供。オーナー様は物件探しに時間をかけることなく、サービスとお客様に集中できる環境からスタートできます。
        </p>
        <p class="stores-lbl">現在の運営店舗 / Current Stores</p>
        <div class="store-list">
          <div class="store" data-r="left" data-d="1">
            <div class="st-dot"></div>
            <p class="st-nm">リメンテ 四日市店</p>
            <span class="st-area">三重県</span>
          </div>
          <div class="store" data-r="left" data-d="2">
            <div class="st-dot"></div>
            <p class="st-nm">リメンテ 松坂店</p>
            <span class="st-area">三重県</span>
          </div>
          <div class="store" data-r="left" data-d="3">
            <div class="st-dot" style="background:var(--blue);"></div>
            <p class="st-nm">LamuRe 大安店</p>
            <span class="st-area">三重県</span>
          </div>
        </div>
        <a href="<?php echo esc_url(home_url('/owner')); ?>"
           style="display:inline-flex;align-items:center;gap:8px;margin-top:24px;font-size:12px;font-weight:600;letter-spacing:.08em;color:var(--blue);">
          出店・オーナー募集の詳細へ →
        </a>
      </div>
    </div>
  </div>
</section>

<!-- ======================================================
     NEWS — WP_Query で最新4件取得
     ====================================================== -->
<section class="news" id="news">
  <div class="news-in">

    <div class="news-hdr">
      <div>
        <p class="lbl" data-r="up">News &amp; Topics</p>
        <h2 class="ttl" data-r="up" data-d="1">最新<em>情報</em></h2>
      </div>
      <a href="<?php echo esc_url(home_url('/news')); ?>" class="news-all" data-r="fade">
        すべてのニュース
      </a>
    </div>

    <?php
    /*
     * カスタム投稿タイプ 'news' から最新4件取得
     */
    $news_args = [
      'post_type'      => 'news',
      'post_status'    => 'publish',
      'posts_per_page' => 4,
      'orderby'        => 'date',
      'order'          => 'DESC',
    ];
    $news_query = new WP_Query($news_args);

    // カテゴリーごとの色設定
    $cat_colors = [
      'brand'    => 'c-b',
      'sumigurt' => 'c-sg',
      'elfin'    => 'c-sky',
      'recruit'  => 'c-pu',
      'beyond'   => 'c-pu',
      'store'    => 'c-r',
    ];
    ?>

    <div>
      <?php if ($news_query->have_posts()):
        $ni = 0;
        while ($news_query->have_posts()):
          $news_query->the_post();
          $ni++;
          $terms     = get_the_terms(get_the_ID(), 'news_cat');
          $first_cat = (!empty($terms) && !is_wp_error($terms)) ? $terms[0] : null;
          $cat_class = $first_cat ? ($cat_colors[$first_cat->slug] ?? 'c-b') : 'c-b';
          $cat_name  = $first_cat ? $first_cat->name : 'News';
      ?>
        <a href="<?php the_permalink(); ?>" class="ni" data-r="up" data-d="<?php echo $ni; ?>">
          <span class="ni-date"><?php echo get_the_date('Y.m.d'); ?></span>
          <span class="ni-cat <?php echo esc_attr($cat_class); ?>"><?php echo esc_html($cat_name); ?></span>
          <p class="ni-txt"><?php the_title(); ?></p>
          <span class="ni-arr">→</span>
        </a>
      <?php
        endwhile;
        wp_reset_postdata();
      else: ?>
        <!-- 投稿がない場合はダミー表示（本番では削除） -->
        <a href="#" class="ni" data-r="up" data-d="1">
          <span class="ni-date"><?php echo date('Y.m.d'); ?></span>
          <span class="ni-cat c-b">News</span>
          <p class="ni-txt">最新情報をお届けします。管理画面からニュースを投稿してください。</p>
          <span class="ni-arr">→</span>
        </a>
      <?php endif; ?>
    </div>

  </div>
</section>

<!-- RECRUIT BANNER -->
<div class="rec" id="recruit">
  <div class="rec-in">
    <div data-r="left">
      <h2 class="rec-ttl">共に美を<em>創る</em>仲間を<br>募集しています。</h2>
      <p class="rec-sub">
        We are looking for new members.<br>
        技術・情熱・温かさを持つ方のご応募をお待ちしています。
      </p>
    </div>
    <a href="<?php echo esc_url(home_url('/recruit')); ?>"
       class="btn-w" data-r="right" style="white-space:nowrap;font-weight:700;">
      採用情報を見る →
    </a>
  </div>
</div>

<?php get_footer(); ?>