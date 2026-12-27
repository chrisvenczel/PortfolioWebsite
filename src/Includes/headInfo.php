<meta charset="utf-8">
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet"> 
<link href="https://fonts.googleapis.com/css2?family=Rubik+Mono+One&display=swap" rel="stylesheet"> 
<link rel="stylesheet" href="CSS/mainStyles.css">
<link rel="icon" href="CSS/Images/favicon.png">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<script src="P5JS_libraries/p5.js"></script>
<script src="P5JS_libraries/p5.sound.js"></script>
<script src="P5JS_libraries/p5.sound.min.js"></script>

<script>
    let isMobile = false;
    // Must match the mobile media query in CSS/mainStyles.css
    const mobileQuery = window.matchMedia("(max-width: 599.98px)");
    let logoLink;
    let logo;
    let buttons;
    let menuZone;
    let centerBox;

    // Mobile styling is done in CSS. This only handles what CSS can't:
    // moving the logo and changing where the PROJECTS button goes.
    // DOMContentLoaded doesn't wait for images to download.
    document.addEventListener("DOMContentLoaded", () => {
        logoLink = document.getElementById("logoLink");
        logo = logoLink.firstChild;
        header = document.getElementById("header");
        footer = document.getElementById("footer");
        buttons = document.getElementsByClassName("menu");
        buttons = Array.prototype.slice.call(buttons);
        menuZone = document.getElementById("menuZone");
        centerBox = document.getElementById("menuCenter");
        setSize();
        // Call setSize by name so pages can wrap it
        mobileQuery.addEventListener("change", () => setSize());
    });

    function setSize() {
        if (mobileQuery.matches && !isMobile) {
            isMobile = true;
            menuZone.insertBefore(logoLink, menuZone.firstChild);
            // No mobile projects
            buttons[0].onclick = null;
            buttons[0].href = "mobileProjects.php";
        } else if (!mobileQuery.matches && isMobile) {
            isMobile = false;
            centerBox.insertBefore(logoLink, centerBox.firstChild);
            // Allow project view in desktop
            buttons[0].onclick = showProjMenu;
            buttons[0].href = "#";
        }
    }

    function setDarkMode() {
        for (let i = 0; i < 3; i++) {
            buttons[i].style.color = "rgb(50, 50, 50)";
        }
        //logo.style.filter = "invert(0.7) drop-shadow(-1px -1px 0 black) drop-shadow(1px 1px 0 black)";
        header.style.filter = "invert(1)";
        footer.style.filter = "invert(1)";
        header.style.backgroundColor = "rgb(240, 240, 240)";
        footer.style.backgroundColor = "rgb(240, 240, 240)";
    }
</script>