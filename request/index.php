<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="ja" dir="ltr">
  <head prefix="og: https://ogp.me/ns#">
    <!-- Google Tag Manager -->
    <script>
      (function (w, d, s, l, i) {
        w[l] = w[l] || [];
        w[l].push({ "gtm.start": new Date().getTime(), event: "gtm.js" });
        var f = d.getElementsByTagName(s)[0],
          j = d.createElement(s),
          dl = l != "dataLayer" ? "&l=" + l : "";
        j.async = true;
        j.src = "https://www.googletagmanager.com/gtm.js?id=" + i + dl;
        f.parentNode.insertBefore(j, f);
      })(window, document, "script", "dataLayer", "GTM-KG4X4G");
    </script>
    <!-- End Google Tag Manager -->
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('mail_form');
        form.addEventListener('submit', function(event) {
          const userName = document.getElementById('i_userName').value.trim();
          const companyName = document.getElementById('i_companyName').value.trim();
          const tel = document.getElementById('i_tel').value.trim();
          const mailaddress = document.getElementById('i_mailaddress').value.trim();
          const policy = document.getElementById('i_policy');

          if (userName == "" || companyName == "" || tel == "" || mailaddress == "") {
            event.preventDefault();  // フォーム送信をキャンセル
            alert('必須欄を入力してください。');
            return;
          }
          if (policy.checked !== true) {
            event.preventDefault();  // フォーム送信をキャンセル
            alert('プライバシーポリシーを確認してください。');
            return;
          }

          // バリデーション全通過後にinput hiddenを追加
    			const hiddenInput = document.createElement('input');
    			hiddenInput.type = 'hidden';
    			hiddenInput.name = 'js_check';
    			hiddenInput.value = 'true';
    			form.appendChild(hiddenInput);

        });
      });
    </script>
    <meta charset="UTF-8" />
    <title>生成AIを導入・ビジネスに最適な生成AIソリューションを提供 | CLINKS株式会社</title>
    <meta name="viewport" content="width=device-width,initial-scale=1.0" />
    <meta name="keywords" content="ITアウトソーシング,CLINKS,クリンクス,くりんくす,シーリンクス"/>
    <meta
      name="description"
      content="アプリ開発とWebシステム開発・ITエンジニア派遣のCLINKS（クリンクス）株式会社。CLINKS（クリンクス）株式会社は、「技術力と実績に基づいた提案力」を強みとするシステム開発会社（スマートフォンアプリ開発・webシステム開発）です。"
    />
    <!-- Open Graph Protocol -->
    <meta property="og:title" content="スマートフォンアプリ受託開発のCLINKS" />
    <meta property="og:site_name" content="CLINKSの受託開発実績のご案内" />
    <meta
      property="og:description"
      content="CLINKSは「技術力と実績に基づいた提案力」を強みとするシステム開発会社（スマートフォンアプリ開発・webシステム開発）です"
    />
    <meta property="og:url" content="https://www.clinks.jp/et-lp/" />
    <meta
      property="og:image"
      content="https://www.clinks.jp/et-lp/img/ogp.png"
    />
    <meta property="og:type" content="website" />
    <link rel="shortcut icon" href="https://www.clinks.jp/favicon.ico" />
    <link rel="stylesheet" href="/ai-development-lp/css/style.css" />
    <link rel="stylesheet" href="/ai-development-lp/css/mailform.css" />
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.4/css/all.css" />
<script type="text/javascript">
    (function(c,l,a,r,i,t,y){
        c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
        t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
        y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
    })(window, document, "clarity", "script", "urerqu3dhl");
</script>
  </head>
  <body>



  <!-- ヘッダー -->    
    <?php
      $nav_items = [
        ['label' => '当社の強み', 'href' => '/ai-development-lp/#strengths', 'target' => '_blank'],
        ['label' => '開発ステップ', 'href' => '/ai-development-lp/#steps', 'target' => '_blank'],
        ['label' => '事例・実績', 'href' => '/ai-development-lp/#cases', 'target' => '_blank'],
        ['label' => '支援内容', 'href' => '/ai-development-lp/#support', 'target' => '_blank'],
        ['label' => '課題と解決策', 'href' => '/ai-development-lp/#problems', 'target' => '_blank'],
        ['label' => '在籍人材', 'href' => '/ai-development-lp/#talent', 'target' => '_blank'],
      ];
    ?>
    <header class="site-header scroll">
      <div class="container header-inner">
        <div class="logo-wrap">
          <a href="/ai-development-lp/" target="_blank" class="logo-link" aria-label="ホーム">
            <img src="/ai-development-lp/img/logo.svg" alt="CLINKS" class="logo">
          </a>
        </div>

        <nav class="global-nav" aria-label="サイトナビゲーション">
          <ul class="nav-list">
            <?php foreach ($nav_items as $item): ?>
              <li class="nav-item">
                <a href="<?php echo htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8'); ?>"
                  <?php if (!empty($item['target'])): ?>
                    target="<?php echo htmlspecialchars($item['target'], ENT_QUOTES, 'UTF-8'); ?>"
                    rel="noopener noreferrer"
                  <?php endif; ?>
                >
                  <?php echo htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8'); ?>
                </a>
              </li>
            <?php endforeach; ?>          
          </ul>
        </nav>

        <div class="header-actions">
          <a class="btn header-btn" href="/ai-development-lp/request/"  target="_blank">資料請求</a>
          <a class="btn header-btn" href="/ai-development-lp/#mail_form"  target="_blank">お問い合わせ</a>
        </div>
      </div>
    </header>

    <div class="form-wrapper">

      <div class="form-intro">
        <div class="title">
          <h2>開発実績資料</h2>
        </div>
        <div class="intro-text">
          <p>資料請求だけ、情報収集だけでも大歓迎！</p>
          <p>開発実績や運用保守実績をまとめてご確認</p>
          <p>いただけます。</p>
        </div>
          <img src="/ai-development-lp/img/dl_ai_contents.png" alt="開発実績資料">
      </div>

      <!-- 資料ダウンロードフォーム -->
      <div class="form-main">
        <?php
	        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
	      ?>
        <form action="send.php" method="post" id="mail_form">
          <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token'] ?>">
          <input type="hidden" name="page_referer" id="page_referer" value="">
					<script>document.getElementById('page_referer').value = document.referrer;</script>
          <h1 class="main-title form">資料ダウンロードフォーム</h1>
          <h4>各項目を記入の上「送信する」ボタンをクリックしてください</h4>
          <dl>
            <dt><i><span class="required">必須</span></i>お名前</dt>
            <dd>
              <input id="i_userName" type="text" name="name_1" value="" placeholder="田中太郎" />
            </dd>
          </dl>
          <dl>
            <dt><i><span class="required">必須</span></i>会社名</dt>
            <dd>
              <input id="i_companyName" type="text" name="company" value="" placeholder="○○株式会社" />
            </dd>
          </dl>
          <dl>
            <dt><i><span class="required">必須</span></i>電話番号</dt>
            <dd>
              <input id="i_tel" type="tel" name="phone" value="" placeholder="03-0000-0000" />
            </dd>
          </dl>
          <dl>
            <dt><i><span class="required">必須</span></i>メールアドレス</dt>
            <dd>
              <input
                id="i_mailaddress"
                type="email"
                name="mailaddress"
                value=""
                placeholder="clinks@example.com"
              />
            </dd>
          </dl>
          <dl class="last policy">
            <dt><i></i>プライバシーポリシーに同意</dt>
            <div class="c-form__atte">
              <p>
                取得しました個人情報は、お問い合わせいただいた内容に関するご回答をさせていただくために利用いたします。また営業情報の提供のため利用する場合があります。ご提供いただきました個人情報を、ご本人の同意なく第三者へ委託・提供いたしません。ご自身の個人情報について利用目的の通知、開示、内容の訂正、追加又は削除、利用の停止、第三者への提供の停止に関する権利を保有しています（法令に定めがある場合を除く）。これらの権利行使については、下記連絡先へお申し出ください。今回、弊社に個人情報をご提供いただくことについては任意です。ただし、個人情報をいただけない場合、弊社は前述の利用目的を遂行することが出来なくなります。なお、本人が容易に認識できない方法によって個人情報を取得することはありません。以上の内容にご同意の上、お問い合わせください。
              </p>
              <p>
                当社<a href="../../policy/" target="_blank">プライバシーポリシー</a>について<br>
                当社は、個人情報を適正に取り扱うとともに、安全管理について適切な措置を講じます。<br>
              </p>
            </div>
            <div class="check-pol">
              <input id="i_policy" type="checkbox" 
              />
              <a href="https://www.clinks.jp/policy/" target="_blank">
                プライバシーポリシー
              </a>
              に同意する  
            </div>        
          </dl>
          <div class="submit-btn form">
            <button type="submit" class="send-btn form">
              送信する
            </button>
            <div class="arrow">
              <span class="submit-arrow">→</span>
            </div>
          </div>

    </form>
    </div>

    </div>

		<aside class="p-sep-contact-set">
			<div class="c-inner">
				<div class="p-sep-contact-set__contain">
					<div class="p-sep-contact-set__item">
						<div class="c-cta-contact">
							<div class="c-cta-contact__contain">
								<p class="c-cta-contact__ttl">
									メールでのお問い合わせはこちら
								</p>
								<div class="c-cta-contact__pu">
									<p class="c-cta-contact__pu-txt">
										<a href="mailto:cl-info@clinks.jp">cl-info@clinks.jp</a>
									</p>
								</div>
							</div>
						</div>
					</div>
					<div class="p-sep-contact-set__item">
						<div class="c-cta-contact">
							<div class="c-cta-contact__contain">
								<p class="c-cta-contact__ttl">
									お電話でのお問い合わせはこちら
								</p>
								<div class="c-cta-contact__pu">
									<p class="c-cta-contact__pu-txt">
										<a href="tel:0362628135">03-6262-8135</a>
									</p>
								</div>
								<p class="c-cta-contact__txt">【受付時間】 平日:10:00 ～ 19:00</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</aside>

        <footer>
          <section>
            <a
              href="https://www.clinks.jp/"
              target="_blank"
            >
            <img src="/ai-development-lp/img/clinks_logo_white.png" alt="CLINKS" class="logo"
            /></a>
            <p class="copyright">
              &copy;2025&nbsp;<a href="https://www.clinks.jp/" target="_blank"
                >CLINKS Co., Ltd.</a
              >&nbsp;All Rights Reserved.
            </p>
          </section>
        </footer>

    <div id="page-top"><a href="#"></a></div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="js/mailform-js.php"></script>
  </body>
</html>
