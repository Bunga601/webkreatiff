<?php require_once __DIR__.'/config.php'; ?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=isset($title)?e($title).' | ':''?>WebKreatif</title><meta name="description" content="Jasa pembuatan dan pengembangan website WebKreatif."><link rel="stylesheet" href="assets/style.css"></head><body>
<header class="header"><div class="nav wrap"><a class="brand" href="index.php"><span class="logo">W<span>K</span></span><span>Web<span class="accent">Kreatif</span><small>Jasa Pembuatan & Pengembangan Website</small></span></a>
<button class="menu" onclick="document.querySelector('.links').classList.toggle('show')">☰</button><nav class="links"><a href="index.php">Beranda</a><a href="layanan.php">Layanan</a><a href="harga.php">Paket Harga</a><a href="portofolio.php">Portofolio</a><a href="tentang.php">Tentang</a><a class="nav-cta" href="konsultasi.php">Konsultasi</a></nav></div></header>
<main>
