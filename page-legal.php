<?php
/**
 * Template Name: 特定商取引法に基づく表記
 * File: page-legal.php
 */
get_header();
?>

<!-- BREADCRUMB -->
<nav class="breadcrumb">
  <div class="breadcrumb-in">
    <a href="<?php echo esc_url( home_url('/') ); ?>">TOP</a>
    <span class="sep">/</span>
    <span class="cur">特定商取引法に基づく表記</span>
  </div>
</nav>

<!-- PAGE HERO -->
<div class="pg-hero" style="min-height:220px;">
  <canvas class="pg-hero-canvas" id="pgHeroCanvas"></canvas>
  <div class="pg-hero-grid"></div>
  <div class="pg-hero-inner" style="padding:40px 72px;">
    <p class="pg-hero-label">Specified Commercial Transaction Act</p>
    <h1 class="pg-hero-title" style="font-size:clamp(22px,3.5vw,36px);">特定商取引法に基づく表記</h1>
  </div>
</div>

<!-- CONTENT -->
<section class="policy-wrap">
  <div class="policy-inner">

    <p class="policy-intro">
      特定商取引法第11条に基づき、以下のとおり表記いたします。
    </p>

    <table class="legal-table">
      <tr>
        <th>販売業者</th>
        <td>株式会社ELSYS（エルシス）</td>
      </tr>
      <tr>
        <th>代表者</th>
        <td>村井 寛隆</td>
      </tr>
      <tr>
        <th>所在地</th>
        <td>
          〒496-0921<br>
          愛知県愛西市大井町弥八1番地 ミワ第3ビル108<br>
          ※請求があった場合には遅滞なく開示いたします。
        </td>
      </tr>
      <tr>
        <th>電話番号</th>
        <td>
          ※お問い合わせはメールにて承っております。<br>
          請求があった場合には遅滞なく開示いたします。
        </td>
      </tr>
      <tr>
        <th>メールアドレス</th>
        <td>
          <a href="<?php echo esc_url( home_url('/contact') ); ?>">
            お問い合わせフォームはこちら
          </a>
        </td>
      </tr>
      <tr>
        <th>販売URL</th>
        <td>
          <a href="https://sumigurt.lamure.store" target="_blank" rel="noopener">sumigurt.lamure.store</a>（SUMIGURT.）<br>
          <a href="https://shop.beyond-elg.com" target="_blank" rel="noopener">shop.beyond-elg.com</a>（BEYOND）
        </td>
      </tr>
      <tr>
        <th>販売価格</th>
        <td>各商品ページに表示された価格（税込）</td>
      </tr>
      <tr>
        <th>商品代金以外の<br>必要料金</th>
        <td>
          送料：各商品ページに記載<br>
          消費税：商品価格に含む
        </td>
      </tr>
      <tr>
        <th>支払方法</th>
        <td>クレジットカード・各種決済サービス（各ECサイト記載の方法）</td>
      </tr>
      <tr>
        <th>支払時期</th>
        <td>ご注文時にお支払いが確定します。</td>
      </tr>
      <tr>
        <th>商品の引渡し時期</th>
        <td>ご入金確認後、通常3〜7営業日以内に発送いたします。</td>
      </tr>
      <tr>
        <th>返品・交換について</th>
        <td>
          商品の性質上、お客様都合による返品・交換はお受けしておりません。<br>
          商品の破損・不良・誤発送の場合は、商品到着後7日以内にご連絡ください。
          送料当社負担にて交換・返金対応いたします。
        </td>
      </tr>
      <tr>
        <th>キャンセルについて</th>
        <td>ご注文確定後のキャンセルはお受けできません。あらかじめご了承ください。</td>
      </tr>
      <tr>
        <th>動作環境</th>
        <td>
          推奨ブラウザ：最新版のChrome・Safari・Firefox・Edge<br>
          ※Internet Explorerは非対応
        </td>
      </tr>
    </table>

    <p class="policy-date">最終更新日：<?php echo date('Y年m月d日'); ?></p>

  </div>
</section>

<script>
(function(){
  const c=document.getElementById('pgHeroCanvas');
  if(!c)return;
  const ctx=c.getContext('2d');
  function resize(){c.width=c.offsetWidth;c.height=c.offsetHeight;}
  resize(); window.addEventListener('resize',resize);
  const blobs=[
    {x:.75,y:-.1,r:.5,col:[74,111,192],speed:.00015,phase:0},
    {x:.05,y:.9, r:.4,col:[91,189,228],speed:.00012,phase:2},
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
</script>

<?php get_footer(); ?>