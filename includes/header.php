<?php
/** Shared site header. Expects $profile to be available. */
if (!isset($profile)) {
    require_once __DIR__ . '/data.php';
    $profile = get_content()['profile'];
}
$config = require __DIR__ . '/../config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($config['app']['name']) ?></title>
<meta name="description" content="<?= e($config['app']['description']) ?>">
<meta name="author" content="<?= e($profile['full_name']) ?>">
<meta name="theme-color" content="#080B14">

<meta property="og:type" content="website">
<meta property="og:title" content="<?= e($config['app']['name']) ?>">
<meta property="og:description" content="<?= e($config['app']['description']) ?>">
<meta property="og:image" content="<?= e($profile['photo']) ?>">
<meta name="twitter:card" content="summary_large_image">

<link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='24' fill='%237C3AED'/><text x='50' y='68' font-size='46' font-family='Arial' font-weight='bold' fill='white' text-anchor='middle'>AW</text></svg>">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" referrerpolicy="no-referrer">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="page-noise" aria-hidden="true"></div>
<div class="scroll-progress" id="scrollProgress"></div>

<header class="navbar" id="navbar">
    <div class="container nav-inner">
        <a href="#home" class="logo" aria-label="<?= e($profile['full_name']) ?> — home">
            AW<span>.</span>
        </a>

        <nav class="nav-links" id="navLinks" aria-label="Main navigation">
            <a href="#home" class="active">Home</a>
            <a href="#about">About</a>
            <a href="#skills">Skills</a>
            <a href="#services">Services</a>
            <a href="#projects">Projects</a>
            <a href="#experience">Experience</a>
            <a href="#education">Education</a>
            <a href="#contact">Contact</a>
        </nav>

        <div class="nav-right">
            <a href="#contact" class="btn btn-sm btn-primary nav-cta">Hire Me</a>
            <button class="burger" id="burger" aria-label="Toggle menu" aria-expanded="false" aria-controls="navLinks">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>

<main>
