<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Receive comicName and sortedOrderArray via POST
    $comicName = $_POST["comicName"];
    $sortedOrderArray = $_POST["sortedOrderArray"];
    $branchId = $_POST["branchId"];

    // Define the path to the JSON file
    $jsonFilePath = "../data/" . $comicName . "/comic_data.json";

    // Check if the file exists
    if (file_exists($jsonFilePath)) {
        // Load the existing JSON data
        $jsonData = json_decode(file_get_contents($jsonFilePath), true);

        
        $comicImages = [];

        // Loop through branches
        foreach ($jsonData['branches'] as &$branch) {
            // Check if the branch ID exists in the current branch
            if (isset($branch[$branchId])) {
                // Get the images for the specified branch
                $comicImages = &$branch[$branchId]['images'];
                break; // Break out of the loop once the branch is found
            }
        }


        // Update the order of images based on sortedOrderArray
        $newImages = [];

        foreach ($sortedOrderArray as $order) {
            foreach ($comicImages as $image) {
                if ($image["order"] == $order) {
                    $newImages[] = $image;
                }
            }
        }

        // Adjust the "order" so the first image gets order 1 again up to the last image
        $numImages = count($newImages);
        for ($i = 0; $i < $numImages; $i++) {
            $newImages[$i]["order"] = $i + 1;
        }


        // Update the images array in the JSON data
        $comicImages = $newImages;

        // Save the updated JSON data back to the file
        file_put_contents($jsonFilePath, json_encode($jsonData, JSON_PRETTY_PRINT));

        // Respond with a success message (optional)
        echo "Order updated successfully.";
    } else {
        // Respond with an error message if the JSON file doesn't exist
        echo "JSON file not found.";
    }
} else {
    // Respond with an error message if it's not a POST request
    echo "Invalid request.";
}
?>
