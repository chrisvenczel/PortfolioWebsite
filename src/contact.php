<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'Includes/headInfo.php'; ?>
    <div id="p5_loading" class="loadingclass"></div>
    <link rel="stylesheet" href="CSS/contact.css">
    <title>Christopher Venczel | Contact Me</title>
    <meta name="description" 
    content="Contact me at my email: christopher.venczel@outlook.com, 
    through LinkedIn, or via GitHub.">
    <script>
        let oldFunction = setSize;

        setSize = function() {
            oldFunction();
            setLinks();
        };

        function setLinks() {
            let links = document.getElementsByClassName("basicLink");
            if (isMobile) {
                links[0].innerText = "Email";
                links[1].innerText = "LinkedIn";
                links[2].innerText = "Github";
            } else {
                links[0].innerText = "christopher.venczel@outlook.com";
                links[1].innerText = "linkedin.com/in/christopher-venczel";
                links[2].innerText = "github.com/chrisvenczel";
            }
        }
    </script>
</head>

<body>
    <?php include 'Includes/header.php'; ?>
    <?php include 'Includes/footer.php'; ?>

    <div id="centerDiv">
        <a class="card" href="mailto:christopher.venczel@outlook.com">
            <div class="imgCol" id="emailImg"></div>
            <span class="txtCol basicLink">christopher.venczel@outlook.com</span>
        </a>
        <a class="card" target="_blank" href="http://www.linkedin.com/in/christopher-venczel">
            <div class="imgCol" id="linkedInImg"></div>
            <span class="txtCol basicLink">www.linkedin.com/in/christopher-venczel</span>
        </a>
        <a class="card" target="_blank" href="https://github.com/chrisvenczel/">
            <div class="imgCol" id="githubImg"></div>
            <span class="txtCol basicLink">www.github.com/chrisvenczel</span>
        </a>
    </div>

</body>

</html> 