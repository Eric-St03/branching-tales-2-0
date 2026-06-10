<h2>Story Settings</h2>
<h3>General</h3>
<hr>
<div class="input-container input-text">
	<label for="story-name">Story Name</label>
	<input id="story-name" name="story-name" type="text" value="Story Name">
	<button id="save-story-name" data-action="saveStoryName">Save</button>
</div>
<h3>Danger Zone</h3>
<div class="danger-zone">
	<div class="input-container input-danger">
		<div class="lable-group">
			<label for="delete-story">Delete Story</label>
			<span>Once you delete a story, there is no going back. Please be certain!</span>
		</div>
		<button data-action="deleteStory" id="delete-story">Delete</button>
	</div>
</div>