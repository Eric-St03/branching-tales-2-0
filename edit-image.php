<!DOCTYPE html>
<html lang="en">
<head>
    <title>Comic - Edit image</title>
    <?php include "include/inc-head.php"; ?>
</head>
<body>
    <main class="edit">
        <?php

        include "include/inc-color-list.php";

        if (isset($_GET["comic"]) && isset($_GET["image"])) {
            $comicId = $_GET["comic"];
            $imageName = $_GET["image"];

            if (isset($_GET["branch"])) {
                $branchId = $_GET["branch"];
            } else {
                $branchId = "1";
            }
            
            // Zeigen Sie den aktuellen Comic-Titel an
            echo "<div class='list-title'>";
            echo "<h1>$imageName</h1>";
            echo '<a class="float-right" href="edit.php?comic=' . $comicId . '&branch=' . $branchId . '"><img class="icon" src="media/x.svg" alt="close"><br class="float-clear"></a>';
            echo "</div>";


            // Hier sollten Sie den Pfad zur JSON-Datei des Comics basierend auf der Comic-ID festlegen
            $jsonFilePath = "data/" . $comicId . "/comic_data.json";

            if (file_exists($jsonFilePath)) {
                // Laden Sie die vorhandene JSON-Datei
                $existingData = json_decode(file_get_contents($jsonFilePath), true);

                // Loop through branches
                foreach ($existingData['branches'] as &$branch) {
                    // Check if the branch ID exists in the current branch
                    if (isset($branch[$branchId])) {
                        // Get the images for the specified branch
                        $comicImages = $branch[$branchId]['images'];
                        break; // Break out of the loop once the branch is found
                    }
                }

                // load image and background, if exists
                $foundImage = null;
                $backgroundName = null;
                foreach ($comicImages as $imageIndex => $images) {
                    if ($images["name"] === $imageName) {
                        $foundImage = $imageName;

                        if (isset($images["background"])) {
                            $backgroundName = $images["background"];
                        }

                        break;
                    }
                }

                $backgroundPath = "data/" . $comicId . "/" . $backgroundName;

                if ($foundImage) {
                    // Bildpfad erstellen
                    $imagePath = "data/" . $comicId . "/" . $foundImage;

                    // Show image with or without background
                    if (isset($backgroundPath)) {

                        echo "<div class='image-edit-parent-container'><div class='image-edit-container background-container' id='targetImageContainer' style='background:url(\"" . $backgroundPath . "\")'>";
                    }
                    else {
                        echo "<div class='image-edit-parent-container'><div class='image-edit-container' id='targetImageContainer'>";
                    }
                   

                    // Check if the file extension is JSON
                    $fileExtension = pathinfo($imagePath, PATHINFO_EXTENSION);
                    if (strtolower($fileExtension) === 'json') {
                        // Display the JSON file using Structure 2
                        echo "<div class='animation-panel-edit' id='animation-panel-edit'></div>";
                        echo "<script>
                                var animationEdit = bodymovin.loadAnimation({
                                    container: document.getElementById('animation-panel-edit'),
                                    path: '$imagePath',
                                    render: 'svg',
                                    loop: true,
                                    autoplay: true
                                });
                            </script>";
                    } else {
                        // Display the image using the existing code
                        echo "<img class='image-edit' src='$imagePath' alt='$imageName'>";
                    }

                    echo "</div>";

                    // include action menu
                    include "include/inc-actionmenu-image.php";

                    echo "</div>";


                    // include script to add / update links
                    include "include/inc-update-links.php";

                } else {
                    echo "Bild nicht gefunden.";
                }

            } else {
                echo "Comic-Liste nicht gefunden.";
            }
        } else {
            echo "Kein Comic ausgewählt.";
        }
        ?>

        <div class="button-container">
            <a class="button secondary-bt" href="edit.php?<?php echo "comic=$comicId&branch=$branchId"; ?>">Close</a>
        </div>

    <main>

    <?php include "include/inc-footer.php"; ?>

    <script>
        function isValidURL(str) {
            const urlPattern = new RegExp(
                '^(https?:\\/\\/|www.|mailto:|)' +
                '(([a-z\\d]([a-z\\d-\\+@]*[a-z\\d])*)\\.)+[a-z]{2,}|' +
                '((\\d{1,3}\\.){3}\\d{1,3})' +
                '(\\:\\d+)?' +
                '(\\/[-a-z\\d%_.~+]*)*' +
                '(\\?[;&a-z\\d%_.~+=-]*)?' +
                '(\\#[-a-z\\d_]*)?$', 'i'
            );

            return !!urlPattern.test(str);
        }

        function isValidTelNumber(str) {
            const telPattern = /^tel:\+?[0-9]{1,3}[-\s]?[0-9()\-.\s]{3,}$/;
            return telPattern.test(str);
        }

        function isValidInput(str) {
            return isValidURL(str) || isValidTelNumber(str);
        }


        document.addEventListener("DOMContentLoaded", function () {
            // Elemente aus dem DOM abrufen
            const newLinkButton = document.getElementById("new-link-button");
            const linkInputContainer = document.getElementById("link-input-container");
            var linkInput = document.getElementById("link-input");
            const saveLinkButton = document.getElementById("save-link-button");

            // Klick-Ereignis für "New Link" hinzufügen
            newLinkButton.addEventListener("click", function () {
                linkInputContainer.style.display = "block";
            });

            // Klick-Ereignis für "Save" hinzufügen
            saveLinkButton.addEventListener("click", function () {
                const url = linkInput.value;

                // Überprüfen, ob die eingegebene URL gültig ist
                if (isValidInput(url)) {
                    // Ziel-URL für die AJAX-Anfrage festlegen
                    const targetUrl = "functions/fun-add-link.php";

                    // AJAX-Anfrage vorbereiten
                    const xhr = new XMLHttpRequest();
                    const params = `comicName=${encodeURIComponent('<?=$comicId; ?>')}&image=${encodeURIComponent('<?= $imageName; ?>')}&url=${encodeURIComponent(url)}&branchId=${encodeURIComponent('<?= $branchId; ?>')}`;

                    xhr.open("POST", targetUrl, true);
                    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

                    // AJAX-Anfrage senden
                    xhr.onreadystatechange = function () {
                        if (xhr.readyState == 4 && xhr.status == 200) {
                            // Hier kannst du die Antwort verarbeiten, falls nötig
                            console.log(xhr.responseText);

                            location.reload();
                        }
                    };

                    xhr.send(params);

                } else {
                    // Ungültige URL, zeige eine Fehlermeldung an oder ergreife andere Maßnahmen
                    alert("Bitte geben Sie eine gültige URL ein.");
                }

            });

            linkInput.addEventListener("keydown", function(e) {
                if (e.key === "Enter") {
                e.preventDefault(); // prevent form submission or newlines
                saveLinkButton.click(); // trigger click programmatically
                }
            });

            // Klick-Ereignis für das Löschen von Links
            document.addEventListener("click", function (event) {
                if (event.target.classList.contains("delete-link-button")) {
                    const linkIndex = event.target.getAttribute("data-index");
                    const linkInput = document.getElementById(`link-input-${linkIndex}`);

                    // Stellen Sie sicher, dass der Link-Index gültig ist
                    if (linkIndex) {
                        // AJAX-Anfrage zum Löschen des Links
                        const targetUrl = "functions/fun-remove-link.php";
                        const xhr = new XMLHttpRequest();
                        const params = `comicName=${encodeURIComponent('<?= $comicId; ?>')}&image=${encodeURIComponent('<?= $imageName; ?>')}&branchId=${encodeURIComponent('<?= $branchId; ?>')}&linkIndex=${linkIndex}`;

                        xhr.open("POST", targetUrl, true);
                        xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

                        xhr.onreadystatechange = function () {
                            if (xhr.readyState == 4 && xhr.status == 200) {
                                // Erfolgreiche Antwort von fun-remove-link.php
                                // Hier kannst du die Antwort verarbeiten, falls nötig
                                console.log(xhr.responseText);

                                location.reload();
                            }
                        };

                        xhr.send(params);
                    }
                }
            });
        });

        // == Update the link url ==

        // Event listeners update link
        document.addEventListener('DOMContentLoaded', function() {
        // Clicks on save buttons
        document.addEventListener('click', function(e) {
            if (e.target.closest('.save-link-update-button')) {
                const btn = e.target.closest('.save-link-update-button');
                const input = btn.closest('.link-item').querySelector('input');
                if (!input) return;
                const linkIndex = input.id.split('-').pop();
                updateLinkUrl(linkIndex);
            }
            if (e.target.closest('.delete-link-button')) {
                const btn = e.target.closest('.delete-link-button');
                const input = btn.closest('.link-item').querySelector('input');
                if (!input) return;
                const linkIndex = input.id.split('-').pop();
                hideElement(`link-update-container-${linkIndex}`);
                showElement(`link-input-${linkIndex}`);
                showElement(`link-actions-${linkIndex}`);
            }
            if (e.target.closest('.update-link-button')) {
                const btn = e.target.closest('.update-link-button');
                const input = btn.closest('.link-item').querySelector('input');
                if (!input) return;
                const linkIndex = input.id.split('-').pop();
                showElement(`link-update-container-${linkIndex}`);
                hideElement(`link-input-${linkIndex}`);
                hideElement(`link-actions-${linkIndex}`);
            }
        });

        // Pressing Enter inside any .link-item input triggers its save button
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && e.target.matches('.link-item input')) {
                e.preventDefault();
                const saveBtn = e.target.closest('.link-item').querySelector('.save-link-update-button');
                if (saveBtn) saveBtn.click();
                }
            });
        });


        // Ajax function update link url
        function updateLinkUrl(linkIndex) {
            var newLinkInput = document.getElementById('link-new-url-' + linkIndex);
            var newLink = newLinkInput.value;

            // Check if the entered URL is valid
            if (isValidInput(newLink)) {
                var xhr = new XMLHttpRequest();
                var url = "functions/fun-update-link.php"; 
                var params = `comicName=${encodeURIComponent("<?= $comicId?>")}&branchId=${encodeURIComponent("<?= $branchId?>")}&image=${encodeURIComponent("<?= $imageName?>")}&linkIndex=${linkIndex}&newLink=${encodeURIComponent(newLink)}`;
                xhr.open("POST", url, true);

                xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

                xhr.onreadystatechange = function () { 
                    if (xhr.readyState == 4 && xhr.status == 200) {
                        location.reload();
                    }
                }
                xhr.send(params);
            } else {
                var options = document.querySelectorAll('#branch-list option');
                var matchFound = false;

                for (var i = 0; i < options.length; i++) {
                    if (options[i].text === newLink) {
                        newLinkInput.value = options[i].value;
                        matchFound = true; // Set flag to indicate a match was found
                        break; // Exit the loop once a match is found
                    }
                }

                if (matchFound) {
                    // Call the function again only if a match was found
                    updateLinkUrl(linkIndex);
                } else {
                    alert("Bitte geben Sie eine gültige URL ein.");
                }
            }
        }

    </script>

</body>
</html>
