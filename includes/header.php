<?php
require_once __DIR__ . '/../config.php';
$page=$page??'Home';
$title=$title??($page.' | Cobra Surf School — Weligama, Sri Lanka');
$description=$description??'Book surf lessons in Weligama, Sri Lanka with the local team at Cobra Surf School. Beginner lessons, surf coaching and guided south-coast surf tours.';
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? '';
$path = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
$canonical = $host ? $scheme.'://'.$host.$path : '';
$siteUrl = $host ? $scheme.'://'.$host : '';
$structured = [
  '@context'=>'https://schema.org', '@type'=>'SportsActivityLocation', 'name'=>SITE_NAME,
  'alternateName'=>'Cobra Surf School', 'description'=>$description, 'email'=>CONTACT_EMAIL,
  'telephone'=>PHONE, 'url'=>$siteUrl ?: null, 'image'=>$siteUrl ? $siteUrl.'/assets/img/cobra-logo.webp' : null,
  'address'=>['@type'=>'PostalAddress','addressLocality'=>'Weligama','addressRegion'=>'Southern Province','addressCountry'=>'LK'],
  'openingHoursSpecification'=>[['@type'=>'OpeningHoursSpecification','dayOfWeek'=>['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'],'opens'=>'06:00','closes'=>'18:00']],
  'areaServed'=>['@type'=>'Place','name'=>'Weligama and Sri Lanka’s South Coast'], 'priceRange'=>'$20–$80'
];
$structured=array_filter($structured, fn($v)=>$v!==null);
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="description" content="<?=e($description)?>"><meta name="robots" content="index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1"><meta name="theme-color" content="#f1eee7"><meta property="og:type" content="website"><meta property="og:site_name" content="Cobra Surf School"><meta property="og:title" content="<?=e($title)?>"><meta property="og:description" content="<?=e($description)?>"><meta property="og:image" content="<?=e(($siteUrl ?: '').'/assets/img/photo-13.jpg')?>"><meta name="twitter:card" content="summary_large_image"><meta name="twitter:title" content="<?=e($title)?>"><meta name="twitter:description" content="<?=e($description)?>"><?php if($canonical): ?><link rel="canonical" href="<?=e($canonical)?>"><?php endif; ?><title><?=e($title)?></title><script type="application/ld+json"><?=json_encode($structured, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE)?></script><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800;900&family=Manrope:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@1,500;1,600&display=swap" rel="stylesheet"><link rel="icon" type="image/png" sizes="32x32" href="assets/img/favicon.png"><link rel="shortcut icon" href="assets/img/favicon.png"><link rel="apple-touch-icon" href="assets/img/cobra-logo.webp"><link rel="stylesheet" href="assets/css/style.css"></head><body>
<div class="preloader" aria-hidden="true"><img src="assets/img/cobra-logo.webp" alt=""><span>FIND YOUR FLOW</span><i></i></div><div class="cursor-glow"></div>
<header class="site-header"><a class="brand" href="index.php"><img src="assets/img/cobra-logo.webp" alt="Cobra Surf School"><span>COBRA<small>SURF SCHOOL · SRI LANKA</small></span></a><button class="menu-toggle" aria-label="Open navigation" aria-expanded="false"><span></span><span></span></button><nav class="main-nav"><a class="<?=$page==='Home'?'active':''?>" href="index.php">Home</a><a class="<?=$page==='About'?'active':''?>" href="about.php">Our story</a><a class="<?=$page==='Experiences'?'active':''?>" href="services.php">Experiences</a><a class="<?=$page==='Packages'?'active':''?>" href="pricing.php">Lessons</a><a class="<?=$page==='Surf Tour'?'active':''?>" href="tours.php">Surf tours</a><a class="<?=$page==='Cafe'?'active':''?>" href="cafe.php">Cobra Cafe</a><a class="<?=$page==='Gallery'?'active':''?>" href="gallery.php">Gallery</a><a class="<?=$page==='Instructors'?'active':''?>" href="instructors.php">Instructors</a><a class="<?=$page==='Contact'?'active':''?>" href="contact.php">Contact</a></nav><a class="nav-cta" href="<?=wa_link('Hi Cobra Surf School! I would like to book a surf session.')?>" target="_blank" rel="noopener">LET'S SURF <b>↗</b></a></header><main>
