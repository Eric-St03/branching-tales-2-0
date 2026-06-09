<div class="modal-header">
	<h2>Image</h2><button data-action="closeModal" autofocus><img src="media/x.svg" alt="Close Modal"></button>
</div>
<div class="modal-content edit-object">
	<div id="image-content">
		<label for="image-file" class="upload-file">
			Replace <br>
			<span>Accepted: 
				<ul>
					<li>- images</li>
					<li>- lottie-files (.json)</li>
				</ul>
			</span>
		</label>
		<input type="file" id="image-file" name="image-file" accept="image/*, .json"/>
	</div>
	<div class="advanced-dropdown-container">
		<hr>
		<button data-action="toggleAdvancedDropdown"><img src="media/arrow-down.svg" alt="Open advanced dropdown menu">advanced</button>
		<div class="advanced-dropdown">
			<label for="custom-css">Custom CSS</label>
			<textarea name="custom-css" id="custom-css"></textarea>
		</div>
	</div>
	<button id="update-image-file" data-action="updateImage">Save</button>
</div>