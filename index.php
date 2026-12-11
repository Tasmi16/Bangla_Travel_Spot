<?php
require_once __DIR__.'/includes/functions.php';
$page_title='Discover Bangladesh';
require __DIR__.'/includes/header.php';
?>
<section class="hero" style="background-image:linear-gradient(180deg,rgba(4,32,28,.18) 0%,rgba(4,32,28,.32) 36%,rgba(4,32,28,.68) 100%),url('https://images.unsplash.com/photo-1470770841072-f978cf4d019e?w=2000&auto=format&fit=crop')">
    <div class="hero-content">
        <span class="eyebrow"><span aria-hidden="true">✦</span> A journey through the green delta</span>
        <h1>Discover the Beauty of<strong>Bangladesh</strong></h1>
        <p>Explore the beauty, culture and hidden gems of Bangladesh.<br class="desktop-only"> Start planning your next journey.</p>
        <div class="hero-search">
            <span class="hero-search-icon" aria-hidden="true">⌕</span>
            <span style="flex:1;color:var(--muted);font-size:13px;text-align:left">Ready for your next adventure?</span>
            <a class="btn btn-primary" href="<?=url('auth/register.php')?>">Get started</a>
        </div>
    </div>
</section>
<section class="section" id="popular">
    <div class="section-heading">
        <div>
            <h2>Popular Destinations</h2>
            <p>A glimpse of the places that make Bangladesh unforgettable.</p>
        </div>
    </div>
    <div class="card-grid">
        <article class="place-card">
            <div class="place-image"><img src="https://images.unsplash.com/photo-1500375592092-40eb2168fd21?w=900&auto=format&fit=crop" alt="Sea waves along a sandy beach"></div>
            <div class="place-info"><h3>Cox's Bazar</h3><p>Sea, sand and a long stretch of coastline</p></div>
        </article>
        <article class="place-card">
            <div class="place-image"><img src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=900&auto=format&fit=crop" alt="Green mountains beneath a cloudy sky"></div>
            <div class="place-info"><h3>Sajek Valley</h3><p>Quiet hills and wide-open views</p></div>
        </article>
        <article class="place-card">
            <div class="place-image"><img src="https://images.unsplash.com/photo-1511497584788-876760111969?w=900&auto=format&fit=crop" alt="Sunlight filtering through a green forest"></div>
            <div class="place-info"><h3>The Sundarbans</h3><p>A remarkable mangrove forest</p></div>
        </article>
        <article class="place-card">
            <div class="place-image"><img src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?w=900&auto=format&fit=crop" alt="A scenic green landscape at sunrise"></div>
            <div class="place-info"><h3>Rangamati</h3><p>Green landscapes and peaceful lakes</p></div>
        </article>
    </div>
</section>
<section class="feature-band">
    <div>
        <span class="eyebrow">Your next adventure</span>
        <h2>Find a place that feels like nowhere else.</h2>
        <p>From quiet beaches to green hills and historic landmarks, discover the beauty of Bangladesh.</p>
        <a class="btn btn-white" href="<?=url('auth/register.php')?>">Create your account</a>
    </div>
    <div class="feature-stat"><strong>64</strong><span>Districts to discover</span></div>
</section>
<?php require __DIR__.'/includes/footer.php'; ?>
