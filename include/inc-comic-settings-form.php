<?php
// Laden Sie die JSON-Datei mit den aktuellen Einstellungen
$jsonFilePath = "data/" . $comicName . "/comic_data.json";
$jsonParentFilePath = "comic_data.json";

if (file_exists($jsonFilePath)) {
    $jsonData = json_decode(file_get_contents($jsonFilePath), true);
    $imageWidth = isset($jsonData["imageWidth"]) ? $jsonData["imageWidth"] : 960;
    $hexColor = isset($jsonData["hexColor"]) ? $jsonData["hexColor"] : "";
    $fullscreen = isset($jsonData["fullscreen"]) ? $jsonData["fullscreen"] : false;
    $publicSwitch = isset($jsonData["public"]) ? $jsonData["public"] : false;
    $verticaly = isset($jsonData["verticaly"]) ? $jsonData["verticaly"] : false;
    $comicNameShort = isset($jsonData["comicName"]) ? $jsonData["comicName"] : false;
    

    if ($fullscreen) {
        $fullscreenOutput = "checked";
    } else {
        $fullscreenOutput = "";
    }

    if ($publicSwitch) {
        $publicSwitchOutput = "checked";
    } else {
        $publicSwitchOutput = "";
    }

    if ($verticaly) {
        $verticalyOutput = "checked";
    } else {
        $verticalyOutput = "";
    }

} else {
    // Fallback-Werte, wenn die JSON-Datei nicht gefunden wird
    $imageWidth = 960;
    $hexColor = "";
}
?>


<div class="settings-tabs">
    <h3>Settings</h3>
    <span onclick="toggleTabs('general-settings-form')" class="tab" tabindex="0">General</span>
    <span onclick="toggleTabs('branch-settings-form')" class="tab" tabindex="0">Branch</span>
    <span onclick="toggleTabs('export-settings-form')" class="tab" tabindex="0">Export</span>
</div>
<div class="settings-container"> 

    <form class="settings-form" id="general-settings-form" method="post" action="functions/fun-edit-settings.php">

        <input type="hidden" name="comicName" value="<?php echo $comicName; ?>">

        <div class="settings-panel">
            <h4>Comic</h4>
            <div class="settings-element">
                <span>Name</span>
                <input type="text" id="new-comic-name" name="new-comic-name" value="<?php echo $comicNameShort; ?>">
            </div>
            <div class="settings-element">
                <span>Public</span>
                <label class="switch" for="publicswitch" tabindex="0">
                    <input class="slider-checkbox" type="checkbox" id="publicswitch" name="publicswitch" <?php echo $publicSwitchOutput; ?>>
                    <div class="slider round"></div>
                </label>
            </div>
            <div class="settings-element">
                <span>Delete Comic</span>
                <input type="button" id="delete-comic-button" name="delete-comic" class="button button-danger" value="DELETE" tabindex="0" onclick="deleteComic('<?php echo $comicName;?>')">
            </div>
        </div>

        <div class="settings-panel">
            <h4>Graphics</h4>
            <div class="settings-element">
                <span>Fullscreen</span>
                <label class="switch" for="fullscreen" tabindex="0">
                    <input class="slider-checkbox" type="checkbox" id="fullscreen" name="fullscreen" <?php echo $fullscreenOutput; ?>>
                    <div class="slider round"></div>
                </label>
            </div>
            <div class="settings-element">
                <span>Width (<span id="imageWidthValue"><?php echo $imageWidth; ?></span> px)</span>
                <input type="range" id="imageWidth" name="imageWidth" min="960" max="1920" value="<?php echo $imageWidth; ?>" onchange="updateImageWidth(this.value)">
            </div>
            <div class="settings-element">
                <span>Background Color</span>
                <input type="text" id="hexColor" name="hexColor" placeholder="Enter Hex Color Code" value="<?php echo $hexColor; ?>">
            </div>
        </div>
    
        <div id="submitContainer" class="submit-container">
            <button class="button" type="submit" id="submitButton">Submit</button>
        </div>
    </form>
    <form class="settings-form" id="branch-settings-form" method="post" action="functions/fun-edit-branch-settings.php">

    <input type="hidden" name="comicName" value="<?php echo $comicName; ?>">

        <div class="settings-panel">
            <h4>Branch</h4>
            <input type="hidden" name="branchId" value="<?php echo $branchId; ?>">
            <div class="settings-element">
                <span>Name</span>
                <input type="text" id="new-branch-name" name="branchName" value="<?php echo $branchName; ?>">
            </div>
            <div class="settings-element">
                <span>Verticaly</span>
                <label class="switch" for="verticaly" tabindex="0">
                    <input class="slider-checkbox" type="checkbox" id="verticaly" name="verticaly" <?php echo $verticalyOutput; ?>>
                    <div class="slider round"></div>
                </label>
            </div>
            <div class="settings-element">
                <span>Delete Branch</span>
                <input type="button" id="delete-branch-button" name="delete-branch" class="button button-danger" value="DELETE" tabindex="0" onclick="deleteBranch('<?php echo $comicName . '\', \'' . $branchId;?>')">
            </div>
        </div>

        <div id="submitContainer" class="submit-container">
            <button class="button" type="submit" id="submitButton">Submit</button>
        </div>

    </form>
    <form class="settings-form" id="export-settings-form" method="post" action="functions/fun-export-comic.php">

    <input type="hidden" name="comicName" value="<?php echo $comicName; ?>">

        <div class="settings-panel">
                <h4>Export settings</h4>
                <div class="settings-element">
                    <span>Include viewer</span>
                    <label class="switch" for="include-viewer" tabindex="0">
                        <input class="slider-checkbox" type="checkbox" id="include-viewer" name="include-viewer">
                        <div class="slider round"></div>
                    </label>
                </div>
                <div class="settings-element">
                    <i>Includes the client side file structure including the file to view the comic.</i>
                </div>
            </div>

        <div id="submitContainer" class="submit-container">
            <button class="button" type="submit" id="submitButton">Export</button>
        </div>

    </form>
</div>