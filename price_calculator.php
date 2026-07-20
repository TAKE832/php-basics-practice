<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>7-1-6_hands-on-practice.php</title>
</head>
<body>
<?php
$product_name = "ノートパソコン"; // 商品名
$price = 80000; // 価格
$quantity = 2; // 個数
$tax_rate = 0.1; // 消費税率

// 小計の計算
$subtotle = $price * $quantity;

// 消費税率の計算
$tax_amoust = $subtotle * $tax_rate; // 消費税の計算

// 合計金額の計算
$totle = $subtotle + $tax_amoust; // 合計金額の計算

echo "商品名: " . $product_name . "<br>"; // 商品名の表示 
echo "単価: " . $price . "円" . "<br>"; // 単価の表示  
echo "数量: " . $quantity . "個" . "<br>"; // 数量の表示 
echo "小計: " . $subtotle . "円" . "<br>"; // 小計の表示
echo "消費税(" . ($tax_rate * 100) . "%): " . $tax_amoust . "円" . "<br>"; // 消費税分の価格の表示 
echo "<strong>合計金額: " . $totle . "円</strong>" . "<br>"; // 合計金額の価格の表示 
?>
</body>
</html>