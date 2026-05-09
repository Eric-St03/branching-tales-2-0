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


  export function waitForSelector(selector, { timeout = 5000, stableMs = 50 } = {}) {
	return new Promise((resolve, reject) => {
	  // immediate check
	  let el = document.querySelector(selector);
	  if (el) {
		if (!stableMs) return resolve(el);
		// ensure stability
		const timer = setTimeout(() => resolve(document.querySelector(selector)), stableMs);
		return;
	  }
  
	  const obs = new MutationObserver(() => {
		const found = document.querySelector(selector);
		if (!found) return;
		// stop observing and ensure the element remains for stableMs (to avoid transient nodes)
		obs.disconnect();
		if (!stableMs) return resolve(found);
  
		const stableTimer = setTimeout(() => {
		  // element might have been removed during stable wait; verify again
		  const stillThere = document.querySelector(selector);
		  if (stillThere) resolve(stillThere);
		  else reject(new Error('element disappeared during stability wait'));
		}, stableMs);

		const removalObs = new MutationObserver(() => {
		  if (!document.contains(found)) {
			removalObs.disconnect();
			clearTimeout(stableTimer);
			reject(new Error('element removed before becoming stable'));
		  }
		});
		removalObs.observe(document.documentElement, { childList: true, subtree: true });
	  });
  
	  obs.observe(document.documentElement, { childList: true, subtree: true });
  
	  // timeout handling
	  let to;
	  if (timeout) {
		to = setTimeout(() => {
		  obs.disconnect();
		  reject(new Error('timeout waiting for selector: ' + selector));
		}, timeout);
	  }

	});
  }

  export async function selectDefaultCursor() {
	try {
	  const cursorBtn = await waitForSelector('[data-action="setToolCursor"]', { timeout: 10000, stableMs: 50 });
	  cursorBtn.dispatchEvent(new MouseEvent('click', { bubbles: true, cancelable: true, composed: true }));
	} catch (err) {
	  console.error('selectDefaultCursor failed:', err);
	}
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

// Object interactions
export async function updateObjectPosition(tileId, objectName, left, top) {
	if (!left || !top) return;
	
	const result = await dispatch({
		type: "UPDATE_OBJECT_POSITION",
		payload: {
			storyId: state.storyId,
			branchId: state.branchId,
			tileId: tileId,
			objectName: objectName,
			left: left,
			top: top
		}
	});
	
	if (!result) return;
}


const handlePositions = ["top-left", "top-right", "bottom-left", "bottom-right"];

export function addHandles(target) {
	removHandles();

	target.classList.add("selected");
	
	let handles = [];
	let handle;
	
	handlePositions.forEach(handlePosition => {
		handle = document.createElement("div");
		handle.classList.add("handle");
		handle.classList.add("handle-" + handlePosition);
		document.body.appendChild(handle);
		handles.push(handle);
	});
	
}

export function removHandles() {
	
	handlePositions.forEach(handlePosition => {
		const handles = document.querySelectorAll(".handle-" + handlePosition);
		handles.forEach(h => h.remove()); // safe even if NodeList is empty
	});
	
	
	document.querySelectorAll(".object.selected")
	.forEach(el => el.classList.remove("selected"));
	
} 



export function moveObject(el, mousedownEvent) {
	if (!(el instanceof Element)) return;
	const tile = el.parentElement;
	if (!tile) return;
	const tileId = tile?.getAttribute('data-tile-id');
	const objectName = el.getAttribute('data-object-name');

	const tileRect = tile.getBoundingClientRect();
	const elRect = el.getBoundingClientRect();

	const currentMarginLeftPct = isFinite(parseFloat(el.style.marginLeft)) ?
		parseFloat(el.style.marginLeft) :
		((elRect.left - tileRect.left) / tileRect.width) * 100;

	const currentMarginTopCssPct = isFinite(parseFloat(el.style.marginTop)) ?
		parseFloat(el.style.marginTop) :
		((elRect.top - tileRect.top) / tileRect.width) * 100;

	const currentTopPx = (currentMarginTopCssPct / 100) * tileRect.width;

	const currentMarginTopPctByHeight = (currentTopPx / tileRect.height) * 100;

	const elWidthPct = (elRect.width / tileRect.width) * 100;
	const elHeightPctByHeight = (elRect.height / tileRect.height) * 100;

	el.querySelectorAll('img').forEach(img => {
		img.draggable = false;
		img.addEventListener('dragstart', e => e.preventDefault());
	});

	const startMouseX = mousedownEvent.clientX;
	const startMouseY = mousedownEvent.clientY;

	let startLeftPct = currentMarginLeftPct;
	let startTopPctByHeight = currentMarginTopPctByHeight;

	let newLeftPct;
	let newTopPct;

	function onMouseMove(e) {
		const dx = e.clientX - startMouseX;
		const dy = e.clientY - startMouseY;

		const dxPct = (dx / tileRect.width) * 100;
		const dyPctByHeight = (dy / tileRect.height) * 100;

		newLeftPct = startLeftPct + dxPct;
		let newTopPctByHeight = startTopPctByHeight + dyPctByHeight;

		newLeftPct = Math.max(0, Math.min(newLeftPct, 100 - elWidthPct));
		newTopPctByHeight = Math.max(0, Math.min(newTopPctByHeight, 100 - elHeightPctByHeight));

		const heightToWidthFactor = tileRect.height / tileRect.width;
		newTopPct = newTopPctByHeight * heightToWidthFactor;

		el.style.marginLeft = newLeftPct + '%';
		el.style.marginTop = newTopPct + '%';

	}

	function onMouseUp() {
		updateObjectPosition(tileId, objectName, newLeftPct, newTopPct);
		document.removeEventListener('mousemove', onMouseMove);
		document.removeEventListener('mouseup', onMouseUp);
	}

	document.addEventListener('mousemove', onMouseMove);
	document.addEventListener('mouseup', onMouseUp);
}

export function resizeObject(el) {
	console.log("resize");
	
	const elSize = parseFloat(getComputedStyle(el).width);
	const elParentSize = parseFloat(getComputedStyle(el.parentElement).width);

	console.log(elSize / elParentSize * 100);
	
}

function getObjectType(el) {
	if (el.classList.contains("image")) return "image";
	if (el.classList.contains("animation")) return "animation";
	if (el.classList.contains("text")) return "text";
	if (el.classList.contains("video")) return "video";
	if (el.classList.contains("audio")) return "audio";
	if (el.classList.contains("link")) return "link";
	return "unknown";
}

