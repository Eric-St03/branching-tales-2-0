<!DOCTYPE html>
<html lang="en">
<head>
    <title>Comic Viewer</title>
    <?php 
    
        include "include/inc-head.php";

        if (isset($_GET["comic"])) {                

            $comicName = $_GET["comic"];
            $jsonFilePath = "data/" . $comicName . "/comic_data.json";

            // check if comic is embedded
            $embeddedComic = false;
            $embeddedUrlText = "";
            if (isset($_GET["embedded"]) && $_GET["embedded"] == true) {
                $embeddedComic = true;
                $embeddedUrlText = "&embedded=true";
            }

            if (file_exists($jsonFilePath)) {
                // Laden Sie die vorhandene JSON-Datei
                $existingData = json_decode(file_get_contents($jsonFilePath), true);


                // check if public
                if (!(isset($existingData["public"]) ? $existingData["public"] : false)) {
                    include "../admin/check-login.php";
                    $userName = checkLogin("../admin");
                }
                
                $fullscreen = $existingData["fullscreen"];

                if (isset($existingData["verticaly"]) && $existingData["verticaly"] == "on") {
                    $scrollDirection = "horizontal-scroll";
                    $fullscreen = true;
                }

                // implement stored css styles
                echo "<style> .image-container {";

                // Stellen Sie die Bildbreite als CSS-Stil ein
                if ($fullscreen) {
                    echo "max-width: 100% !important;";
                } elseif (isset($existingData["imageWidth"])) {
                    $imageWidth = $existingData["imageWidth"] . "px";
                    echo "max-width: $imageWidth !important;";
                }

                // Stellen Sie die Hintergrundfarbe als CSS-Stil ein
                if (isset($existingData["hexColor"])) {
                    $hexColor = $existingData["hexColor"];
                    echo "background: $hexColor !important;";
                }

                echo "} body {";

                // Stellen Sie die Hintergrundfarbe als CSS-Stil ein
                if (isset($existingData["hexColor"])) {
                    $hexColor = $existingData["hexColor"];
                    echo "background: $hexColor !important;";
                }

                echo "}</style>";
            }
        }
        
    ?>
</head>
<body>

    <main>
        <div class="image-container <?php echo $scrollDirection?>">
            <?php
            if (isset($comicName)) {

                if (isset($_GET["branch"])) {
                    $branchId = $_GET["branch"];
                } else {
                    $branchId = 1;
                }

                if (file_exists($jsonFilePath)) {

                    $comicImages = [];

                    // Loop through branches
                    foreach ($existingData['branches'] as $branch) {
                        // Check if the branch ID exists in the current branch
                        if (isset($branch[$branchId])) {
                            // Get the images for the specified branch
                            $comicImages = $branch[$branchId]['images'];
                            break; // Break out of the loop once the branch is found
                        }
                    }

                    // Sortieren Sie die Bilder nach der "order" in aufsteigender Reihenfolge
                    usort($comicImages, function($a, $b) {
                        return $a["order"] - $b["order"];
                    });

                    // Durchlaufen Sie die Bilder des Comics und zeigen Sie sie in der Reihenfolge an
                    foreach ($comicImages as $image) {
                        $imageName = $image["name"];
                        $imageOrder = $image["order"];
                        $imagePath = "data/" . $comicName . "/" . $imageName;
                        $playmode = (isset($image["playmode"]) ? $image["playmode"] : 'visible');

                        if (isset($image["background"])) {
                            $backgroundName = $image["background"];
                            $backgroundPath = "data/" . $comicName . "/" . $backgroundName;

                            echo "<div class='image-comic-container background-container' style='background:url(\"" . $backgroundPath . "\")'>";
                        }
                        else {
                            echo "<div class='image-comic-container'>";
                        }
                        
                    
                        // Check if the file extension is JSON
                        $fileExtension = pathinfo($imagePath, PATHINFO_EXTENSION);
                        if (strtolower($fileExtension) === 'json') {
                            // Display the JSON file using Structure 2
                            echo "<div class='animation-panel' id='animation-panel-$imageOrder'></div>";
                            echo "<script>
                                    var container$imageOrder = document.getElementById('animation-panel-$imageOrder');

                                    var animation$imageOrder = bodymovin.loadAnimation({
                                        container: container$imageOrder,
                                        path: '$imagePath',
                                        renderer: 'svg',
                                        loop: true,
                                        autoplay: " . ($playmode === 'autoplay' ? 'true' : 'false') . "
                                    });

                                    if ('$playmode' === 'visible') {
                                        animation$imageOrder.addEventListener('DOMLoaded', function() {
                                        setupVisible(animation$imageOrder);
                                        });
                                    }

                                    if ('$playmode' === 'click') {
                                        animation$imageOrder.addEventListener('DOMLoaded', function() {
                                        setupClick(animation$imageOrder);
                                        });
                                    }
                                </script>";

                            // Check if there are saved links for the image
                            if (isset($image["links"])) {
                                // Loop through the saved links and create <a>-tags
                                foreach ($image["links"] as $linkData) {
                                    $link = $linkData["link"];

                                    // check if embedded should be added to relative link
                                    if ($embeddedComic && strpos($link, 'view.php') === 0) {
                                        $link = $link . $embeddedUrlText;
                                    }
                                    $linkTarget = "_self";
                                    if (isset($linkData["target"])) {
                                        $linkTarget = $linkData["target"];
                                    }
                                    $linkIndex = $linkData["index"];
                                    echo "<a href=\"$link\" target=\"$linkTarget\" style=\"position: absolute; width: {$linkData['width']}%; height: {$linkData['height']}%; left: {$linkData['left']}%; top: {$linkData['top']}%;\"></a>";
                                }
                            }
                        } else {
                            // Display the image using the existing code
                            echo "<img src=\"$imagePath\" alt=\"$imageName\">";
                    
                            // Check if there are saved links for the image
                            if (isset($image["links"])) {
                                // Loop through the saved links and create <a>-tags
                                foreach ($image["links"] as $linkData) {
                                    $link = $linkData["link"];
                                    if (isset($_GET["embedded"]) && strpos($link, 'view.php') === 0) {
                                        $link = $link . "&embedded=true";
                                    }
                                    $linkTarget = "_self";
                                    if (isset($linkData["target"])) {
                                        $linkTarget = $linkData["target"];
                                    }
                                    $linkIndex = $linkData["index"];
                                    echo "<a href=\"$link\" target=\"$linkTarget\" style=\"position: absolute; width: {$linkData['width']}%; height: {$linkData['height']}%; left: {$linkData['left']}%; top: {$linkData['top']}%;\"></a>";
                                }
                            }
                        }
                    
                        echo "</div>";
                    }
                    
                    
                } else {
                    echo "Comic-Liste nicht gefunden.";
                }
            } else {
                echo "Kein Comic ausgewählt.";
            }
            ?>
        </div>
    </main>

    <?php 
        if (!isset($_GET["embedded"])) {
            include "include/inc-footer.php"; 
        }
    ?>
    <script>
        
        const scrollContainer = document.querySelector(".horizontal-scroll");

        scrollContainer.addEventListener("wheel", (evt) => {
            evt.preventDefault();
            scrollContainer.scrollLeft += evt.deltaY;
        });

        function setupVisible(animation) {
            const container = animation.wrapper;

            const observer = new IntersectionObserver(
                (entries) => {
                entries.forEach(entry => {
                    const elementHeight = entry.boundingClientRect.height;
                    const visibleHeight = Math.min(entry.intersectionRect.height, window.innerHeight);
                    const visibleScreenRatio = visibleHeight / window.innerHeight;
                    const elementVisibilityRatio = entry.intersectionRatio;

                    // Play if element is at least 50% visible OR covers 40% of viewport height
                    if (entry.isIntersecting && (elementVisibilityRatio > 0.5 || visibleScreenRatio > 0.4)) {
                    animation.play();
                    } else {
                    animation.pause();
                    }
                });
                },
                { threshold: Array.from({length: 101}, (_, i) => i / 100) } // fine-grained thresholds for smoother transitions
            );

            observer.observe(container);
        }

        function setupClick(animation) {
            var container = animation.wrapper; // bodymovin’s root element
            container.style.cursor = 'pointer';
            container.addEventListener('click', () => {
                if (animation.isPaused) animation.play();
                else animation.pause();
            });
        }

    </script>
</body>
</html>
