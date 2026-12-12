<?php
$pageTitle = "Home";
$currentPage = "home";
include "includes/header.php";
?>

<!-- HERO SECTION -->
<header class="hero">
    <div class="container">
        <h1 class="hero-title">Leave the city.<br>Start a farm.</h1>
        <p class="hero-text">
            You inherit your grandfather's old farm in Stardew Valley.
            There is no deadline and no one is rushing you. Plant crops, make friends,
            and build a new life at your own pace.
        </p>
        <a href="why-play.php" class="btn btn-farm btn-lg">Why You Should Play</a>
        <a href="gameplay.php" class="btn btn-outline-light btn-lg ms-2">See Gameplay</a>
    </div>
</header>

<!-- QUICK PREVIEW SECTION -->
<section class="section">
    <div class="container">
        <h2 class="section-title text-center">A Day in the Valley</h2>
        <p class="section-sub text-center">Every day in the game, you decide what to do.</p>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card info-card h-100">
                    <img src="images/gallery-animals.jpg" class="card-img-top home-img" alt="Farm animals and crops">
                    <div class="card-body">
                        <h3 class="card-title h5">Grow your farm</h3>
                        <p class="card-text">
                            Plant seeds, water your crops, and harvest them when they are ready.
                            Later, you can raise chickens, cows, and more.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card info-card h-100">
                    <img src="images/gallery-festival.jpg" class="card-img-top home-img" alt="A town festival">
                    <div class="card-body">
                        <h3 class="card-title h5">Meet the town</h3>
                        <p class="card-text">
                            Talk to the villagers, give them gifts, and join town festivals.
                            You can even fall in love and get married.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card info-card h-100">
                    <img src="images/gallery-mines.jpg" class="card-img-top home-img" alt="Inside the mines">
                    <div class="card-body">
                        <h3 class="card-title h5">Explore the mines</h3>
                        <p class="card-text">
                            Go underground to dig for ores and gems, and fight monsters
                            to bring back rare items for your farm.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CALL TO ACTION SECTION -->
<section class="section cta-band">
    <div class="container text-center">
        <h2 class="section-title">Ready to meet your new neighbors?</h2>
        <p class="mb-4">Learn what the game is about and why so many players love it.</p>
        <a href="about.php" class="btn btn-farm btn-lg">Learn More</a>
    </div>
</section>

<?php include "includes/footer.php"; ?>