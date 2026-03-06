<!DOCTYPE html>
<html lang="en">
<head>
    <title>Comics - List</title>
    <?php include "include/inc-head.php"; ?>
</head>
<body>

    <header>
        <div class="header-title">
            <img src="media/logo.svg">
            <h1>MediaFactory</h1>
        </div>
        <div class="profile">
            <img class="profile-icon" src="media/person-icon.svg" alt="Profile">
            <nav class="profile-nav">
                <ul>
                    <li>
                        <a href="#">Logout</a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>
    
    <main>

        <section class="section-header">
            <h1>Comics</h1>
            <div>
                <a href="import.php"><img class="icon" src="media/upload.svg" alt="import comic" style="padding-right:20px;"></a>
                <a href="new.php"><img class="icon" src="media/plus.svg" alt="add new comic"></a>
            </div>
        </section>

        <div class="list">

        <?php
            $parentJsonFilePath = "data/comics-list.json";

            if (file_exists($parentJsonFilePath)) {
                // Laden Sie die vorhandene JSON-Datei
                $existingData = json_decode(file_get_contents($parentJsonFilePath), true);

                // Durchlaufen Sie das Array und erstellen Sie eine Liste der Comics
                foreach ($existingData as $comic) {
                    $comicName = $comic["name"];
                    $comicDirectory = $comic["directory"];

                    $jsonFilePath = "data/" . $comicDirectory . "/comic_data.json";

                    $comicData = json_decode(file_get_contents($jsonFilePath), true);

                    // Loop through branches
                    foreach ($comicData['branches'] as &$branch) {
                        // Get the first branch dynamically
                        $firstBranch = reset($branch);
                        
                        // Check if a branch exists
                        if ($firstBranch) {
                            // Get the images for the specified branch
                            $comicImages = $firstBranch['images'];
                            break; // Break out of the loop once the branch is found
                        }
                    }
                    

                    $publicSwitch = isset($comicData["public"]) ? $comicData["public"] : false;


                    // Check if the JSON data contains an "images" array
                    if (isset($comicImages) && count($comicImages) > 0) {
                        // Get the first image's information
                        $firstImage = $comicImages[0];
                        $imageName = $firstImage["name"];
                        $imagePath = "data/" . $comicDirectory . "/" . $imageName;
                    }

                    echo '<div class="list-item"><a class="list-preview-container list-item-text" href="edit.php?comic=' . $comicDirectory . '&branch=1">';

                    // Check if the file extension is JSON
                    $fileExtension = pathinfo($imagePath, PATHINFO_EXTENSION);
                    if (strtolower($fileExtension) === 'json') {
                        // Display the JSON file using Structure 2
                        
                        
                        if (isset($firstImage["background"])) {
                            $backgroundName = $firstImage["background"];
                            $backgroundPath = "data/" . $comicDirectory . "/" . $backgroundName;

                            // Display the JSON file using Structure 2
                            echo "<div class='animation-panel-preview background-container' id='animation-panel-$comicDirectory' style='background:url(\"" . $backgroundPath . "\")'></div>";
                        }
                        else {
                            // Display the JSON file using Structure 2
                            echo '<div class="animation-panel-preview" id="animation-panel-' . $comicDirectory . '"></div>';
                        }


                        echo '<script>
                                

                                var animationView' . str_replace('-', '', $comicDirectory) . ' = bodymovin.loadAnimation({
                                    container: document.getElementById("animation-panel-' . $comicDirectory . '"),
                                    path: "' . $imagePath . '",
                                    render: "svg",
                                    loop: true,
                                    autoplay: false
                                });
                            </script>';
                    } else {
                        // Display the image using the existing code
                        

                        if (isset($firstImage["background"])) {
                            $backgroundName = $image["background"];
                            $backgroundPath = "data/" . $comicDirectory . "/" . $backgroundName;

                            // Display the image using the existing code
                            echo '<img class="image-preview background-container" src="' . $imagePath . '" style=\'background:url(" . $backgroundPath . ")\'>';
                        }
                        else {
                            // Display the image using the existing code
                            echo '<img class="image-preview" src="' . $imagePath . '">';
                        }
                    }

                    if(!$publicSwitch){echo '<img src="media/lock.svg">';}
                    echo '<span>' . $comicName . '</span></a>';
                    echo '<a class="icon-link" href="view.php?comic=' . $comicDirectory . '"><img class="list-icon" src="media/eye.svg"></a>';
                    // echo '<img data-comic-directory="' . $comicDirectory . '" class="list-icon" src="media/delete.svg">';
                    include_once "include/inc-overflow-menu-options.php";
                    if($publicSwitch){
                        $overflowOptions = overflowOptions(["private", "duplicate", "export", "delete"], $comicDirectory);
                    } else {
                        $overflowOptions = overflowOptions(["public", "duplicate", "export", "delete"], $comicDirectory);
                    }
                    include "include/inc-overflow-menu.php";
                    echo '</div>';

                }
            } else {
                echo "<li>Keine Comics gefunden.</li>";
            }
            ?>
        </div>
    </main>

    <?php include "include/inc-footer.php"; ?>

    <script>

        // Profile menu toggle
        document.addEventListener('DOMContentLoaded', function () {
            const profileIcon = document.getElementsByClassName('profile-icon')[0];
            const nav = document.getElementsByClassName('profile-nav')[0];

            profileIcon.addEventListener('click', function () {

                if (nav.style.display === 'block') {
                    nav.style.display = 'none';
                } else {
                    nav.style.display = 'block';
                }
            });
        });

        // delete comic trigger
        var deleteTrigger = document.querySelectorAll('span[data-option="delete"]');
        deleteTrigger.forEach(function(icon) {
            icon.addEventListener('click', function() {
                var comicDirectory = this.getAttribute('data-comic-directory');
                deleteComic(comicDirectory);
            });
        });

        // download comic trigger
        var downloadTrigger = document.querySelectorAll('span[data-option="export"]');
        downloadTrigger.forEach(function(icon) {
            icon.addEventListener('click', function() {
                var comicDirectory = this.getAttribute('data-comic-directory');
                downloadComic(comicDirectory);
            });
        });

        // Set comic public trigger
        var setPublicTrigger = document.querySelectorAll('span[data-option="setPublic"]');
        setPublicTrigger.forEach(function(icon) {
            icon.addEventListener('click', function() {
                var comicDirectory = this.getAttribute('data-comic-directory');
                togglePublicState(comicDirectory, "public");
            });
        });

        // Set comic private trigger
        var setPrivateTrigger = document.querySelectorAll('span[data-option="setPrivate"]');
        setPrivateTrigger.forEach(function(icon) {
            icon.addEventListener('click', function() {
                var comicDirectory = this.getAttribute('data-comic-directory');
                togglePublicState(comicDirectory, "private");
            });
        });
        
        // Set comic private trigger
        var duplicateTrigger = document.querySelectorAll('span[data-option="duplicate"]');
        duplicateTrigger.forEach(function(icon) {
            icon.addEventListener('click', function() {
                var comicDirectory = this.getAttribute('data-comic-directory');
                duplicateComic(comicDirectory);
            });
        });

    </script>
</body>
</html>