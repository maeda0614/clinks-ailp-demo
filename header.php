<?php
// header.php - デスクトップ専用ヘッダー
$nav_items = [
    ['label' => '当社の強み', 'href' => '#strengths'],
    ['label' => '開発ステップ', 'href' => '#steps'],
    ['label' => '事例・実績', 'href' => '#cases'],
    ['label' => '支援内容', 'href' => '#support'],
    ['label' => '課題と解決策', 'href' => '#problems'],
    ['label' => '在籍人材', 'href' => '#talent'],
];
?>
<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="/ai-development-lp/css/style.css">
  <title>サイトタイトル</title>
</head>
<body>
<header class="site-header">
  <div class="container header-inner">
    <div class="logo-wrap">
      <a href="/" class="logo-link" aria-label="ホーム">
        <img src="/ai-development-lp/img/logo.svg" alt="CLINKS" class="logo">
      </a>
    </div>

    <nav class="global-nav" aria-label="サイトナビゲーション">
      <ul class="nav-list">
        <?php foreach ($nav_items as $item): ?>
          <li class="nav-item"><a href="<?php echo htmlspecialchars($item['href']); ?>"><?php echo htmlspecialchars($item['label']); ?></a></li>
        <?php endforeach; ?>
      </ul>
    </nav>

    <div class="header-actions">
      <a class="btn header-btn" href="/request">資料請求</a>
      <a class="btn header-btn" href="/contact">お問い合わせ</a>
    </div>
  </div>
</header>
</body>
</html>