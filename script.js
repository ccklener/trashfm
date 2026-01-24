const player = document.getElementById("player");
const audioSrc = document.getElementById("audioSrc");
const titleBar = document.getElementById("bassz_player");

const defaultTitle = "Bássz Pléjer";

function setupLinks() {
  const links = document.querySelectorAll("#playlist a[source]");

  links.forEach((link) => {
    link.addEventListener("click", function (e) {
      e.preventDefault();

      titleBar.textContent = "AI Zene Generálása...";
      const src = this.getAttribute("source");
      audioSrc.src = src;
      player.load();
      player.play();
      player.addEventListener("loadeddata", function () {;
        titleBar.textContent = link.closest("tr").querySelector("td").textContent || defaultTitle;
      });

      // Kiemeli a kattintott sort
      document
        .querySelectorAll("#playlist tr")
        .forEach((r) => r.classList.remove("active"));
      this.closest("tr").classList.add("active");
    });
  });
}

// Kezdeti linkek beállítása
setupLinks();

document.getElementById("Category").addEventListener("change", function () {
  let cat = this.value;

  let xhr = new XMLHttpRequest();
  xhr.open("POST", "update.php", true);
  xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

  xhr.onload = function () {
    if (xhr.status === 200) {
      document.getElementById("playlist").innerHTML =
        "<tr><th>Műsor</th><th>FM csatorna</th></tr>" + xhr.responseText;

      // Új linkekhez újra regisztráljuk az eseményeket
      setupLinks();
    }
  };

  xhr.send("Category=" + encodeURIComponent(cat));
});
