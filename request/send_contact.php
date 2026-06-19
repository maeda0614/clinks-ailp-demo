<?php
	session_start();

$name = filter_var($_POST["name_1"], FILTER_SANITIZE_STRING);
$companyname = filter_var($_POST["company"], FILTER_SANITIZE_STRING);
$tel = filter_var($_POST["phone"], FILTER_SANITIZE_NUMBER_INT);
$userMailaddress = filter_var($_POST["mailaddress"], FILTER_SANITIZE_EMAIL);
$contact = isset($_POST["contact"]) ? filter_var($_POST["contact"], FILTER_SANITIZE_STRING) : "";
$consultation = "未選択";
if (!empty($_POST["consultation"]) && is_array($_POST["consultation"])) {
	$consultationItems = array_map(function($item) {
		return filter_var($item, FILTER_SANITIZE_STRING);
	}, $_POST["consultation"]);
	$consultation = implode("、", $consultationItems);
}

$to = $userMailaddress;
$toForAdmin = "cl-info@clinks.jp";
$subject = "【CLINKS株式会社】お問い合わせいただきありがとうございます";
$subjectForAdmin = "【AI開発LP】お問い合わせがありました。"; 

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
この度は、CLINKSのAI開発へお問い合わせいただき、ありがとうございます。

以下内容でお問い合わせ受付いたしました。
お送りいただいた内容を確認後、担当部署よりご連絡いたします。
弊社営業日や内容により多少のお時間をいただく場合もございますので、あらかじめご了承ください。

お名前: {$name}
会社名: {$companyname}
電話番号: {$tel}
メールアドレス: {$userMailaddress}
ご相談内容: {$consultation}
ご質問・ご要望: {$contact}

本メールは自動送信しております。
ご不明点等がございましたら、下記までお気軽にお問い合わせください。
──────────────────────────────────────
CLINKS株式会社
（お問い合わせ先）
メール：cl-info@clinks.jp
URL：https://www.clinks.jp/contact/
──────────────────────────────────────
";

$messageForAdmin = "
AI開発LP（https://www.clinks.jp/ai-development-lp）からお問い合わせがありました。
お問い合わせの内容は以下の通りです。
-----------------------------------------------------------------------------------
【お名前】
{$name}
【会社名】
{$companyname}
【電話番号】
{$tel}
【メールアドレス】
{$userMailaddress}
【ご相談内容】
{$consultation}
【ご質問・ご要望】
{$contact}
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
    header("Location: /ai-development-lp/thanks.php");
    exit;
} else {
    header("Location: /ai-development-lp/index.php");
    exit;
}
