<div class="modal-header">
	<h2>Object</h2><button data-action="closeModal" autofocus><img src="media/x.svg" alt="Close Modal"></button>
</div>
<div class="modal-content edit-object">
	<div class="input-container input-text">
		<label for="link-content">Link content</label>
		<input id="link-content" name="link-content" list="branchesList" type="text">
		<datalist id="branchesList">
		</datalist>
	</div>
	<div class="input-container input-text">
		<label for="link-text">Alternative text</label>
		<input id="link-text" name="link-text" type="text">
	</div>
	<div class="input-container input-dropdown">
		<label for="link-target">Open in...</label>
		<select name="link-target" id="link-target">
			<option value="_self" selected>same tab</option>
			<option value="_blank">new tab</option>
		</select>
	</div>
	<button id="update-link-content" data-action="updateLink">Save</button>
</div>