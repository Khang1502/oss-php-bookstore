<?php

$books = [
    ['title' => 'Lap trinh PHP co ban', 'author' => 'Nguyen Van A', 'price' => 85000],
    ['title' => 'Python cho nguoi moi', 'author' => 'Tran Thi B', 'price' => 120000],
    ['title' => 'Docker thuc hanh', 'author' => 'Le Van C', 'price' => 150000],
    
];
?>
<!doctype html>
<html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>PHP Bookstore</title>
<style>body{margin:0;font:16px Arial;background:#f4f6f9;color:#243044}header{padding:35px 7%;background:#192f55;color:white}main{padding:30px 7%}section{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:18px}.book{padding:24px;border-radius:12px;background:#fff;box-shadow:0 4px 15px #0001}.price{font-weight:bold;color:#18754b}</style>
</head><body><header><h1>Bookstore - Cap nhat tu GitHub Actions - Gia Khang - Ca 4</h1><p>Website PHP thuc hanh CI/CD tren GitHub</p></header><main><h2>Danh muc sach</h2><section>
<?php foreach ($books as $book): ?>
<article class="book"><h3><?= htmlspecialchars($book['title'], ENT_QUOTES, 'UTF-8') ?></h3><p>Tac gia: <?= htmlspecialchars($book['author'], ENT_QUOTES, 'UTF-8') ?></p><p class="price"><?= number_format($book['price'], 0, ',', '.') ?> VND</p></article>
<?php endforeach; ?>
</section></main></body></html>
