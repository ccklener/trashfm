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

    <h1 class="title">Trash fm by Hájasbré ermő</h1>

    <div class="player winxp_border">
        <div class="winxp_titlebar">
            <h3 id="bassz_player" class="winxp-titlebar-text">Bássz Pléjer</h3>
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
    <script src="script.js"></script>
</body>

</html>