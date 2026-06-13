<?php
/**
 * Template Name: 私たちについて
 * File: page-about.php
 * WordPress: 固定ページ「私たちについて」に割り当て
 */
get_header(); ?>

<!-- PAGE HERO -->
<div class="pg-hero">
  <canvas class="pg-hero-canvas" id="pgHeroCanvas"></canvas>
  <div class="pg-hero-grid"></div>
  <div class="pg-hero-inner">
    <p class="pg-hero-label" data-r="up">About Us</p>
    <h1 class="pg-hero-title" data-r="up" data-d="1">私たちに<em>ついて</em></h1>
    <p class="pg-hero-en" data-r="up" data-d="2">LamuRe Group / 株式会社ELSYS</p>
  </div>
</div>

<!-- BREADCRUMB -->
<nav class="breadcrumb">
  <div class="breadcrumb-in">
    <a href="<?php echo esc_url(home_url("/")); ?>">TOP</a>
    <span class="sep">/</span>
    <span class="cur">私たちについて</span>
  </div>
</nav>

<!-- ======================================================
     LEAD — ブランドステートメント
     ====================================================== -->
<section class="about-lead">
  <div class="about-lead-grid">
    <div>
      <p class="lbl" data-r="up">Our Story</p>
      <h2 class="about-lead-catch" data-r="up" data-d="1">
        美しさで、<br><em>人生に</em><br>彩りを。
      </h2>
      <p class="about-lead-body" data-r="up" data-d="2">
        株式会社ELSYSは、「美しさで人生に彩りを」を掲げ、<br>
        ヘアサロン・ネイル・美容プロダクト・店舗運営支援を通じて、<br>
        すべての女性の日常に本物の美と自信を届けるグループです。<br><br>
        美容院LamuReを旗艦として、ネイルサロンelfin / le ciel、<br>
        美容プロテインSUMIGURT.、ヘアケアブランドBEYOND、<br>
        そして独立オーナーへのFC参画 / 出店支援事業と、<br>
        5つの領域で「美」のエコシステムを構築しています。
      </p>
    </div>
    <div class="about-lead-right" data-r="right">
      <div class="about-stat">
        <div class="about-stat-num">6<span class="sf">事業</span></div>
        <div>
          <div class="about-stat-label">グループ事業領域</div>
          <div class="about-stat-sub">ヘアサロン / ネイルサロン / フランチャイズ事業 / オリジナル美容ブランド運営・販売 / 店舗支援</div>
        </div>
      </div>
      <div class="about-stat">
        <div class="about-stat-num">10<span class="sf">店舗</span></div>
        <div>
          <div class="about-stat-label">直営・支援・EC 合計店舗数</div>
          <div class="about-stat-sub">東海３県を中心に全国に向けて展開</div>
        </div>
      </div>
      <div class="about-stat">
        <div class="about-stat-num" style="font-size:24px;line-height:1.3;">20–60代</div>
        <div>
          <div class="about-stat-label">幅広いターゲット</div>
          <div class="about-stat-sub">いくつになっても「若くありたい、綺麗でいたい」といった美容意識の高いお客様に寄り添います</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ======================================================
     MISSION / VISION / VALUE
     ====================================================== -->
<section class="mvv">
  <div class="mvv-inner">
    <p class="lbl" style="color:rgba(217,48,37,.7);" data-r="up">Mission / Vision / Value</p>
    <h2 class="ttl" style="color:rgba(255,255,255,.9);" data-r="up" data-d="1">私たちが<em>大切にすること</em></h2>
    <div class="mvv-grid">
      <div class="mvv-card" data-r="up" data-d="1">
        <p class="mvv-tag">Mission</p>
        <h3 class="mvv-head">美しさで、<br><em>人生に彩りを。</em></h3>
        <p class="mvv-body">ヘアサロン・ネイル・美容プロダクトを通じて、すべての女性の日常に本物の美と自信を届けます。見た目だけでなく、生き方としての「美しさ」を提供し続けることが私たちの使命です。</p>
      </div>
      <div class="mvv-card" data-r="up" data-d="2">
        <p class="mvv-tag">Vision</p>
        <h3 class="mvv-head">東海から、<br><em>全国のみなさまへ。</em></h3>
        <p class="mvv-body">三重・愛知を起点に、美容業界における新しいエコシステムを構築。高品質なサービスと革新的なプロダクトで、地域の美のスタンダードを塗り替えていきます。</p>
      </div>
      <div class="mvv-card" data-r="up" data-d="3">
        <p class="mvv-tag">Value</p>
        <h3 class="mvv-head">技術・信頼・<br><em>探求心。</em></h3>
        <p class="mvv-body">妥協なき技術への誠実さ、スタッフ・パートナー・お客様との長期的な信頼関係、そしてプロテイン×美容のような新しい美のかたちへの探求心——この3つが私たちの行動原則です。</p>
      </div>
    </div>
  </div>
</section>

<!-- ======================================================
     REPRESENTATIVE MESSAGE
     ====================================================== -->
<section class="rep">
  <div class="rep-inner">
    <div>
      <div class="rep-photo">

        <div class="rep-photo-placeholder">
          <div class="icon">
			<img class="pc-logo" src="https://develop02.oka-show.site/wp-content/uploads/2026/04/ELSYS-1.jpg">
			<img class="sp-logo" src="https://develop02.oka-show.site/wp-content/uploads/2026/04/ELSYS-gロゴ.png">
			</div>
			<p>会社ロゴ画像</p>
        </div>
      </div>
    </div>
    <div data-r="right">
      <p class="rep-label">Representative Message</p>
      <p class="rep-name-jp">
        <?php echo "代表取締役　村井　寛隆"; ?>
      </p>
      <p class="rep-name-en">CEO, ELSYS Co., Ltd.</p>
      <p class="rep-title">株式会社ELSYS 代表取締役</p>
      <p class="rep-message">
        私たちが目指すのは、単に美容サービスを提供することではありません。<br><br>
        お客様が鏡の前に立ったとき、自信を持って笑顔になれる——そんな瞬間を積み重ねることが、LamuReブランドの存在意義だと考えています。<br><br>
        ヘアサロン・ネイルサロン・FC事業・美容プロダクト、そして独立を目指すオーナーへの支援まで、「美しさで、人生に彩りを。」というスローガンのもと多様な事業を展開しているのは、美しくなりたいというすべての気持ちに、私たちがお応えしたいと思っているからです。<br><br>
        これからも全国に向けて美のエコシステムを広げていきます。
      </p>
    </div>
  </div>
</section>

<!-- ======================================================
     BRAND LINEUP
     ====================================================== -->
<section class="about-brands">
  <div class="about-brands-inner">
    <p class="lbl" data-r="up">Our Brands</p>
    <h2 class="ttl" data-r="up" data-d="1">グループ<em>ブランド一覧</em></h2>
    <p class="sub" data-r="up" data-d="2">Group Brand Lineup</p>
    <div class="brands-row">
      <div class="b-chip" data-r="scale" data-d="1">
		 <a href="https://beauty.hotpepper.jp/slnH000733341/" target="_blank">
        <div class="b-chip-stripe" style="background:linear-gradient(90deg,var(--red),var(--blue));"></div>
        <div class="b-chip-name" style="color:var(--blue);">✂ LamuRe</div>
        <div class="b-chip-type">Hair Salon</div>
        <div class="b-chip-who">30〜60代女性</div>
		 </a>
      </div>
      <div class="b-chip" data-r="scale" data-d="2">
		<a href="https://beauty.hotpepper.jp/kr/slnH000260467/" target="_blank">
        <div class="b-chip-stripe" style="background:var(--red);"></div>
        <div class="b-chip-name" style="font-style:italic;">elfin</div>
        <div class="b-chip-type">Nail Salon</div>
        <div class="b-chip-who">20〜40代女性</div>
		 </a>
      </div>
      <div class="b-chip" data-r="scale" data-d="3">
		 <a href="https://beauty.hotpepper.jp/kr/slnH000304762/" target="_blank">
        <div class="b-chip-stripe" style="background:var(--sky);"></div>
        <div class="b-chip-name" style="font-style:italic;color:var(--sky);">le ciel</div>
        <div class="b-chip-type">Nail Salon</div>
        <div class="b-chip-who">20〜40代女性</div>
		 </a>
      </div>
      <div class="b-chip" data-r="scale" data-d="4">
		 <a href="https://sumigurt.lamure.store" target="_blank">
        <div class="b-chip-stripe" style="background:var(--sage);"></div>
        <div class="b-chip-name" style="font-size:13px;letter-spacing:.1em;border:2px solid #ccc;display:inline-block;padding:3px 10px;border-radius:4px;color:#666;">SUMIGURT.</div>
        <div class="b-chip-type" style="margin-top:8px;">Beauty Protein</div>
        <div class="b-chip-who">30〜40代女性</div>
		 </a>
      </div>
      <div class="b-chip" data-r="scale" data-d="5">
		<a href="https://shop.beyond-elg.com" target="_blank">
        <div class="b-chip-stripe" style="background:var(--purple);"></div>
        <div class="b-chip-name" style="letter-spacing:.18em;">BEYOND</div>
        <div class="b-chip-type">Hair Care Brand</div>
        <div class="b-chip-who">幅広い女性層</div>
		</a>
      </div>
      <div class="b-chip" data-r="scale" data-d="6">
        <div class="b-chip-stripe" style="background:linear-gradient(90deg,var(--blue),var(--sky));"></div>
        <div class="b-chip-name">REMENTE</div>
        <div class="b-chip-type">Store Operation Support</div>
        <div class="b-chip-who">30〜60代女性</div>
      </div>
    </div>
  </div>
</section>

<!-- ======================================================
     COMPANY INFO
     ====================================================== -->
<section class="company-info">
  <div class="company-info-inner">
    <p class="lbl" data-r="up">Company Information</p>
    <h2 class="ttl" data-r="up" data-d="1">会社<em>概要</em></h2>
    <table class="info-table" data-r="up" data-d="2">
      <tr><th>会社名</th><td><a href="https://elsys.site" target="_blank"> 株式会社ELSYS（エルシス）</a></td></tr>
      <tr><th>ブランド名</th><td>LamuRe（ラムレ）</td></tr>
      <tr><th>設立</th><td><?php echo "2014年8月11日"; ?></td></tr>
      <tr><th>代表取締役</th><td><?php echo "村井　寛隆"; ?></td></tr>
      <tr><th>所在地</th><td>
        〒496-0921<br>
        愛知県 愛西市大井町弥八1番地 ミワ第3ビル108<br>
        <a href="https://maps.app.goo.gl/aoqfGQFS8KrQY6HU8" style="color:var(--blue);font-size:11px;"  target="_blank">Google Mapで見る →</a>
      </td></tr>
        <tr><th>LamuReの事業内容</th>
          <td>美容院 LamuRe の運営<br>
        ネイルサロン elfin / le ciel の運営<br>
        美容プロテイン SUMIGURT. の製造・販売<br>
        ヘアケアブランド BEYOND の製造・販売<br>
        FC店舗運営支援・オーナー募集
      </td></tr>
      <tr><th>グループURL</th><td>
		<a href="https://beauty.hotpepper.jp/slnH000733341/" target="_blank" style="color:var(--blue);">LamuRe 桑名店 (三重県桑名市)</a><br>
		<a href="https://beauty.hotpepper.jp/kr/slnH000260467/" target="_blank" style="color:var(--red);">Nail salon elfin （名古屋市丸の内）</a><br>
		<a href="https://beauty.hotpepper.jp/kr/slnH000304762/" target="_blank" style="color:var(--sky);">Nail salon elfin le ciel （名古屋市大須）</a><br>
		<a href="https://sumigurt.lamure.store" target="_blank" style="color:var(--sage);">SUMIGURT. (EC)</a><br>
		<a href="https://shop.beyond-elg.com" target="_blank" style="color:var(--purple);">BEYOND (EC)</a><br>
		<a href="https://www.rakuten.co.jp/lamure-01/" target="_blank" style="color:var(--sage);">LamuRe 楽天市場店 (EC)</a><br>
		<a href="https://store.shopping.yahoo.co.jp/elsys-store/" target="_blank" style="color:var(--purple);">LamuRe Yahoo!店 (EC)</a><br>
		  </td></tr>
	<tr><th>FC店舗 / 運営支援</th><td>
		<a href="https://beauty.hotpepper.jp/slnH000586188/" target="_blank" style="color:var(--blue);">LamuRe イオン大安店 (三重県いなべ市)</a><br>
		<a href="https://beauty.hotpepper.jp/slnH000710004/" target="_blank" style="color:var(--sky);">髪のお手入れREMENTE　四日市店 （三重県四日市市）</a><br>
		<a href="https://beauty.hotpepper.jp/slnH000751279/" target="_blank" style="color:var(--sky);">髪のお手入れ REMENTE 松阪店 （三重県松阪市）</a><br>
    </table>
  </div>
</section>

<!-- CTA -->
<div class="rec">
  <div class="rec-in">
    <div data-r="left">
      <h2 class="rec-ttl">オーナーとして<em>共に</em>歩みませんか？</h2>
      <p class="rec-sub">好立地の店舗をご提供。FC参画/独立開業をご検討の方はこちら。</p>
    </div>
    <a href="<?php echo esc_url(
      home_url("/owner"),
    ); ?>" class="btn-w" data-r="right" style="white-space:nowrap;font-weight:700;">出店・オーナー募集 →</a>
  </div>
</div>

<script>
// Page hero mini canvas (simplifed blobs)
(function(){
  const c = document.getElementById('pgHeroCanvas');
  if(!c) return;
  const ctx = c.getContext('2d');
  function resize(){ c.width=c.offsetWidth; c.height=c.offsetHeight; }
  resize();
  window.addEventListener('resize', resize);
  const blobs = [
    {x:.8,y:-.1,r:.5,col:[74,111,192],speed:.00015,phase:0},
    {x:.1,y:.9, r:.4,col:[91,189,228],speed:.00012,phase:2},
    {x:.5,y:.5, r:.25,col:[217,48,37],speed:.00020,phase:4},
  ];
  function draw(ts){
    const W=c.width,H=c.height;
    ctx.clearRect(0,0,W,H);
    blobs.forEach(b=>{
      const px=(b.x+Math.sin(ts*b.speed+b.phase)*.06)*W;
      const py=(b.y+Math.cos(ts*b.speed*.7+b.phase)*.06)*H;
      const r=b.r*Math.max(W,H);
      const g=ctx.createRadialGradient(px,py,0,px,py,r);
      g.addColorStop(0,`rgba(${b.col},0.5)`);
      g.addColorStop(.5,`rgba(${b.col},0.18)`);
      g.addColorStop(1,`rgba(${b.col},0)`);
      ctx.save(); ctx.filter='blur(40px)';
      ctx.fillStyle=g; ctx.beginPath();
      ctx.ellipse(px,py,r*.9,r,0,0,Math.PI*2); ctx.fill();
      ctx.restore();
    });
    requestAnimationFrame(draw);
  }
  requestAnimationFrame(draw);
})();

// Scroll reveal for this page
const ro2 = new IntersectionObserver(es=>{
  es.forEach(e=>{ if(e.isIntersecting){e.target.classList.add('in');ro2.unobserve(e.target);} });
},{threshold:.1,rootMargin:'0px 0px -24px 0px'});
document.querySelectorAll('[data-r]').forEach(el=>ro2.observe(el));
</script>

<?php get_footer(); ?>
