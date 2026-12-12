<?php
$pageTitle = "Gameplay";
$currentPage = "gameplay";
include "includes/header.php";

// Finds a picture in the images folder, whatever its type is
function findPicture($name) {
    foreach (array(".jpg", ".jpeg", ".png", ".jfif", ".avif") as $type) {
        if (file_exists(__DIR__ . "/images/" . $name . $type)) {
            return "images/" . $name . $type;
        }
    }
    return "";   // no picture found
}
?>

<!-- PAGE BANNER -->
<header class="page-banner">
    <div class="container">
        <h1>Gameplay</h1>
        <p class="mb-0">Four things you can do every day in the valley.</p>
    </div>
</header>

<!-- FARMING -->
<section class="section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-md-6">
                <h2 class="feature-title">Farming</h2>
                <p>
                    Farming is the heart of the game. Buy seeds, plant them in the soil,
                    and water them every day. After a few days, your crops are ready to harvest
                    and sell.
                </p>
                <p>
                    As you earn money, you can build barns and coops to raise animals like
                    chickens and cows. You can also catch fish, cook food, and make
                    products like cheese and jam.
                </p>
            </div>
            <div class="col-md-6">
                <img src="<?php echo findPicture('farming'); ?>" class="img-fluid game-img" alt="Farming">
            </div>
        </div>
    </div>
</section>

<!-- MINING -->
<section class="section section-alt">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-md-6 order-md-2">
                <h2 class="feature-title">Mining and Combat</h2>
                <p>
                    Near town, there is a cave full of ores, gems, and monsters. Each floor
                    you go down gets harder, but the rewards get better too.
                </p>
                <p>
                    The materials you find can be used to upgrade your tools, make
                    new items, or sell for money. You can fight with swords and
                    other weapons, so the game is not only about farming.
                </p>
            </div>
            <div class="col-md-6 order-md-1">
                <img src="<?php echo findPicture('mining'); ?>" class="img-fluid game-img" alt="Mining and combat">
            </div>
        </div>
    </div>
</section>

<!-- RELATIONSHIPS -->
<section class="section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-md-6">
                <h2 class="feature-title">Relationships</h2>
                <p>
                    Pelican Town is full of villagers, and each one has their own personality
                    and story. Talk to them every day and give gifts they like to
                    become closer friends.
                </p>
                <p>
                    Twelve villagers can be dated, and if your friendship is strong enough,
                    you can marry one of them and have them move into your farmhouse.
                    The town also has festivals during the year that you can join.
                </p>
            </div>
            <div class="col-md-6">
                <img src="<?php echo findPicture('villagers'); ?>" class="img-fluid game-img" alt="Villager friendships">
            </div>
        </div>
    </div>
</section>

<!-- COMMUNITY CENTER -->
<section class="section section-alt">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-md-6 order-md-2">
                <h2 class="feature-title">The Community Center</h2>
                <p>
                    The old Community Center in town is broken down. Small magical creatures
                    called Junimos will help you fix it if you bring them the items they ask for.
                </p>
                <p>
                    These requests are called bundles. They give you goals to work
                    toward, like collecting crops, fish, or foraged items, and fixing the
                    building also brings the town back to life.
                </p>
            </div>
            <div class="col-md-6 order-md-1">
                <img src="<?php echo findPicture('community-center'); ?>" class="img-fluid game-img" alt="The Community Center">
            </div>
        </div>
    </div>
</section>

<!-- SEASONS -->
<section class="section">
    <div class="container">
        <h2 class="section-title text-center">Four Seasons</h2>
        <p class="section-sub text-center">
            Each season lasts 28 days. Click a season to see what happens.
        </p>

        <div class="row g-4">
            <div class="col-6 col-md-3">
                <button type="button" class="card season-card season-spring h-100 w-100 selected"
                        data-img="<?php echo findPicture('season-spring'); ?>"
                        onclick="showSeason('Spring', 'Parsnips, cauliflower, and strawberries', 'Egg Festival and Flower Dance', this)">
                    <span class="card-body d-block">
                        <span class="h5 d-block">Spring</span>
                        <span class="d-block">Time to plant your first crops.</span>
                    </span>
                </button>
            </div>
            <div class="col-6 col-md-3">
                <button type="button" class="card season-card season-summer h-100 w-100"
                        data-img="<?php echo findPicture('season-summer'); ?>"
                        onclick="showSeason('Summer', 'Blueberries, melons, and tomatoes', 'Luau and Dance of the Moonlight Jellies', this)">
                    <span class="card-body d-block">
                        <span class="h5 d-block">Summer</span>
                        <span class="d-block">Hot days and lots of fruit and fish.</span>
                    </span>
                </button>
            </div>
            <div class="col-6 col-md-3">
                <button type="button" class="card season-card season-fall h-100 w-100"
                        data-img="<?php echo findPicture('season-fall'); ?>"
                        onclick="showSeason('Fall', 'Pumpkins, cranberries, and eggplants', 'Stardew Valley Fair and Spirit’s Eve', this)">
                    <span class="card-body d-block">
                        <span class="h5 d-block">Fall</span>
                        <span class="d-block">Harvest season for pumpkins and more.</span>
                    </span>
                </button>
            </div>
            <div class="col-6 col-md-3">
                <button type="button" class="card season-card season-winter h-100 w-100"
                        data-img="<?php echo findPicture('season-winter'); ?>"
                        onclick="showSeason('Winter', 'Most crops cannot grow outside', 'Festival of Ice and Feast of the Winter Star', this)">
                    <span class="card-body d-block">
                        <span class="h5 d-block">Winter</span>
                        <span class="d-block">Crops stop growing, so it is time to mine and fish.</span>
                    </span>
                </button>
            </div>
        </div>

        <!-- This box changes when a season is clicked -->
        <div id="seasonInfo" class="season-info season-spring" aria-live="polite">
            <!-- The falling icons are added here by JavaScript -->
            <div id="falling" class="falling" aria-hidden="true"></div>

            <div id="seasonContent" class="row align-items-center g-4">
                <div class="col-md-6">
                    <img src="" id="seasonImage" class="img-fluid game-img season-img d-none" alt="">
                    <div id="seasonNoImage" class="img-placeholder">No picture yet</div>
                </div>
                <div class="col-md-6">
                    <h3 id="seasonName" class="h2">Spring</h3>
                    <p><strong>Crops:</strong> <span id="seasonCrops">Parsnips, cauliflower, and strawberries</span></p>
                    <p class="mb-0"><strong>Festivals:</strong> <span id="seasonEvents">Egg Festival and Flower Dance</span></p>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="js/script.js"></script>

<?php include "includes/footer.php"; ?>