

<div id="slider-container" class="slider-container hide-element">
    <h3>Position</h3>
    <table>
        <tr>
            <td>
                <label for="widthSlider">Width:</label>
            </td>
            <td>
                <label for="heightSlider">Height:</label>
            </td>
        </tr>
        <tr>
            <td>
                <input type="range" id="widthSlider" min="0" max="100" value="100" onmouseup="updateLinkProperties();">
            </td>
            <td>
                <input type="range" id="heightSlider" min="0" max="100" value="100" onmouseup="updateLinkProperties();">
            </td>
        </tr>
        <tr>
            <td>
                <label for="leftSlider">Left:</label>
            </td>
            <td>
                <label for="topSlider">Top:</label>
            </td>
        </tr>
        <tr>
            <td>
                <input type="range" id="leftSlider" min="0" max="100" value="0" onmouseup="updateLinkProperties();">
            </td>
            <td>
                <input type="range" id="topSlider" min="0" max="100" value="0" onmouseup="updateLinkProperties();">
            </td>
        </tr>
    </table>
    <h3>Properties</h3>
        <?php 
            if (isset($comicImages[$imageIndex]["links"])) {

                foreach ($comicImages[$imageIndex]["links"] as $index => $linkData) {
                    $linkTargetOption = "";
                    $linkIndex = $linkData["index"];
                    if (isset($linkData["target"]) && $linkData["target"] == "_blank") {
                        $linkTargetOption = "checked";
                    }

                    echo "<div id='target-container-$linkIndex' class='target-container'>";
                    echo "<label for='target-$linkIndex'>Open in new Tab</label>";
                    echo "<input type='checkbox' name='open-in-new-tab' id='target-$linkIndex' $linkTargetOption>";
                    echo "</div>";

                }
            }
        ?>
</div>

<div class="list-title">
    <h2>Links:</h2>
    <img id="new-link-button" class="icon float-right" src="media/plus.svg" alt="new link" tabindex="0" required>
</div>

<?php 

    // datalist with all branchnames
    include "inc-branch-name-list.php";

    echo "<datalist id='branch-list'>";

    foreach ($branchList as $key => $branchListId) {
        echo "<option value='view.php?comic=" . $comicId . "&branch=" . $branchListId . "'>" . $branchNameList[$key] . "</option>";
    }

    echo "</datalist>";



    if (isset($comicImages[$imageIndex]["links"])) {

        foreach ($comicImages[$imageIndex]["links"] as $index => $linkData) {
            $link = $linkData["link"];
            $linkIndex = $linkData["index"];


            // display branch name when relative link
            if (str_contains($link, "comic=$comicId&branch=")) {
                // get branch id
                $branchListId = str_replace("view.php?comic=$comicId&branch=", "", $link);
                // get branch array key
                $branchNameKey = array_search($branchListId, $branchList);
                // get display link
                $link = $branchNameList[$branchNameKey];
                
            }
    
            // Wähle eine Hintergrundfarbe basierend auf dem Link-Index
            $backgroundColor = $backgroundColors[$index % count($backgroundColors)];
    
            // Loop througt the link items:
        ?>

            <div class='link-item list-link-<?= $linkIndex; ?>' style='background-color: <?= $backgroundColor; ?>;'>
                <div id='link-update-container-<?= $linkIndex; ?>' class='inline-form hide-element'>
                    <input type='text' list='branch-list' id='link-new-url-<?= $linkIndex; ?>' placeholder='Enter URL' value='<?= htmlspecialchars($link); ?>'>
                    <img class='icon save-link-update-button' src='media/checkmark.svg' alt='update link' tabindex='0'>
                    <img class='icon delete-link-button' src='media/x.svg' alt='close update field' tabindex='0'>
                </div>
                <span class='list-link' id='link-input-<?= $linkIndex; ?>'><?= htmlspecialchars($link); ?></span>
                <div id='link-actions-<?= $linkIndex; ?>'>
                    <img class='icon update-link-button' src='media/pen.svg' alt='edit link' tabindex='0'>
                    <img class='icon delete-link-button' src='media/x.svg' alt='delete' data-index='<?= $linkIndex; ?>' tabindex='0'>
                </div>
            </div>


        <?php
    }
}
?>

<div id="link-input-container" style="display: none;">
    <div class="link-item">
        <input type="text" list="branch-list" id="link-input" placeholder="Enter URL">
        <option value=""></option>
        <img class="icon-small" id="save-link-button" src="media/checkmark.svg" alt="add link" tabindex="0">
    </div>
</div>

<!-- Füge diese Slider-Elemente in dein HTML-Dokument ein -->
<script>
    const targetImage = document.getElementById('targetImageContainer');
    const linkDivs = [];

    

    <?php
    if (isset($images["links"])) {
        foreach ($images["links"] as $index => $linkData) {
            $linkIndex = $linkData["index"];

            $backgroundColor = $backgroundColors[$index % count($backgroundColors)];

            echo "var linkDiv = document.createElement('div');";
            echo "linkDiv.classList.add('linkBox');";
            echo "linkDiv.style.backgroundColor = '" . $backgroundColor . "';";
            echo "linkDiv.style.zIndex = " . $linkIndex . " + 100;";

            echo "linkDiv.setAttribute('tabindex', '0');";

            // Überprüfe, ob es gespeicherte Werte für das DIV gibt
            if (isset($linkData["width"])) {
                // Verwende die gespeicherten Werte, falls vorhanden
                $width = $linkData["width"];
                $height = $linkData["height"];
                $left = $linkData["left"];
                $top = $linkData["top"];
            } else {
                // Verwende Standardwerte, wenn keine gespeicherten Werte vorhanden sind
                $width = 100;
                $height = 100;
                $left = 0;
                $top = 0;
            }

            echo "linkDiv.style.width = '{$width}%';";
            echo "linkDiv.style.height = '{$height}%';";
            echo "linkDiv.style.left = '{$left}%';";
            echo "linkDiv.style.top = '{$top}%';";

            echo "linkDivs.push(linkDiv);"; // Füge das DIV zum Array hinzu
        }
    }
?>

    // Füge die erstellten DIVs zum Container hinzu
    linkDivs.forEach(function (linkDiv, index) {
        linkDiv.id = `linkDiv-${index + 1}`;
        targetImage.appendChild(linkDiv);
    });

    // Verfolge das ausgewählte DIV
    let selectedDiv = null;

    targetImage.addEventListener('click', function (event) {
        // Überprüfe, ob ein DIV ausgewählt wurde
        if (event.target.classList.contains('linkBox')) {
            // Hebe die Auswahl des vorherigen DIVs auf, wenn vorhanden
            if (selectedDiv) {
                selectedDiv.style.border = '3px solid #000000';
            }

            // Markiere das ausgewählte DIV
            selectedDiv = event.target;
            selectedDiv.style.border = '3px solid #ff0000';

            // get link index
            const linkIndex = selectedDiv.id.split('-')[1];

            targetId = "target-container-" + linkIndex;

            showElement("slider-container");
            hideByClassName("target-container");
            showElement(targetId);

            // Aktualisiere die Slider-Werte entsprechend den Eigenschaften des ausgewählten DIVs
            widthSlider.value = parseFloat(selectedDiv.style.width);
            heightSlider.value = parseFloat(selectedDiv.style.height);
            leftSlider.value = parseFloat(selectedDiv.style.left);
            topSlider.value = parseFloat(selectedDiv.style.top);
        }
    });


    function updateLinkProperties() {
        if (selectedDiv) {
            // Aktualisiere die Slider-Werte entsprechend den Eigenschaften des ausgewählten DIVs
            const newWidth = widthSlider.value;
            const newHeight = heightSlider.value;

            // Berechne die maximal zulässigen Werte für left und top
            const maxWidth = 100 - newWidth;
            const maxHeight = 100 - newHeight;

            // Aktualisiere die left- und top-Werte, um sicherzustellen, dass das DIV innerhalb des Bildes bleibt
            let newLeft = parseFloat(leftSlider.value);
            let newTop = parseFloat(topSlider.value);

            // Überprüfe und korrigiere die left- und top-Werte
            if (newLeft > maxWidth) {
                newLeft = maxWidth;
            }

            if (newTop > maxHeight) {
                newTop = maxHeight;
            }

            // Aktualisiere die DIV-Eigenschaften
            selectedDiv.style.width = newWidth + '%';
            selectedDiv.style.height = newHeight + '%';
            selectedDiv.style.left = newLeft + '%';
            selectedDiv.style.top = newTop + '%';

            // Speichere die aktualisierten Werte in der JSON-Datei über AJAX
            const linkIndex = selectedDiv.id.split('-')[1];
            const url = "functions/fun-update-link.php";
            const params = `comicName=<?php echo $comicId; ?>&image=<?php echo $imageName; ?>&branchId=<?php echo $branchId; ?>&linkIndex=${linkIndex}&width=${newWidth}&height=${newHeight}&left=${newLeft}&top=${newTop}`;

            const xhr = new XMLHttpRequest();
            xhr.open("POST", url, true);
            xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            xhr.onreadystatechange = function () {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    // Hier kannst du die Antwort verarbeiten, falls nötig
                    console.log(xhr.responseText);
                }
            };
            xhr.send(params);
        }
    }


    document.addEventListener('DOMContentLoaded', function() {
        // Get all checkboxes with the name 'open-in-new-tab'
        var checkboxes = document.querySelectorAll('input[type="checkbox"][name="open-in-new-tab"]');

        // Add change event listener to each checkbox
        checkboxes.forEach(function(checkbox) {
            checkbox.addEventListener('change', function() {
                // Extract the link index from the checkbox id
                var linkIndex = checkbox.id.split('-')[1];

                // Construct the parameters for the AJAX request
                var params = `comicName=<?php echo $comicId; ?>&image=<?php echo $imageName; ?>&branchId=<?php echo $branchId; ?>&linkIndex=${linkIndex}&openInNewTab=${checkbox.checked ? 1 : 0}`;

                // AJAX request
                var xhr = new XMLHttpRequest();
                xhr.open("POST", "functions/fun-update-link-target.php", true);
                xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
                xhr.onreadystatechange = function () {
                    if (xhr.readyState == 4 && xhr.status == 200) {
                        // Handle response if needed
                        console.log(xhr.responseText);
                    }
                };
                xhr.send(params);
            });
        });
    });


    document.addEventListener('DOMContentLoaded', function() {
        // Get all elements with the class 'link-item'
        var linkItems = document.querySelectorAll('.link-item');

        // Add click event listener to each link item
        linkItems.forEach(function(linkItem) {
            linkItem.addEventListener('click', function() {
                // Extract the link index from the class name
                var linkIndex = linkItem.classList[1].split('-')[2]; // Assuming class format: list-link-$linkIndex

                // Simulate click on corresponding linkDiv
                var linkDiv = document.getElementById('linkDiv-' + linkIndex);
                if (linkDiv) {
                    linkDiv.click(); // Simulate click event
                }
            });
        });
    });
    



    widthSlider.addEventListener('input', function () {
        const value = this.value;
        // Begrenze die Breite auf maximal 100% - left-Wert
        selectedDiv.style.width = Math.min(value, 100 - parseFloat(selectedDiv.style.left)) + '%';
    });

    heightSlider.addEventListener('input', function () {
        const value = this.value;
        // Begrenze die Höhe auf maximal 100% - top-Wert
        selectedDiv.style.height = Math.min(value, 100 - parseFloat(selectedDiv.style.top)) + '%';
    });

    leftSlider.addEventListener('input', function () {
        const value = this.value;
        // Begrenze den left-Wert auf maximal 100% - width-Wert
        selectedDiv.style.left = Math.min(value, 100 - parseFloat(selectedDiv.style.width)) + '%';
    });

    topSlider.addEventListener('input', function () {
        const value = this.value;
        // Begrenze den top-Wert auf maximal 100% - height-Wert
        selectedDiv.style.top = Math.min(value, 100 - parseFloat(selectedDiv.style.height)) + '%';
    });

</script>
