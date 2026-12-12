// ===================================
// SEASON SWITCHER (Gameplay page)
// ===================================

// This runs when a season card is clicked
function showSeason(name, crops, events, button) {

    // 1. Change the text inside the info box
    document.getElementById("seasonName").textContent = name;
    document.getElementById("seasonCrops").textContent = crops;
    document.getElementById("seasonEvents").textContent = events;

    // 2. Change the color of the info box (example: season-summer)
    document.getElementById("seasonInfo").className = "season-info season-" + name.toLowerCase();

    // 3. Remove the highlight from all cards, then highlight the clicked one
    var cards = document.getElementsByClassName("season-card");
    for (var i = 0; i < cards.length; i++) {
        cards[i].classList.remove("selected");
    }
    button.classList.add("selected");

    // 4. Show the picture of the season
    var image = document.getElementById("seasonImage");
    var noImage = document.getElementById("seasonNoImage");
    var file = button.getAttribute("data-img");

    if (file != "") {
        image.src = file;
        image.alt = name + " in Stardew Valley";
        image.classList.remove("d-none");     // show the picture
        noImage.classList.add("d-none");      // hide the empty box
    } else {
        image.classList.add("d-none");
        noImage.classList.remove("d-none");
    }

    // 5. Play the fade-in again
    var content = document.getElementById("seasonContent");
    content.classList.remove("fade-in");
    void content.offsetWidth;                 // restarts the animation
    content.classList.add("fade-in");

    // 6. Start the falling icons
    startFalling(name);
}

// Creates the icons that fall inside the box
function startFalling(name) {
    var icons = { Spring: "🌸", Summer: "☀️", Fall: "🍂", Winter: "❄️" };
    var area = document.getElementById("falling");
    area.innerHTML = "";                      // remove the old icons

    for (var i = 0; i < 15; i++) {
        var icon = document.createElement("span");
        icon.textContent = icons[name];
        icon.style.left = (Math.random() * 95) + "%";            // random position
        icon.style.animationDelay = (Math.random() * 4) + "s";   // random start time
        area.appendChild(icon);
    }
}

// Show Spring when the page opens
var firstSeason = document.querySelector(".season-card.selected");
if (firstSeason) {
    firstSeason.click();
}