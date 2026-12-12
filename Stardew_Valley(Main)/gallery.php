<?php
$pageTitle = "Gallery";
$currentPage = "gallery";
include "includes/header.php";

// List of pictures: file name (without .jpg or .png) => caption
// To add a new picture, just add one line here.
$pictures = array(
    "gallery-farm"      => "Grow your dream farm",
    "gallery-animals"   => "Meet your animals",
    "gallery-fishing"   => "Relax by the water",
    "gallery-mines"     => "Dig deeper",
    "gallery-festival"  => "Celebrate with the town",
    "gallery-wedding"   => "Find someone special",
    "gallery-junimos"   => "Bring the town back to life",
    "gallery-seasons"    => "Every season looks different",
    "gallery-friends"   => "Farm with friends"
);
?>

<!-- PAGE BANNER -->
<header class="page-banner">
    <div class="container">
        <h1>Gallery</h1>
        <p class="mb-0">See life in the valley. Click a picture to make it bigger.</p>
    </div>
</header>

<!-- PICTURE GRID -->
<section class="section">
    <div class="container">
        <div class="row g-4">
            <?php foreach ($pictures as $name => $caption) { ?>
                <?php
                // Look for the picture: it can be .jpg, .jpeg, .png, or .jfif
                $file = "";
                foreach (array(".jpg", ".jpeg", ".png", ".jfif", ".avif") as $type) {
                    if (file_exists(__DIR__ . "/images/" . $name . $type)) {
                        $file = $name . $type;
                    }
                }
                ?>
                <div class="col-sm-6 col-lg-4">
                    <div class="card info-card gallery-card h-100">
                        <?php if ($file != "") { ?>
                            <!-- The picture exists: show it as a clickable button -->
                            <button type="button" class="gallery-btn" data-bs-toggle="modal" data-bs-target="#pictureModal"
                                    data-img="images/<?php echo $file; ?>" data-caption="<?php echo $caption; ?>">
                                <img src="images/<?php echo $file; ?>" class="gallery-img" alt="<?php echo $caption; ?>">
                            </button>
                        <?php } else { ?>
                            <!-- No picture yet: show a placeholder box -->
                            <div class="img-placeholder gallery-empty">Add: images/<?php echo $name; ?></div>
                        <?php } ?>
                        <div class="card-body text-center">
                            <p class="card-text fw-bold"><?php echo $caption; ?></p>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>

<!-- MODAL (the big picture) -->
<div class="modal fade" id="pictureModal" tabindex="-1" aria-labelledby="modalCaption" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content gallery-modal">
            <div class="modal-header">
                <h2 class="modal-title h5" id="modalCaption"></h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <img src="" id="modalImage" class="img-fluid w-100" alt="">
            </div>
        </div>
    </div>
</div>

<!-- CALL TO ACTION -->
<section class="section cta-band">
    <div class="container text-center">
        <h2 class="section-title">Want to see it for yourself?</h2>
        <p class="mb-4">Visit the official website to get the game.</p>
        <a href="https://www.stardewvalley.net/" class="btn btn-farm btn-lg" target="_blank" rel="noopener">Start Your Farm</a>
    </div>
</section>

<script>
// When the modal opens, copy the clicked picture and caption into it
var modal = document.getElementById("pictureModal");

modal.addEventListener("show.bs.modal", function (event) {
    var button = event.relatedTarget;   // the picture that was clicked
    var image = document.getElementById("modalImage");

    image.src = button.getAttribute("data-img");
    image.alt = button.getAttribute("data-caption");
    document.getElementById("modalCaption").textContent = button.getAttribute("data-caption");
});
</script>

<?php include "includes/footer.php"; ?>