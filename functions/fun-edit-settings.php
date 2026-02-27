<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Verarbeiten Sie die Formulardaten
    $comicName = $_POST["comicName"];

    // Pfad zur JSON-Datei
    $jsonFilePath = "../data/" . $comicName . "/comic_data.json";

    if (file_exists($jsonFilePath)) {
        // Laden Sie die vorhandene JSON-Datei
        $existingData = json_decode(file_get_contents($jsonFilePath), true);

        // Aktualisieren Sie die Werte, wenn sie vorhanden sind
        $existingData["imageWidth"] = htmlspecialchars(isset($_POST["imageWidth"]) ? intval($_POST["imageWidth"]) : null);
        
        $existingData["hexColor"] = htmlspecialchars(isset($_POST["hexColor"]) ? $_POST["hexColor"] : null);

        $existingData["fullscreen"] = htmlspecialchars(isset($_POST["fullscreen"]) ? $_POST["fullscreen"] : false);

        $existingData["public"] = htmlspecialchars(isset($_POST["publicswitch"]) ? $_POST["publicswitch"] : false);


        // update comic name
        if ($existingData["comicName"] != $_POST["new-comic-name"]) {
            $newComicName = htmlspecialchars($_POST["new-comic-name"]);
            $existingData["comicName"] = $newComicName;

            include "../include/inc-update-comic-name.php";

            $jsonFilePath = "../data/" . $comicName . "/comic_data.json";
        }

        // Schreiben Sie die aktualisierten Daten zurück in die JSON-Datei
        file_put_contents($jsonFilePath, json_encode($existingData, JSON_PRETTY_PRINT));

        // Weiterleitung oder Erfolgsmeldung anzeigen
        header("Location: ../edit.php?comic=" . $comicName);
        exit;
    } else {
        echo "JSON-Datei nicht gefunden.<br>";
        echo $comicName;
    }
}
?>
