<?php
require_once 'config.php';
require_once 'setup_admin.php';
$page_title = 'CINEMA PLUS | Discover Movies';
$movies = $pdo->query('SELECT * FROM movies WHERE is_active=1 ORDER BY id DESC')->fetchAll();
include 'header.php';
?>
<section class="hero"><div class="hero-copy"><span class="eyebrow">THE BIG SCREEN EXPERIENCE</span><h1><?= tr('Stories deserve','கதைகளுக்கான') ?><br><em><?= tr('a bigger screen.','பெரிய திரை.') ?></em></h1><p><?= tr('Find your movie. Pick your seats. Make it a moment.','உங்கள் படத்தைத் தேர்ந்தெடுங்கள். இருக்கைகளை முன்பதிவு செய்யுங்கள்.') ?></p><a class="btn primary" href="#movies"><?= tr('Explore movies','படங்களைப் பார்க்க') ?> <span>→</span></a></div><div class="hero-art"><div class="ticket ticket-back"></div><div class="ticket ticket-front"><span>ADMIT ONE</span><strong>CINEMA<br>PLUS</strong><small>YOUR NIGHT. YOUR STORY.</small></div><div class="orbit"></div></div></section>
<div class="section-head" id="movies"><div><span class="eyebrow">NOW SHOWING</span><h2><?= tr('Movies on screen','திரையரங்கில்') ?></h2></div><span class="muted"><?= count($movies) ?> <?= tr('titles','திரைப்படங்கள்') ?></span></div>
<div class="movie-grid">
<?php foreach ($movies as $m): ?>
<article class="movie-card"><a href="movie.php?id=<?= (int)$m['id'] ?>" class="poster-wrap"><img src="<?= h($m['poster_url'] ?: 'https://images.unsplash.com/photo-1489599849927-2ee91d3cd3ba?w=900') ?>" alt="<?= h($m['title']) ?>"><span class="poster-overlay">VIEW DETAILS ↗</span></a><div class="movie-info"><div><h3><?= h($m['title']) ?></h3><p><?= h($m['genre']) ?> · <?= (int)$m['duration_minutes'] ?> min</p></div><span class="cert"><?= h($m['certificate']) ?></span></div><a class="btn outline full" href="movie.php?id=<?= (int)$m['id'] ?>"><?= tr('Book tickets','டிக்கெட் முன்பதிவு') ?></a></article>
<?php endforeach; ?>
<?php if (!$movies): ?><p>No movies added yet. Admin can add movies.</p><?php endif; ?>
</div>
<?php include 'footer.php'; ?>
