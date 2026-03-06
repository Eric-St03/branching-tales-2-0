<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST["deleteComicDirectory"])) {
        $deleteComicDirectory = $_POST["deleteComicDirectory"];

        // Load the existing comic data
        $parentJsonFilePath = "../data/comics-list.json"; // Adjust the path as needed
        $existingData = json_decode(file_get_contents($parentJsonFilePath), true);

        // Find and remove the comic directory from the data
        foreach ($existingData as $key => $comic) {
            if ($comic["directory"] === $deleteComicDirectory) {
                unset($existingData[$key]);
                break; // Exit the loop once found
            }
        }

        // Save the updated data
        file_put_contents($parentJsonFilePath, json_encode(array_values($existingData), JSON_PRETTY_PRINT));

        // Delete the comic directory and its contents
        $comicDirectoryPath = "../data/" . $deleteComicDirectory; // Adjust the path as needed
        if (is_dir($comicDirectoryPath)) {
            // Recursive directory removal
            $files = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($comicDirectoryPath, RecursiveDirectoryIterator::SKIP_DOTS),
                RecursiveIteratorIterator::CHILD_FIRST
            );

            foreach ($files as $fileinfo) {
                $file = $fileinfo->getRealPath();
                if (is_writable($file)) {
                    unlink($file);
                }
            }

            rmdir($comicDirectoryPath);
        }

        echo "success";
    } else {
        echo "Invalid parameters";
    }
} else {
    echo "Invalid request method";
}
?>
