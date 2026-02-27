<div class="actionmenu-container">
    <div class="actionmenu">
        <div class="action-icon">
            <form id='form-background' class='line-form flex-container'>
                <input name='comicName' type='hidden' value='<?php echo $comicId;?>'>
                <input name='branchId' type='hidden' value='<?php echo $branchId;?>'>
                <input name='imageName' type='hidden' value='<?php echo $imageName;?>'>
                <input type='file' class='hide-element' name='backgoundImage' id='input-background-image' onchange='uploadBackground("form-background")'>
                <img class='icon' src='media/image.svg' tabindex='0' alt="update background image" onclick='clickOnElement("input-background-image")'>
            </form>
            <span class="tooltiptext">Edit background</span>
        </div>
        <div class="action-icon">
            <form id='form-new-image' class='line-form flex-container'>
                <input name='comicName' type='hidden' value='<?php echo $comicId;?>'>
                <input name='branchId' type='hidden' value='<?php echo $branchId;?>'>
                <input name='imageName' type='hidden' value='<?php echo $imageName;?>'>
                <input type='file' class='hide-element' name='newImage' id='input-new-image' onchange='updateImage("form-new-image")'>
                <img class='icon-small' src='media/change.svg' tabindex='0' alt="update image icon" onclick='clickOnElement("input-new-image")'>
            </form>
            <span class="tooltiptext">Update image</span>
        </div>
        <div class="action-icon" onclick="deleteImage('<?php echo $comicId . '\', \'' . $imageName . '\', \'' . $branchId;?>')">
            <img class="icon" src="media/delete.svg" alt="delete image icon">
            <span class="tooltiptext">Delete image</span>
        </div>
    </div>
</div>

<!-- 
                
 -->