<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Comicnamen, Bildnamen und URL aus der AJAX-Anfrage abrufen
    $comicName = $_POST["comicName"];
    $image = $_POST["image"];
    $url = $_POST["url"];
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
    foreach ($comicImages as $imageIndex => &$img) {
        if ($img["name"] === $image) {
            // Füge die URL zum Bild hinzu
            if (!isset($img["links"])) {
                $img["links"] = array();
            }

            // Bestimme den Index für den neuen Link
            $index = 1;
            if (count($img["links"]) > 0) {
                $index = max(array_column($img["links"], "index")) + 1;
            }

            // Füge den neuen Link als Assoziatives Array hinzu
            $newLink = array(
                "link" => $url,
                "index" => $index,
                "target" => "_self",
                "width" => "100",
                "height" => "100",
                "left" => "0",
                "top" => "0"
            );
            $comicImages[$imageIndex]["links"][] = $newLink;

            // JSON-Datei speichern
            file_put_contents($jsonFilePath, json_encode($comicData, JSON_PRETTY_PRINT));
            echo "URL wurde erfolgreich hinzugefügt.";
            exit;
        }
    }
}

echo "Fehler beim Hinzufügen der URL.";
?>
