<?php
$pageTitle = "About";
$currentPage = "about";
include "includes/header.php";
?>

<!-- PAGE BANNER -->
<header class="page-banner">
    <div class="container">
        <h1>About the Game</h1>
        <p class="mb-0">A farm, a small town, and a fresh start.</p>
    </div>
</header>

<!-- THE STORY -->
<section class="section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-md-6">
                <h2 class="feature-title">The Story</h2>
                <p>
                    You are tired of your office job in the city. One day, you open a letter
                    from your grandfather. He left you his old farm in Stardew Valley.
                </p>
                <p>
                    When you arrive, the land is full of weeds, rocks, and trees. You only have
                    a few simple tools and some seeds. What the farm becomes is up to you.
                </p>
            </div>
            <div class="col-md-6">
                <img src="images/about.jpg" class="img-fluid game-img" alt="The farm in Stardew Valley">
            </div>
        </div>
    </div>
</section>

<!-- THE CREATOR -->
<section class="section section-alt">
    <div class="container">
        <div class="row g-5">
            <div class="col-md-7">
                <h2 class="feature-title">Made by One Person</h2>
                <p>
                    Stardew Valley was created by Eric Barone, also known as ConcernedApe.
                    He worked on the first version by himself for about four and a half years.
                </p>
                <p class="mb-0">
                    He did the programming, art, and music. The game came out in 2016, and
                    it has received free updates since then.
                </p>
            </div>
            <div class="col-md-5">
                <div class="card info-card">
                    <div class="card-body">
                        <h3 class="card-title h5">Quick Facts</h3>
                        <ul class="list-unstyled mb-0">
                            <li><strong>Developer:</strong> ConcernedApe</li>
                            <li><strong>First release:</strong> February 26, 2016</li>
                            <li><strong>Genre:</strong> Farming and life simulation RPG</li>
                            <li><strong>Players:</strong> Solo or multiplayer</li>
                            <li><strong>Available on:</strong> PC, Mac, Linux, PlayStation, Xbox, Nintendo Switch, iOS, Android</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CALL TO ACTION -->
<section class="section cta-band">
    <div class="container text-center">
        <h2 class="section-title">So what do you actually do there?</h2>
        <p class="mb-4">See the things you can do every day in the valley.</p>
        <a href="gameplay.php" class="btn btn-farm btn-lg">See Gameplay</a>
    </div>
</section>

<?php include "includes/footer.php"; ?>