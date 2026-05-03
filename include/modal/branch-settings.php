<h2>Branch Settings</h2>
<h3>General</h3>
<hr>
<div class="input-container input-text">
	<label for="branch-name">Branch Name</label>
	<input id="branch-name" name="branch-name" type="text" value="Branch Name">
	<button id="save-branch-name" data-action="saveBranchName">Save</button>
</div>
<div class="input-container input-text">
	<label for="branch-background">Background Color</label>
	<input id="branch-background" name="branch-background" type="text" value="ffffff">
	<button id="save-branch-background" data-action="saveBranchBackground">Save</button>
</div>
<h3>Branch Sizing</h3>
<hr>
<div class="input-container input-dropdown">
	<label for="branch-orientation">Orientation</label>
	<select name="branch-orientation" id="branch-orientation">
		<option data-action="saveBranchOrientation" value="vertical" selected>Vertical</option>
		<option data-action="saveBranchOrientation" value="horizontal">Horizontal</option>
	</select>
</div>
<div class="input-container input-checkbox">
	<input type="checkbox" name="branch-fullscreen" id="branch-fullscreen" data-action="saveBranchFullscreen">
	<div class="lable-groug">
		<label for="branch-fullscreen">Fullscreen</label>
		<span>Let your story take up the full <span class="story-orientation-size">width</span>.</span>
	</div>
</div>
<div class="input-container input-text">
	<label for="branch-max-width">Maximum width</label>
	<input id="branch-max-width" name="branch-max-width" type="text" value="960">
	<button id="save-branch-max-width" data-action="saveBranchTileSize">Save</button>
</div>
<h3>Danger Zone</h3>
<div class="danger-zone">
	<div class="input-container input-danger">
		<div class="lable-group">
			<label for="delete-branch">Delete Branch</label>
			<span>Once you delete a branch, there is no going back. Please be certain!</span>
		</div>
		<button id="delete-branch" data-action="deleteBranch">Delete</button>
	</div>
</div>