import { state } from "./state.js";
import { dispatch } from "./dispatch.js";
import { refreshTiles } from "./tiles.js";

export function setActiveTool(el) {
	if (!(el instanceof Element)) return;
	const prev = document.querySelector('.tool.active-tool');
	if (prev && prev !== el) prev.classList.remove('active-tool');
	el.classList.add('active-tool');
  
	removeAllDynamicButtons();
}

export function removeAllDynamicButtons() {
	const buttonTypes = [".tile-insert-btn", ".tile-edit-btn"]
	let buttons;

	buttonTypes.forEach(buttonType => {
		buttons = document.querySelectorAll(buttonType);	
		buttons.forEach(btn => {
			btn.removeEventListener?.("click", handleTileInsert);
			btn.remove();
		});
	});
	
}


// edit tiles 

export function enableTileEditMode() {
	const container = document.querySelector(".branch-container");
	if (!container) return;

	const tiles = container.querySelectorAll(".tile");

	tiles.forEach((tile, index) => {
		const beforeBtn = createTileEditButton(index);
		tile.appendChild(beforeBtn, tile.firstChild)

	});
  }

export function createTileEditButton(position) {
	const btn = document.createElement("button");
	
	btn.className = "tile-edit-btn";
	btn.textContent = '';
	
	btn.dataset.position = position;
	
	btn.addEventListener("click", () => {
		// handleTileInsert(position, tool);
	});
	
	const img = document.createElement('img');

	img.src = 'media/more.svg';
	img.alt = 'Tile Settings';

	btn.appendChild(img);
	
	return btn;
}


// insert Tiles

export function enableTileInsertMode(tool) {
	const container = document.querySelector(".branch-container");
	if (!container) return;

	const tiles = container.querySelectorAll(".tile");

	// button for empty branch
	if (tiles.length === 0) {
		const btn = createInsertButton(0, tool);
		container.appendChild(btn);
		return;
	}

	tiles.forEach((tile, index) => {

		if (index === 0) {
			const beforeBtn = createInsertButton(index, tool, "first");
			tile.insertBefore(beforeBtn, tile.firstChild)
		} else {
		// button before each tile
		const beforeBtn = createInsertButton(index, tool);
		tile.insertBefore(beforeBtn, tile.firstChild)
		
		// button after last tile
		if (index === tiles.length - 1) {
			const afterBtn = createInsertButton(index + 1, tool, "last");
			tile.appendChild(afterBtn);
		}
		}

	});
}

export function createInsertButton(position, tool, extraClass) {
	const btn = document.createElement("button");
	btn.className = "tile-insert-btn " + extraClass;
	btn.textContent = "+";

	btn.dataset.position = position;

	btn.addEventListener("click", () => {
	handleTileInsert(position, tool);
	});

	return btn;
}

function handleTileInsert(position, tool) {
	let tileType;
	switch (tool) {
		case "canvasTile":
			tileType = "canvas"
			
			break;

		case "textTile":
			tileType = "text"
			break;

		case "blankTile":
			tileType = "blank"
			break;
	
		default:
			break;
	}
	
	createTile(position , tileType);
}

async function createTile(position, tileType) {

	const result = await dispatch({
	type: "ADD_TILE",
	payload: {
		storyId: state.storyId,
		branchId: state.branchId,
		position: position,
		tileType: tileType
	}
	});

	if (!result || !result.success) return;

	const res = await fetch("api/tile/render.php", {
		method: "POST",
		headers: { "Content-Type": "application/json" },
		body: JSON.stringify({
		storyId: state.storyId,
		branchId: state.branchId,
		tileId: result.tileId
		})
	});
	
	const html = await res.text();
	
	insertTileIntoDOM(position, html);
}

function insertTileIntoDOM(position, html) {
	const container = document.querySelector(".branch-container");
	if (!container) return;

	const tiles = container.querySelectorAll(".tile");

	const wrapper = document.createElement("div");
	wrapper.innerHTML = html;
	const newTile = wrapper.firstElementChild;

	if (!newTile) return;

	if (position >= tiles.length) {
	container.appendChild(newTile);
	} else {
	tiles[position].before(newTile);
	}

	refreshTiles(container);

	enableTileInsertMode(state.activeTool);
}

