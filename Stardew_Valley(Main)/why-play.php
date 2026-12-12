<?php
$pageTitle = "Why Play?";
$currentPage = "why";
include "includes/header.php";
?>

<!-- PAGE BANNER -->
<header class="page-banner">
    <div class="container">
        <h1>Why Play?</h1>
        <p class="mb-0">Here is why one more day in the valley is so hard to resist.</p>
    </div>
</header>

<!-- REASONS -->
<section class="section">
    <div class="container">
        <h2 class="section-title text-center">Reasons to Start</h2>
        <p class="section-sub text-center">You do not need to be good at games to enjoy it.</p>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card info-card h-100">
                    <img src="images/about.jpg" class="card-img-top why-img" alt="A quiet farm">
                    <div class="card-body">
                        <h3 class="card-title h5">Play at your own pace</h3>
                        <p class="card-text">
                            There is no deadline for building your farm. Take your time
                            and choose what you want to do each day.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card info-card h-100">
                    <img src="images/community-center.jpg" class="card-img-top why-img" alt="The Community Center">
                    <div class="card-body">
                        <h3 class="card-title h5">There is always a next goal</h3>
                        <p class="card-text">
                            A crop is almost ready, a friend has a birthday, or the mine
                            has a new floor. You will want to play one more day.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card info-card h-100">
                    <img src="images/gallery-friends.png" class="card-img-top why-img" alt="Players sharing a farm">
                    <div class="card-body">
                        <h3 class="card-title h5">Play with friends</h3>
                        <p class="card-text">
                            Play alone, or use multiplayer to invite friends and
                            take care of one farm together.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PLAYSTYLES -->
<section class="section section-alt">
    <div class="container">
        <h2 class="section-title text-center">What Kind of Player Are You?</h2>
        <p class="section-sub text-center">Pick one, or try them all.</p>

        <div class="row g-4">
            <div class="col-6 col-md-3">
                <div class="style-box h-100">
                    <div class="style-icon">🌱</div>
                    <h3 class="h5">The Farmer</h3>
                    <p class="mb-0">You love planning fields and raising animals.</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="style-box h-100">
                    <div class="style-icon">⚔️</div>
                    <h3 class="h5">The Adventurer</h3>
                    <p class="mb-0">You want to explore the mines and fight monsters.</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="style-box h-100">
                    <div class="style-icon">🎣</div>
                    <h3 class="h5">The Angler</h3>
                    <p class="mb-0">You enjoy quiet fishing by the river or the sea.</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="style-box h-100">
                    <div class="style-icon">💛</div>
                    <h3 class="h5">The Friend</h3>
                    <p class="mb-0">You like stories, gifts, and getting to know people.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ (Bootstrap accordion) -->
<section class="section">
    <div class="container faq-wrap">
        <h2 class="section-title text-center mb-4">Common Questions</h2>

        <div class="accordion" id="faq">
            <div class="accordion-item">
                <h3 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                        Is it hard for beginners?
                    </button>
                </h3>
                <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faq">
                    <div class="accordion-body">
                        No. You start with a small patch of land and learn new things as you go.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h3 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                        Is it only about farming?
                    </button>
                </h3>
                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faq">
                    <div class="accordion-body">
                        No. You can also fish, mine, fight, cook, forage, and make friends.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h3 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                        Where can I play it?
                    </button>
                </h3>
                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faq">
                    <div class="accordion-body">
                        It is available on PC, Mac, Linux, PlayStation, Xbox, Nintendo Switch, iOS, and Android.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CALL TO ACTION -->
<section class="section cta-band">
    <div class="container text-center">
        <h2 class="section-title">Your farm is waiting.</h2>
        <p class="mb-4">Visit the official website to get the game.</p>
        <a href="https://www.stardewvalley.net/" class="btn btn-farm btn-lg" target="_blank" rel="noopener">Start Your Farm</a>
    </div>
</section>

<?php include "includes/footer.php"; ?>