<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>discount_calculator.php</title>
</head>
<body>
    <h2>課題1: 割引計算プログラム</h2>
 <?php
 // 変数の定義
 $original_price = 5000;
 $discount_rate = 0.20;
   
 // 計算処理
 $discount_amount = $original_price * $discount_rate;
 $final_price = $original_price - $discount_amount;

 // 計算結果の表示
 echo "元の価格: " . $original_price ."円<br>";
 echo "割引率(" . ($discount_rate * 100) . "%):<br> ";
 echo "割り引き価格: " . $discount_amount . "円<br>";
 echo "<strong>支払い金額: " . $final_price . "円</strong><br>";
?>
    <h2>課題2: 偶数・奇数判定プログラム</h2>
<?php
// 偶数・奇数の判定
$number = 7;

if ($number % 2 == 0) {
    echo "$number は偶数です";
} else {
    echo "$number は奇数です";  // 出力される
}
?>
    <h2>課題3: 複数条件の判定</h2>
<?php
// 変数の定義
$age = 25;
$is_member = true;
$is_student = false;

// 条件1: 18歳以上かつ会員
if ($age >= 18 && $is_member) {
    echo "割引が適用されます<br>"; // 出力される
}

// 条件2: 65歳以上または学生
if ($age >= 65 || $is_student) {
    echo "シニア・学生割引が適用されます<br>";
}
?>
    
    <h2>課題4: 複合代入子演算の練習</h2>
<?php
// 変数の定義
$score = 100;
$itemsA = 2;

// 初期スコアの表示
echo "初期スコア: " . $score . "点<br>";

// ボーナスステージクリア時の加算
$score += 50;
echo "ボーナスステージクリア: " . $score . "点<br>";

// ダメージを受桁ことによる減点
$score -= 30;
echo "受けたダメージによる減点: " . $score . "点<br>";

// スコアアイテムの使用による点数の変化
echo "スコア2倍アイテム使用: " . $itemsA . "倍<br>";

// 最終スコア表示
$total = $score * $itemsA;
echo "<strong>最終スコア: " . $total . "点</strong><br>";
?>
</body>
</html>