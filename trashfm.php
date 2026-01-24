<?php
include "trashcaster.php";
?>

<!DOCTYPE html>
<html lang="hu">

<head>
    <meta charset="UTF-8">
    <title>TrashFM</title>
    <link rel="stylesheet" href="style.css" />
</head>

<body>

    <h1 class="title">Trash fm by Hájasbré ernő</h1>

    <div class="player winxp_border">
        <div class="winxp_titlebar">
            <div class="winxp-titlebar-text">Audio lejátszó</div>
        </div>
        <audio id="player" controlsList="nodownload noplaybackrate" controls>
            <source id="audioSrc" src="" type="audio/mp3">
        </audio>
    </div>
    <div class="winxp_border">
        <div class="winxp_titlebar">
            <h3>Szokol rádió adások</h3>
        </div>
        <form>
            <label for="Category">Csatornák:</label>
            <select id="Category" name="Category">
                <option value="All" selected="selected">Mind</option>
                <?php
                Get_categories($mysqli);
                ?>
            </select>
        </form>
        <table id="playlist">
            <tr>
                <th>Műsor</th>
                <th>FM csatorna</th>
            </tr>

            <?php
            Add_row($mysqli, "All");
            ?>
        </table>
    </div>

    <script>
        const player = document.getElementById('player');
        const audioSrc = document.getElementById('audioSrc');

        function setupLinks() {
            const links = document.querySelectorAll("#playlist a[source]");

            links.forEach(link => {
                link.addEventListener("click", function(e) {
                    e.preventDefault();

                    const src = this.getAttribute("source");
                    audioSrc.src = src;
                    player.load();
                    player.play();

                    // Kiemeli a kattintott sort
                    document.querySelectorAll("#playlist tr").forEach(r => r.classList.remove("active"));
                    this.closest("tr").classList.add("active");
                });
            });
        }

        // Kezdeti linkek beállítása
        setupLinks();

        document.getElementById("Category").addEventListener("change", function() {
            let cat = this.value;

            let xhr = new XMLHttpRequest();
            xhr.open("POST", "update.php", true);
            xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

            xhr.onload = function() {
                if (xhr.status === 200) {
                    document.getElementById("playlist").innerHTML =
                        "<tr><th>Műsor</th><th>FM csatorna</th></tr>" + xhr.responseText;

                    // Új linkekhez újra regisztráljuk az eseményeket
                    setupLinks();
                }
            };

            xhr.send("Category=" + encodeURIComponent(cat));
        });
    </script>

</body>

</html>