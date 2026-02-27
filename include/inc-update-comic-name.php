<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Process form data
    $comicName = $_POST["comicName"];
    $newComicName = htmlspecialchars($_POST["new-comic-name"]);

    // Extract ID from current comicName (assuming the format is comicName-ID)
    $oldComicNameParts = explode('-', $comicName);
    $oldComicName = $oldComicNameParts[0]; // comicName part
    $id = end($oldComicNameParts); // ID part

    // Append ID to the new comic name
    $newComicNameWithID = $newComicName . '-' . $id;

    // Path to the current JSON file
    $currentJsonFilePath = "../data/" . $comicName . "/comic_data.json";

    if (file_exists($currentJsonFilePath)) {
        // Load existing JSON data
        $existingData = json_decode(file_get_contents($currentJsonFilePath), true);

        // Update relevant data fields
        $existingData["comicName"] = $newComicName;

        // Rename the directory containing comic_data.json
        $newDirectory = "../data/" . $newComicNameWithID;
        rename("../data/" . $comicName, $newDirectory);

        // Update the JSON file path to the new location
        $newJsonFilePath = $newDirectory . "/comic_data.json";

        // Function to recursively update relative links
        function updateLinks(&$data, $oldName, $newName) {
            foreach ($data as &$value) {
                if (is_array($value)) {
                    updateLinks($value, $oldName, $newName);
                } elseif (is_string($value) && strpos($value, "view.php?comic=$oldName&branch=") !== false) {
                    $value = str_replace("view.php?comic=$oldName&branch=", "view.php?comic=$newName&branch=", $value);
                }
            }
        }

        // Update relative links in the JSON data
        updateLinks($existingData, $comicName, $newComicNameWithID);

        // Save the updated JSON data to the new path
        file_put_contents($newJsonFilePath, json_encode($existingData, JSON_PRETTY_PRINT));

        // Update the parent JSON file with the new comic directory and name
        $parentJsonFilePath = "../comic_data.json";
        $parentData = json_decode(file_get_contents($parentJsonFilePath), true);

        // Update the comic's details in the parent JSON data
        foreach ($parentData as &$item) {
            if ($item['directory'] === $comicName) {
                $item['name'] = $newComicName;
                $item['directory'] = $newComicNameWithID;
                break;
            }
        }

        // Save the updated parent JSON data
        file_put_contents($parentJsonFilePath, json_encode($parentData, JSON_PRETTY_PRINT));

        // Redirect to the edit page with the new comic name
        header("Location: ../edit.php?comic=" . $newComicNameWithID);
        exit;
    } else {
        // Handle error if JSON file doesn't exist
        echo "JSON file not found for comic: $comicName";
    }
}
?>
