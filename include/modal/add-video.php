<div class="modal-header">
	<h2>YouTube Video</h2><button data-action="closeModal" autofocus><img src="media/x.svg" alt="Close Modal"></button>
</div>
<div class="modal-content edit-object">
	<div class="input-container input-text">
		<label for="video-content">Video URL</label>
		<input id="video-content" name="video-content" type="text">
	</div>
	<div class="input-container input-dropdown">
		<label for="fullscreen">Fullscreen</label>
		<select name="fullscreen" id="fullscreen">
			<option value="allow" selected>Allow</option>
			<option value="disable">Disable</option>
		</select>
	</div>
	<button id="add-video-content" data-action="addVideo">Save</button>
</div>