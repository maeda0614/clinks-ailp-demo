<?php
	session_start();

$name = filter_var($_POST["name_1"], FILTER_SANITIZE_STRING);
$companyname = filter_var($_POST["company"], FILTER_SANITIZE_STRING);
$tel = filter_var($_POST["phone"], FILTER_SANITIZE_NUMBER_INT);
$userMailaddress = filter_var($_POST["mailaddress"], FILTER_SANITIZE_EMAIL);

$to = $userMailaddress;
$toForAdmin = "cl-info@clinks.jp";
$subject = "【CLINKS株式会社】資料請求を受け付けました";
$subjectForAdmin = "【AI開発LP】資料請求がありました。"; 

# 管理者へのメールに付与する、送信者の追加情報
$sendTime       = (new DateTime('now', new DateTimeZone('Asia/Tokyo')))->format('Y年m月d日　H時i分s秒');
$senderIP       = $_SERVER['REMOTE_ADDR'] ?? '取得不可';
$senderHost     = @gethostbyaddr($senderIP) ?: '取得不可';
$senderBrowser  = $_SERVER['HTTP_USER_AGENT'] ?? '取得不可';
$inputCheck     = (isset($_POST['js_check']) && $_POST['js_check'] === "true") ? '送信前の入力チェックは正常に動作しました。' : '送信前の入力チェックは動作しませんでした。';
$formURL        = $_SERVER['HTTP_REFERER'] ?? '取得不可';
$refererURL     = isset($_POST['page_referer']) ? filter_var($_POST['page_referer'], FILTER_SANITIZE_URL) : '取得不可';

if (empty($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'],$_POST['csrf_token'])) {
	$csrfViolation = true;
}else {
	$csrfViolation = false;
}

if ($csrfViolation) {
    header("Location: index.php");
    exit;
}

$message = "
この度は、CLINKS株式会社の資料をご請求いただき、誠にありがとうございます。

ご入力いただいた内容を確認のうえ、担当者より改めて資料をお送りいたします。
恐れ入りますが、今しばらくお待ちください。

本メールは自動送信しております。
ご不明点等がございましたら、下記までお気軽にお問い合わせください。

お名前: {$name}
会社名: {$companyname}
電話番号: {$tel}
メールアドレス: {$userMailaddress}

──────────────────────────────────────
CLINKS株式会社
（お問い合わせ先）
メール：cl-info@clinks.jp
URL：https://www.clinks.jp/contact/
──────────────────────────────────────
";

$messageForAdmin = "
AI開発LP（https://www.clinks.jp/ai-development-lp）から資料請求がありました。
内容をご確認のうえ、担当者にて資料送付・ご対応をお願いいたします。
内容は以下の通りです。
-----------------------------------------------------------------------------------
【お名前】
{$name}
【会社名】
{$companyname}
【電話番号】
{$tel}
【メールアドレス】
{$userMailaddress}
-----------------------------------------------------------------------------------
【送信時刻】
{$sendTime}
【送信者のIPアドレス】
{$senderIP}
【送信者のホスト名】
{$senderHost}
【送信者のブラウザ】
{$senderBrowser}
【送信前の入力チェック】
{$inputCheck}
【メールフォームのURL】
{$formURL}
【メールフォームのページの直前に見たURL】
{$refererURL}
";


mb_language("Japanese");
mb_internal_encoding("UTF-8");

$head  = "From: cl-info@clinks.jp\r\n";
$head .= "MIME-Version: 1.0\r\n";
$head .= "Content-Type: text/plain; charset=UTF-8\r\n";
$head .= "Content-Transfer-Encoding: 8bit\r\n";

// 本文はそのまま送る
$result      = mb_send_mail($to, $subject, $message, $head);
$resultAdmin = mb_send_mail($toForAdmin, $subjectForAdmin, $messageForAdmin, $head);

if ($result == TRUE) {
    session_destroy();
    header("Location: thanks/thanks.php");
    exit;
} else {
    header("Location: /ai-development-lp/index.php");
    exit;
}
