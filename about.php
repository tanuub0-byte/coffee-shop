<?php
require_once 'config.php';
$page_title = 'About Us';
include 'includes/header.php';
?>

<div class="container" style="margin-top: 120px; margin-bottom: 80px;">
    <h1 class="section-title">About COFFEE HEAVEN LOUNGE</h1>
    
    <div class="row g-4 align-items-center mb-5">
        <div class="col-lg-6">
            <div class="glass-card">
                <img src="assets/images/about-coffee.jpg" alt="About Us" class="img-fluid rounded">
            </div>
        </div>
        <div class="col-lg-6">
            <h2 style="color: var(--emerald-green);">Our Story</h2>
            <p class="lead">Where Luxury Meets Coffee Excellence</p>
            <p>Founded in 2020, AURÉLIA COFFEE LOUNGE was born from a passion for exceptional coffee and a commitment to creating memorable experiences. We believe that every cup of coffee should be a moment of luxury, a pause in your busy day to savor something truly special.</p>
            <p>Our name, Aurélia, derives from the Latin word for "golden," reflecting our dedication to sourcing only the finest, most precious coffee beans from around the world. Each bean is carefully selected, expertly roasted, and crafted with precision to deliver an unparalleled coffee experience.</p>
        </div>
    </div>
    
    <div class="row g-4 mb-5">
        <div class="col-lg-4">
            <div class="glass-card text-center">
                <i class="fas fa-leaf" style="font-size: 3rem; color: var(--gold); margin-bottom: 20px;"></i>
                <h4 style="color: var(--emerald-green);">Sustainable Sourcing</h4>
                <p>We partner directly with coffee farmers who share our commitment to sustainability and ethical practices. Every purchase supports fair trade and environmental conservation.</p>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="glass-card text-center">
                <i class="fas fa-award" style="font-size: 3rem; color: var(--gold); margin-bottom: 20px;"></i>
                <h4 style="color: var(--emerald-green);">Premium Quality</h4>
                <p>Our master roasters bring decades of experience, ensuring each batch meets our exacting standards. We never compromise on quality.</p>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="glass-card text-center">
                <i class="fas fa-heart" style="font-size: 3rem; color: var(--gold); margin-bottom: 20px;"></i>
                <h4 style="color: var(--emerald-green);">Crafted with Love</h4>
                <p>Every cup is prepared with care and attention to detail. We're not just serving coffee; we're creating moments of joy.</p>
            </div>
        </div>
    </div>
    
    <div class="glass-card" style="background: linear-gradient(135deg, var(--emerald-green), var(--matte-black)); color: white; padding: 60px;">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h2 style="color: var(--gold);">Our Mission</h2>
                <p class="lead">To elevate the coffee experience by combining exceptional quality, sustainable practices, and unparalleled customer service.</p>
                <p>We're committed to making every interaction with AURÉLIA a luxurious experience, from the moment you browse our collection to the first sip of your perfectly crafted beverage.</p>
            </div>
            <div class="col-lg-4 text-center">
                <i class="fas fa-coffee" style="font-size: 6rem; color: var(--gold); opacity: 0.3;"></i>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
