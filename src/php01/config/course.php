<?php
$company = $_POST['company'] ?? $_GET['company'] ?? '';
$company = htmlspecialchars($company, ENT_QUOTES);

if ($company !== '') {
    echo "会社名は「{$company}」ですね。";
} else {
    echo "会社名を入力してください。";
}
?>
