<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Comicnamen, Bildnamen, Link-Index und Eigenschaften aus der AJAX-Anfrage abrufen
    $comicName = $_POST["comicName"];
    $branchId = $_POST["branchId"];
    $imageName = $_POST["image"];
    $linkIndex = $_POST["linkIndex"] - 1;
    $openInNewTab = $_POST["openInNewTab"];

    // Pfad zur JSON-Datei erstellen
    $jsonFilePath = "../data/$comicName/comic_data.json";

    // JSON-Datei laden
    $comicData = json_decode(file_get_contents($jsonFilePath), true);

    // Loop durch die Zweige
    foreach ($comicData['branches'] as &$branch) {
        // Überprüfen, ob die Zweig-ID im aktuellen Zweig vorhanden ist
        if (isset($branch[$branchId])) {
            // Get the images for the specified branch
            $comicImages = &$branch[$branchId]['images'];
            break; // Loop beenden, wenn der Zweig gefunden wurde
        }
    }

    $linkTarget = "_self";
    if ($openInNewTab == 1) {
        $linkTarget = "_blank";
    }

    // Suche das richtige Bild in der JSON-Datei
    foreach ($comicImages as &$image) {
        if ($image["name"] === $imageName && isset($image["links"][$linkIndex])) {
            // Aktualisiere die Link-Eigenschaften
            $image["links"][$linkIndex]["target"] = $linkTarget;

            // JSON-Datei speichern
            file_put_contents($jsonFilePath, json_encode($comicData, JSON_PRETTY_PRINT));
            echo "Link-Eigenschaften wurden erfolgreich aktualisiert.";
            exit;
        }
    }
}

echo "Fehler beim Aktualisieren der Link-Eigenschaften.";
?>
