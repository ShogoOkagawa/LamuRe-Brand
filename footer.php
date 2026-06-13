<!-- ======================================================
     FOOTER footer.php
     ====================================================== -->
<footer class="ftr">
  <div class="ftr-up">
    <div>
           <div class="ftr-logo"><span class="sc">✂</span><span class="t">LamuRe</span></div>
           <p class="ftr-tag">
             <?php echo esc_html(lamure_get_footer_catch()); ?><br>
             Beauty that moves your life.
           </p>
           <div class="ftr-sns">
             <?php
             $sns_list = [
               "instagram" => "IG",
               "twitter" => "TW",
               "youtube" => "YT",
               "line" => "LN",
             ];
             foreach ($sns_list as $platform => $label):
               $url = lamure_get_sns_url($platform);
               if ($url): ?>
               <a class="fsns" href="<?php echo esc_url($url); ?>"
                  target="_blank" rel="noopener" aria-label="<?php echo esc_attr(
                    $label,
                  ); ?>">
                 <?php echo esc_html($label); ?>
               </a>
             <?php endif;
             endforeach;
             ?>
           </div>
         </div>

         <div class="fcol">
           <p class="fcol-ttl">Navigate</p>
           <ul>
             <?php $base = esc_url(home_url("/")); ?>
             <li><a href="<?php echo $base; ?>#purpose">Philosophy</a></li>
             <li><a href="<?php echo $base; ?>#service">Service</a></li>
             <li><a href="<?php echo $base; ?>#brand">Brand</a></li>
             <li><a href="<?php echo esc_url(
               home_url("/owner"),
             ); ?>">店舗運営支援</a></li>
             <li><a href="<?php echo esc_url(
               home_url("/news"),
             ); ?>">News</a></li>
             <li><a href="<?php echo esc_url(
               home_url("/contact"),
             ); ?>">Contact</a></li>
           </ul>
         </div>

         <div class="fcol">
           <p class="fcol-ttl">Our Brands</p>
           <ul>
             <li><a href="https://lamure.store" target="_blank" rel="noopener">lamure.store</a></li>
             <li><a href="#">elfin nail salon</a></li>
             <li><a href="#">Le ciel nail salon</a></li>
             <li><a href="https://sumigurt.lamure.store" target="_blank" rel="noopener">SUMIGURT.</a></li>
             <li><a href="https://shop.beyond-elg.com"  target="_blank" rel="noopener">BEYOND</a></li>
             <li><a href="<?php echo esc_url(
               home_url("/owner"),
             ); ?>">REMENTE</a></li>
           </ul>
         </div>

         <div class="fcol">
           <p class="fcol-ttl">Company</p>
           <ul>
             <li><a href="<?php echo esc_url(
               home_url("/about"),
             ); ?>">会社概要</a></li>
             <li><a href="<?php echo esc_url(
               home_url("/privacy"),
             ); ?>">プライバシーポリシー</a></li>
             <li><a href="<?php echo esc_url(
               home_url("/legal"),
             ); ?>">特定商取引法</a></li>
             <li><a href="<?php echo esc_url(
               home_url("/recruit"),
             ); ?>">採用情報</a></li>
             <li><a href="<?php echo esc_url(
               home_url("/contact"),
             ); ?>">お問い合わせ</a></li>
           </ul>
         </div>

       </div>

       <div class="ftr-dn">
         <p class="ftr-copy">
           © <?php echo date(
             "Y",
           ); ?> LamuRe Group / 株式会社ELSYS. All Rights Reserved.
         </p>
         <div class="ftr-lks">
           <a href="<?php echo esc_url(
             home_url("/privacy"),
           ); ?>">プライバシーポリシー</a>
           <a href="<?php echo esc_url(
             home_url("/"),
           ); ?>sitemap.xml">サイトマップ</a>
    </div>
  </div>
</footer>

 <?php wp_footer(); ?>
</body>
</html>
