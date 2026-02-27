<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Comicnamen, Bildnamen und Link-Index aus der AJAX-Anfrage abrufen
    $comicName = $_POST["comicName"];
    $imageName = $_POST["image"];
    $linkIndex = $_POST["linkIndex"] - 1;
    $branchId = $_POST["branchId"];

    // Pfad zur JSON-Datei erstellen
    $jsonFilePath = "../data/$comicName/comic_data.json";

    // JSON-Datei laden
    $comicData = json_decode(file_get_contents($jsonFilePath), true);

    // Loop through branches
    foreach ($comicData['branches'] as &$branch) {
        // Check if the branch ID exists in the current branch
        if (isset($branch[$branchId])) {
            // Get the images for the specified branch
            $comicImages = &$branch[$branchId]['images'];
            break; // Break out of the loop once the branch is found
        }
    }

    // Suche das richtige Bild in der JSON-Datei
    foreach ($comicImages as &$image) {
        if ($image["name"] === $imageName && isset($image["links"])) {
            // Entferne den Link mit dem angegebenen Index
            unset($image["links"][$linkIndex]);

            // Setze die Indizes neu
            $image["links"] = array_values($image["links"]);
        }
    }

    // Reordne die Link-Indizes unabhängig von der Löschoperation
    foreach ($comicImages as &$image) {
        if (isset($image["links"])) {
            for ($i = 0; $i < count($image["links"]); $i++) {
                $image["links"][$i]["index"] = $i + 1;
            }
        }
    }

    // JSON-Datei speichern
    file_put_contents($jsonFilePath, json_encode($comicData, JSON_PRETTY_PRINT));
    echo "URL wurde erfolgreich entfernt.";
    exit;
}

echo "Fehler beim Entfernen der URL.";
?>
