<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Comicnamen, Bildnamen, Link-Index und Eigenschaften aus der AJAX-Anfrage abrufen
    $comicName = $_POST["comicName"];
    $imageName = $_POST["image"];
    $linkIndex = $_POST["linkIndex"] - 1;
    if (isset($_POST["width"])) {        
        $width = $_POST["width"];
        $height = $_POST["height"];
        $left = $_POST["left"];
        $top = $_POST["top"];
    }
    if (isset($_POST["newLink"])) {
        $newLink = $_POST["newLink"];
    }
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
        if ($image["name"] === $imageName) {
            if (isset($width) && isset($image["links"][$linkIndex])) {
                // Aktualisiere die Link-Eigenschaften
                $image["links"][$linkIndex]["width"] = $width;
                $image["links"][$linkIndex]["height"] = $height;
                $image["links"][$linkIndex]["left"] = $left;
                $image["links"][$linkIndex]["top"] = $top;

                // JSON-Datei speichern
                file_put_contents($jsonFilePath, json_encode($comicData, JSON_PRETTY_PRINT));
                echo "Link-Eigenschaften wurden erfolgreich aktualisiert.";
                exit;
            } 
            elseif(isset($newLink) && isset($image["links"][$linkIndex])) {
                $image["links"][$linkIndex]["link"] = $newLink;
                
                file_put_contents($jsonFilePath, json_encode($comicData, JSON_PRETTY_PRINT));
                echo "Link-Eigenschaften wurden erfolgreich aktualisiert.";
                exit;
            }
            else {
                echo "Fehler beim Aktualisieren der Link-Eigenschaften scho wider!!!!";
                exit;
            }
        }
    }
}

echo "Fehler beim Aktualisieren der Link-Eigenschaften.";
?>
