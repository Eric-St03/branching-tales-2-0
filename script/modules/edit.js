import { state } from "./state.js";
import { dispatch } from "./dispatch.js";

export function setActiveTool(el) {
  if (!(el instanceof Element)) return;
  const prev = document.querySelector('.tool.active-tool');
  if (prev && prev !== el) prev.classList.remove('active-tool');
  el.classList.add('active-tool');
}

export function enableTileInsertMode(tool) {
	const tiles = document.querySelectorAll(".tile");

	removeAllInsertButtons();

	tiles.forEach((tile, index) => {
	const btn = createInsertButton(index, tool);
	tile.after(btn);
	});

	const firstTile = tiles[0];
	if (firstTile) {
	const btn = createInsertButton(0);
	firstTile.before(btn);
	}
}

export function createInsertButton(index, tool) {
	const btn = document.createElement("button");
	btn.className = "tile-insert-btn";
	btn.textContent = "+";

	btn.dataset.index = index;

	btn.addEventListener("click", () => {
	handleTileInsert(index + 1, tool);
	});

	return btn;
}

export function removeAllInsertButtons() {
	const buttons = document.querySelectorAll(".tile-insert-btn");
		buttons.forEach(btn => {
		btn.removeEventListener?.("click", handleTileInsert);
		btn.remove();
	});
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
	
	createBlankTile(position, tileType);
}

async function createBlankTile(position, tileType) {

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

	location.reload();
}