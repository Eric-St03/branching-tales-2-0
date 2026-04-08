<!DOCTYPE html>
<html lang="en">
<head>
    <title>Comic - Edit</title>
    <?php include "include/inc-head.php"; ?>
    <link rel="stylesheet" href="css/OLD-style.css">
</head>
<body>
    <main class="edit">
        <?php
        if (isset($_GET["comic"])) {
            $comicName = $_GET["comic"];

            $branchId = 1;
            if (isset($_GET["branch"])) {
                $branchId = $_GET["branch"];
            }
            
            // Hier sollten Sie den Pfad zur JSON-Datei des Comics basierend auf der Comic-ID festlegen
            $jsonFilePath = "data/" . $comicName . "/OLD-comic_data.json";

            if (file_exists($jsonFilePath)) {
                // Laden Sie die vorhandene JSON-Datei
                $existingData = json_decode(file_get_contents($jsonFilePath), true);

                $comicImages = [];
                $branchIds = [];

                // Loop through branches
                foreach ($existingData['branches'] as $branch) {
                    // Check if the given branch ID exists
                    if (isset($branch[$branchId])) {
                        // Get the images for the specified branch
                        $comicImages = $branch[$branchId]['images'];
                        $branchName = $branch[$branchId]['branchName'];
                    } 

                    // Get the IDs of branches
                    $branchIds = array_merge($branchIds, array_keys($branch));
                }
                
                if($branchName == "") {
                    header("location: edit.php?comic=$comicName&branch=" . end($branchIds));
                }


                $publicSwitch = isset($existingData["public"]) ? $existingData["public"] : false;


                // Find the index of the current branch ID in the array
                $currentBranchIndex = array_search($branchId, $branchIds);

                // Find the next higher branch ID
                $nextBranchId = isset($branchIds[$currentBranchIndex + 1]) ? $branchIds[$currentBranchIndex + 1] : $branchId;

                // Find the next lower branch ID
                $previousBranchId = isset($branchIds[$currentBranchIndex - 1]) ? $branchIds[$currentBranchIndex - 1] : $branchId;



                // Zeigen Sie den aktuellen Comic-Titel an
                echo "<div class='list-title'><h1>";
                if(!$publicSwitch){echo '<img src="media/lock.svg">';}
                echo " $comicName</h1>";
                echo '<a class="float-right" href="list.php"><img class="icon" src="media/x.svg" alt="close"><br class="float-clear"></a>';
                echo "</div>";



                include "include/inc-branch-name-list.php";

                
                include "include/inc-comic-settings-form.php";


                ?>



                <div class="button-container">
                    <a class="button" href="list.php">Close</a>
                    <a class="button" href="view.php?<?php echo 'comic=' . $comicName . '&branch=' . $branchId;?>">Show</a>
                </div>

                    

                <form id='form-branch-name' class='line-form flex-container'>
                    <input id='input-branch-name' type='text' value='<?php echo $branchName;?>'>
                    <img class='icon-small icon-inline' src='media/checkmark.svg' tabindex="0" onclick='updateBranchName(); toggleForm("branch-name-container", "form-branch-name");'>
                </form>


                <div class="dropdown-parent">
                    <div id='branch-name-container' class='flex-container'>
                        <h2 onclick='toggleDropdown("branch-dropdown")'><?php echo $branchName; ?></h2>
                        <img class='icon-small icon-inline' src='media/arrow-down.svg' tabindex="0" onclick='toggleDropdown("branch-dropdown")'>
                        <img class='icon-small icon-inline' src='media/pen.svg' tabindex="0" onclick='toggleForm("form-branch-name", "branch-name-container"); focusOnField("input-branch-name")'>
                    </div>



                    <div id="branch-dropdown" class="dropdown-container">
                        <input type="text" placeholder="Search.." id="filter-search" onkeyup="filterFunction('filter-search', 'branch-dropdown')">
                        
                        
                        <?php

                            foreach ($branchList as $key => $branchListId) {
                                echo "<a href='edit.php?comic=" . $comicName . "&branch=" . $branchListId . "'>" . $branchNameList[$key] . "</a>";
                            }

                        ?>


                    </div>
                </div>



                <?php


                // Sortieren Sie die Bilder nach der "order" in aufsteigender Reihenfolge
                usort($comicImages, function($a, $b) {
                    return $a["order"] - $b["order"];
                });

                // Erstellen Sie eine Liste der Bilder mit Vorschaubildern und Dateinamen
                echo '<div id="imageList">';
                foreach ($comicImages as $image) {
                    $imageName = $image["name"];
                    $imagePath = "data/" . $comicName . "/" . $imageName;
                    $imageOrder = $image["order"];
                
                    echo '<div class="list-item" id="image-' . $imageOrder . '" data-order="' . $imageOrder . '" >';
                    echo '<img class="bars" src="media/bars.svg">';
                    echo '<span class="list-number">' . $imageOrder . '</span>';

                    echo "<div class='list-preview-container'><div class='image-preview-container'>";

                    // Check if the file extension is JSON
                    $fileExtension = pathinfo($imagePath, PATHINFO_EXTENSION);
                    if (strtolower($fileExtension) === 'json') {
                        

                        if (isset($image["background"])) {
                            $backgroundName = $image["background"];
                            $backgroundPath = "data/" . $comicName . "/" . $backgroundName;

                            // Display the JSON file using Structure 2
                            echo "<div class='animation-panel-preview background-container' id='animation-panel-$imageOrder' style='background:url(\"" . $backgroundPath . "\")'></div></div>";
                        }
                        else {
                            echo "<div class='animation-panel-preview' id='animation-panel-$imageOrder'></div></div>";
                        }
                        
                        
                        // Load the animation script for the JSON file
                        echo "<script>
                                var animation$imageOrder = bodymovin.loadAnimation({
                                    container: document.getElementById('animation-panel-$imageOrder'),
                                    path: '$imagePath',
                                    render: 'svg',
                                    loop: true,
                                    autoplay: false
                                });
                              </script>";
                    } else {

                        if (isset($image["background"])) {
                            $backgroundName = $image["background"];
                            $backgroundPath = "data/" . $comicName . "/" . $backgroundName;

                            // Display the image using the existing code
                            echo "<img class='image-preview background-container' src=\"$imagePath\" alt=\"$imageName\" style='background:url(\"" . $backgroundPath . "\")'></div>";
                        }
                        else {
                            // Display the image using the existing code
                            echo "<img class='image-preview' src=\"$imagePath\" alt=\"$imageName\"></div>";
                        }

                    }

                    echo   '<span>' .$imageName . '</span>
                            </div>
                                <img class="list-icon float-right" src="media/image.svg" tabindex="0" onclick="clickOnElement(\'input-background-image\'); updateInputValue(\'input-image-name\', \'' . $imageName . '\')">
                                <a class="icon-link" href="edit-image.php?comic=' . $comicName . '&image=' . $imageName . '&branch=' . $branchId . '">
                                    <img class="list-icon float-right" src="media/settings.svg">
                                </a>
                                <img class="list-icon float-right" src="media/delete.svg" tabindex="0" onclick="deleteImage(\'' . $comicName . '\', \'' . $imageName . '\', \'' . $branchId . '\')">
                            </div>';
                }
                echo '</div>';
                
            } else {
                echo "Comic-Liste nicht gefunden.";
            }
        } else {
            echo "Kein Comic ausgewählt.";
        }
        ?>



        <!-- Upload new image panels -->
        <form id="uploadForm" method="post" enctype="multipart/form-data">
            <input type="hidden" name="comicName" value="<?php echo $comicName; ?>">
            <input type="hidden" name="branchId" value="<?php echo $branchId; ?>">
            <label class="upload-field" for="newImage" tabindex="0">
                <span>Drag and drop or click to add an image</span>
                <input class="hidden-input" type="file" name="newImage" id="newImage" accept="image/* json" onchange="uploadFile(document.getElementById('newImage'))">
            </label>
        </form>



        <div class="branching-button-container">
            <a href="<?php echo "edit.php?comic=" . $comicName . "&branch=" . $previousBranchId ?>" class="branching-button">
                <img src="media/arrow-left.svg" alt="previous branch">
            </a>
            <div class="branching-button-mainbranch" tabindex="0">
                <span>New branche</span>
            </div>
            <a href="<?php echo "edit.php?comic=" . $comicName . "&branch=" . $nextBranchId ?>" class="branching-button">
            <img src="media/arrow-right.svg" alt="next branch">
            </a>
        </div>



        <div class="button-container">
            <a class="button" href="list.php">Close</a>
            <a class="button" href="view.php?<?php echo "comic=" . $comicName . "&branch=" . $branchId; ?>">Show</a>
        </div>

        

        <!-- Upload background to image panel -->
        <form id='form-background' class='line-form flex-container'>
            <input name='comicName' type='hidden' value='<?php echo $comicName;?>'>
            <input name='branchId' type='hidden' value='<?php echo $branchId;?>'>
            <input name='imageName' id='input-image-name' type='hidden' value=''>
            <input type='file' class='hide-element' name='backgoundImage' id='input-background-image' onchange='uploadBackground("form-background")'>
        </form>


    </main>

    <?php include "include/inc-footer.php"; ?>

    <script>

    var comicName = "<?php echo $comicName; ?>";
    var branchId = "<?php echo $branchId; ?>";


    // Upload Drag n Drop
    document.querySelector(".upload-field").addEventListener("dragover", function(e) {
        e.preventDefault();
        this.classList.add("dragover");
    });

    document.querySelector(".upload-field").addEventListener("dragleave", function(e) {
        e.preventDefault();
        this.classList.remove("dragover");
    });

    document.querySelector(".upload-field").addEventListener("drop", function(e) {
        e.preventDefault();
        this.classList.remove("dragover");

        var input = document.getElementById("newImage");
        input.files = e.dataTransfer.files;
        uploadFile(input);
    });
    
    // Upload image
    function uploadFile(input) {
        // Get the form element
        var form = input.form;

        // Check if a file is selected
        if (input.files.length > 0) {
            // Create a new FormData object
            var formData = new FormData(form);

            // Perform the asynchronous file upload
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "functions/fun-upload-image.php", true);
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    // After successful upload, reset the form and refresh the image list
                    form.reset();
                    location.reload();
                }
            };
            xhr.send(formData);
        }
    }


    function updateBranchName() {
        var branchName = document.getElementById('input-branch-name').value;

        branchName = branchName.replace(/[^a-zA-Z0-9_-]/g, '-');


        var xhr = new XMLHttpRequest();
        var url = "functions/fun-edit-branch-settings.php"; 
        var params = "comicName=" + comicName + "&branchName=" + branchName + "&branchId=" + branchId;
        xhr.open("POST", url, true);

        xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

        xhr.onreadystatechange = function () { 
            if (xhr.readyState == 4 && xhr.status == 200) {
                location.reload()
            }
        }
        xhr.send(params);
    }

    
    // Drag n Drop Sorting
    $(function() {
        // Enable sorting via drag and drop
        $("#imageList").sortable({
            update: function(event, ui) {
                // Get an array of data-order values after sorting
                var sortedOrderArray = $("#imageList").sortable("toArray", { attribute: "data-order" });

                // Send the sorted order array and comicName to fun-update-order.php via AJAX
                $.ajax({
                    type: "POST",
                    url: "functions/fun-update-order.php",
                    data: {
                        comicName: comicName,
                        branchId: branchId,
                        sortedOrderArray: sortedOrderArray
                    },
                    success: function(response) {
                        // Handle the response from the server if needed
                        location.reload();
                    },
                    error: function(xhr, status, error) {
                        // Handle errors if necessary
                        console.error(xhr.responseText);
                    }
                });
            }
        });
        $("#imageList").disableSelection();
    });


    function updateImageWidth(value) {
        document.getElementById("imageWidthValue").textContent = value;
    }

    document.querySelector(".branching-button-mainbranch").addEventListener("click", function() {
        // redirect to function page
        window.location.href = "functions/fun-create-branch.php?element=mainbranch<?php echo "&comic=" . $comicName . "&branch=" . $branchId; ?>";
    });


    // filter dropdown content
    function filterFunction(element1, element2) {

        var input, filter, ul, li, a, i;
        
        input = document.getElementById(element1);
        filter = input.value.toUpperCase();
        div = document.getElementById(element2);
        a = div.getElementsByTagName("a");
        
        for (i = 0; i < a.length; i++) {
            txtValue = a[i].textContent || a[i].innerText;
            
            if (txtValue.toUpperCase().indexOf(filter) > -1) {
                a[i].style.display = "";
            } else {
                a[i].style.display = "none";
            }
        }
    }

</script>

</body>
</html>
