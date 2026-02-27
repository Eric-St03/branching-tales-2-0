<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Process the form data
    $comicName = $_POST["comicName"];

    // Path to the JSON file
    $jsonFilePath = "../data/" . $comicName . "/comic_data.json";

    if (file_exists($jsonFilePath)) {
        // Load the existing JSON file
        $existingData = json_decode(file_get_contents($jsonFilePath), true);

        // Update the public state
        $existingData["public"] = isset($_POST["publicswitch"]) ? filter_var($_POST["publicswitch"], FILTER_VALIDATE_BOOLEAN) : false;

        // Write the updated data back to the JSON file
        file_put_contents($jsonFilePath, json_encode($existingData, JSON_PRETTY_PRINT));

        // Return success response
        echo "success";
        exit;
    } else {
        echo "JSON file not found.<br>";
        echo $comicName;
    }
}
?>
