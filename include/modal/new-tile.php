<div class="modal-header">
	<h2>New Tile</h2><button data-action="closeModal" autofocus><img src="media/x.svg" alt="Close Modal"></button>
</div>
<div class="tiles-modal modal-content">
	<div id="canvas-tile">
		<h3><img src="media/image-block.svg" alt="canvas tile"> Image</h3>
		<div class="tile-content">
			<label for="canvas-file">Image</label>
			<label for="canvas-file" class="custom-file-input">Select images</label>
			<input type="file" id="canvas-file" name="canvas-file" accept="image/*, .json" multiple/>
			<span class="accepted-files">Accepted: <br>- images <br>- lottie-files (.json)</span>
			<button id="new-canvas-tile" data-action="createCanvaskTile">Save</button>
		</div>
	</div>
	<hr>
	<div id="blank-tile">
		<h3><img src="media/blank-block.svg" alt="blank tile"> Blank</h3>
		<div class="tile-content">
			<label for="aspect-ratio-width">Aspect Ratio</label>
			<div class="aspect-ratio-group">
				<input type="number" name="aspect-ratio-width" id="aspect-ratio-width" min="0.01" step="0.01">
				<span>/</span>
				<input type="number" name="aspect-ratio-height" id="aspect-ratio-height" min="0.01" step="0.01">
			</div>
			<button id="create-blank-tile" data-action="createBlankTile">Save</button>
		</div>
	</div>
	<hr>
	<div id="text-tile">
		<h3><img src="media/text-block.svg" alt="text tile"> Text</h3>
		<div class="tile-content">
			<label for="text-tile-content">Markdown Text</label>
			<textarea name="text-tile-content" id="text-tile-content"></textarea>
			<button id="create-text-tile" data-action="createTextTile">Save</button>
		</div>
	</div>
</div>