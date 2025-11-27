<?php include "header.php"; ?>

<?php
//arrays
$gameHorror = ["silent Hill", "amnesia", "outlast"];
$gameCasual = ["stardew Valley", "candy crush", "plants vs zombies"];
$gameAction = ["doom Eternal", "fortnite", "devil may cry"];


//match 
$genres = [
"horror" => $gameHorror,
"casual" => $gameCasual,
"action" => $gameAction
];

foreach ($genres as $genre => $games) {

//conditionals
if ($genre == "horror") {
echo "<h3>Horror</h3>";
} elseif ($genre == "casual") {
echo "<h3>Casual</h3>";
} else {
echo "<h3>Action</h3>";
}

    $title = match($genre) {
        "horror" => "Games",
        "casual" => "Games",
        "action" => "Games",
        default => "Genre",
    };
    echo "<h3>$title</h3>";

echo "<ul>";

foreach ($games as $game) {
echo "<li>$game</li>";

}
echo "</ul>";
}
?>

<?php include "footer.php"; ?>
