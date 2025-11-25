<?php
include "trashcaster.php";
?>

<!DOCTYPE html>
<html lang="hu">
<head>
<meta charset="UTF-8">
<title>TrashFM</title>
<style>
    body { font-family: Arial; color: #ffae00;  padding: 20px; background-color: #370061;}
    table { border-collapse: collapse; width: 600px; }
    th, td { padding: 8px; border: 1px solid #ccc; }
    tr:hover { background: #e0e0e0; }
    a { cursor: pointer; }
    .active { background: #a0c0ff !important; }
</style>
</head>
<body>

<h2>Trash fm by Hájasbré ernő</h2>

<audio id="player" controlsList="nodownload noplaybackrate" controls>
    <source id="audioSrc" src="" type="audio/mp3">
</audio>

<h3>Szokol rádió adások</h3>
<form>
	<label for="Category">Csatornák:</label>
	<select id="Category" name="Category">
		<option value="All" selected="selected" >Mind</option>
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

<script>
const player   = document.getElementById('player');
const audioSrc = document.getElementById('audioSrc');

const links = document.querySelectorAll("#playlist a[source]");

links.forEach(link => {
    link.addEventListener("click", function(e) {
        e.preventDefault();

        const src = this.getAttribute("source");
        audioSrc.src = src;
        player.load();
        player.play();

        document.querySelectorAll("#playlist tr").forEach(r => r.classList.remove("active"));
        this.closest("tr").classList.add("active");
    });
});

document.getElementById("Category").addEventListener("change", function () {
    let cat = this.value;

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "update.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    xhr.onload = function () {
        if (xhr.status === 200) {
            document.getElementById("playlist").innerHTML =
                "<tr><th>Név</th><th>Kategória</th></tr>" + xhr.responseText;
        }
    };

    xhr.send("Category=" + encodeURIComponent(cat));
});
</script>

</body>
</html>
