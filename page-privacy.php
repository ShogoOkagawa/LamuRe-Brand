<?php
/**
 * Template Name: プライバシーポリシー
 * File: page-privacy.php
 */
get_header();
?>

<!-- BREADCRUMB -->
<nav class="breadcrumb">
  <div class="breadcrumb-in">
    <a href="<?php echo esc_url( home_url('/') ); ?>">TOP</a>
    <span class="sep">/</span>
    <span class="cur">プライバシーポリシー</span>
  </div>
</nav>

<!-- PAGE HERO -->
<div class="pg-hero" style="min-height:220px;">
  <canvas class="pg-hero-canvas" id="pgHeroCanvas"></canvas>
  <div class="pg-hero-grid"></div>
  <div class="pg-hero-inner" style="padding:40px 72px;">
    <p class="pg-hero-label">Privacy Policy</p>
    <h1 class="pg-hero-title" style="font-size:clamp(26px,4vw,40px);">プライバシーポリシー</h1>
  </div>
</div>

<!-- CONTENT -->
<section class="policy-wrap">
  <div class="policy-inner">

    <p class="policy-intro">
      株式会社ELSYS（以下「当社」）は、お客様の個人情報の保護を重要な責務と考え、
      以下のとおりプライバシーポリシーを定め、適切な取り扱いに努めます。
    </p>

    <div class="policy-section">
      <h2 class="policy-h2">1. 個人情報の定義</h2>
      <p>個人情報とは、氏名・住所・電話番号・メールアドレス等、特定の個人を識別できる情報をいいます。</p>
    </div>

    <div class="policy-section">
      <h2 class="policy-h2">2. 個人情報の収集</h2>
      <p>当社は、以下の場合に個人情報を収集することがあります。</p>
      <ul>
        <li>お問い合わせフォームをご利用いただいた場合</li>
        <li>各種サービスのお申し込みをいただいた場合</li>
        <li>採用応募をいただいた場合</li>
        <li>商品・サービスのご購入・ご注文をいただいた場合</li>
      </ul>
    </div>

    <div class="policy-section">
      <h2 class="policy-h2">3. 個人情報の利用目的</h2>
      <p>収集した個人情報は、以下の目的にのみ利用します。</p>
      <ul>
        <li>お問い合わせへの回答・連絡</li>
        <li>サービスの提供およびご案内</li>
        <li>採用選考に関する連絡</li>
        <li>商品・サービスの発送・提供</li>
        <li>法令に基づく対応</li>
      </ul>
    </div>

    <div class="policy-section">
      <h2 class="policy-h2">4. 個人情報の第三者提供</h2>
      <p>当社は、以下の場合を除き、お客様の個人情報を第三者に提供しません。</p>
      <ul>
        <li>お客様の同意がある場合</li>
        <li>法令に基づく場合</li>
        <li>人の生命・身体・財産の保護のために必要な場合</li>
        <li>業務委託先に対して業務遂行上必要な範囲で提供する場合（委託先には適切な管理を義務付けます）</li>
      </ul>
    </div>

    <div class="policy-section">
      <h2 class="policy-h2">5. 個人情報の管理</h2>
      <p>
        当社は、個人情報の漏えい・滅失・毀損の防止のため、適切な安全管理措置を講じます。
        また、個人情報を取り扱う従業員に対して、適切な監督・教育を行います。
      </p>
    </div>

    <div class="policy-section">
      <h2 class="policy-h2">6. Cookieの使用について</h2>
      <p>
        当サイトでは、サービス向上・アクセス解析のためにCookie（クッキー）を使用することがあります。
        ブラウザの設定によりCookieを無効にすることも可能ですが、
        一部のサービスが利用できなくなる場合があります。
      </p>
    </div>

    <div class="policy-section">
      <h2 class="policy-h2">7. アクセス解析ツールについて</h2>
      <p>
        当サイトでは、Googleアナリティクス等のアクセス解析ツールを使用する場合があります。
        これらのツールはデータの収集のためにCookieを使用しています。
        収集されるデータは匿名であり、個人を特定するものではありません。
        詳細はGoogle社のプライバシーポリシーをご確認ください。
      </p>
    </div>

    <div class="policy-section">
      <h2 class="policy-h2">8. 個人情報の開示・訂正・削除</h2>
      <p>
        お客様ご本人から個人情報の開示・訂正・削除のご要望があった場合は、
        本人確認の上、合理的な期間内に対応いたします。
        下記お問い合わせ窓口までご連絡ください。
      </p>
    </div>

    <div class="policy-section">
      <h2 class="policy-h2">9. プライバシーポリシーの変更</h2>
      <p>
        当社は、法令の変更やサービス内容の変更に応じて、
        本ポリシーを予告なく改定することがあります。
        改定後のポリシーは当サイトに掲載した時点から効力を生じるものとします。
      </p>
    </div>

    <div class="policy-section">
      <h2 class="policy-h2">10. お問い合わせ窓口</h2>
      <div class="policy-contact-box">
        <p><strong>株式会社ELSYS（LamuRe Group）</strong></p>
        <p>〒496-0921 愛知県愛西市大井町弥八1番地 ミワ第3ビル108</p>
        <p>
          お問い合わせ：
          <a href="<?php echo esc_url( home_url('/contact') ); ?>">
            お問い合わせフォームはこちら
          </a>
        </p>
      </div>
    </div>

    <p class="policy-date">制定日：2014年8月11日<br>最終改定日：<?php echo date('Y年m月d日'); ?></p>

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