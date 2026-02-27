<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $comicName = $_POST["comicName"];

    if (is_dir("../data/" . $comicName)) {
        $includeViewer = isset($_POST["include-viewer"]); // Check if the checkbox is checked
        $filePath = $includeViewer ? "../client-side/data/" . $comicName : "../data/" . $comicName;
        $zipFileName = $comicName . '.zip';

        if ($includeViewer) {
            $zipFileName = 'comic-website.zip';

            // Make sure the destination directory exists, if not create it
            if (!file_exists($filePath)) {
                mkdir($filePath, 0777, true); // Creates the directory recursively
            }

            // Get all files in the source folder
            $copiedFiles = glob("../data/" . $comicName . "/*");


            // Loop through each file and copy it to the destination folder
            foreach ($copiedFiles as $file) {
                // Get the file name
                $fileName = basename($file);
                
                // Copy the file to the destination folder
                copy($file, $filePath . "/" . $fileName);
            }
        }

        // Create a new zip archive
        $zip = new ZipArchive;
        $res = $zip->open($zipFileName, ZipArchive::CREATE);

        if ($res == true) {
            if ($includeViewer) {
                // Add files from the directory to the archive
                $zip->addFile("../client-side/css/style.css", "css/style.css");
                $zip->addFile("../client-side/view.php", "view.php");

                $files = scandir($filePath);

                foreach (array_slice($files, 2) as $file) {
                   $zip->addFile($filePath . "/" . $file, "data/" . $file);
                }
            } 
            else {
                // Add files from the directory to the archive
                $files = new RecursiveIteratorIterator(
                    new RecursiveDirectoryIterator($filePath),
                    RecursiveIteratorIterator::LEAVES_ONLY
                );

                foreach ($files as $name => $file) {
                    if (!$file->isDir()) {
                        $filePath = $file->getRealPath();
                        // Calculate the relative path within the zip archive
                        $relativePath = substr($filePath, strlen(dirname($filePath)) + 1);
                        $zip->addFile($filePath, $relativePath);
                    }
                }
            }

            // Close the archive
            $zip->close();

            // Send the zip file for download
            header('Content-Type: application/zip');
            header('Content-Disposition: attachment; filename="' . $zipFileName . '"');
            readfile($zipFileName);

            // Delete the temporary zip file
            unlink($zipFileName);

            if ($includeViewer) {
                deleteDirectory($filePath);
            }

            exit; // Terminate script execution after sending the file
        } else {
            echo 'Failed to create zip archive.';
        }
    } else {
        echo 'Directory not found.';
    }
}

function deleteDirectory($dirPath) {
    if (is_dir($dirPath)) {
       $files = scandir($dirPath);
       foreach ($files as $file) {
          if ($file !== '.' && $file !== '..') {
             $filePath = $dirPath . '/' . $file;
             if (is_dir($filePath)) {
                deleteDirectory($filePath);
             } else {
                unlink($filePath);
             }
          }
       }
       rmdir($dirPath);
    }
 }
?>