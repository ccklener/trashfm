<?php
include "trash_db_con.php";

function Add_row($mysqli, $cat)
{
    if ($cat == "All") {
        $sql = "SELECT * FROM playlist_table;";
    } else {
        $sql = "SELECT * FROM `playlist_table` WHERE Category = '" . $cat . "'";
    }
    $result = mysqli_query($mysqli, $sql);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td><a href='#' source=" . $row["URL"] . ">" . $row["Name"] . "</a></td>";
            echo "<td>" . $row["Category"] . "</td>";
            echo "</tr>";
        }
    } else {
        echo "Elfogyott a sörike irány a Fecske!";
    }
}

function Get_categories($mysqli)
{
    $sql = "SELECT DISTINCT Category FROM `playlist_table` ORDER BY Category;";
    $result = mysqli_query($mysqli, $sql);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<option value='" . $row['Category'] . "'>" . $row["Category"] . "</option>";
        }
    } else {
        echo "Elfogyott a sörike irány a Fecske!";
    }
}
