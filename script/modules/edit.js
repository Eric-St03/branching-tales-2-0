import { state, getBranchOrientation } from "./state.js";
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
	if (
		left == null ||
		top == null ||
		!Number.isFinite(left) ||
		!Number.isFinite(top)
	) return;

	const result = await dispatch({
		type: "UPDATE_OBJECT_POSITION",
		payload: {
			storyId: state.storyId,
			branchId: state.branchId,
			tileId,
			objectName,
			left,
			top
		}
	});

	if (!result) return;
}

export async function updateObjectSize(tileId, objectName, width, height) {
	if (
		width == null ||
		height == null ||
		!Number.isFinite(width) ||
		!Number.isFinite(height)
	) return;

	const result = await dispatch({
		type: "UPDATE_OBJECT_SIZE",
		payload: {
			storyId: state.storyId,
			branchId: state.branchId,
			tileId,
			objectName,
			width,
			height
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
		handle.targetObject = target;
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



export async function moveObject(el, mousedownEvent) {
	if (!(el instanceof Element)) return;

	const tile = el.parentElement;
	if (!tile) return;

	const tileId = tile.dataset.tileId;
	const objectName = el.dataset.objectName;

	const tileRect = tile.getBoundingClientRect();
	const elRect = el.getBoundingClientRect();

	// --------------------------------------------------
	// Orientation
	// --------------------------------------------------

	let orientation = "vertical";

	try {
		const o = await getBranchOrientation();
		if (o === "horizontal") orientation = "horizontal";
	} catch {}

	const isHorizontal = orientation === "horizontal";

	// --------------------------------------------------
	// Helpers
	// --------------------------------------------------

	function clamp(v, min, max) {
		return Math.max(min, Math.min(v, max));
	}

	function round(v) {
		return Math.round(v * 100) / 100;
	}

	function parseStoredValue(value) {
		if (!value) return NaN;

		value = value.trim();

		// calc(var(--vertical-height) / 100 * X)
		const calcMatch = value.match(
			/calc\(\s*var\(--vertical-height\)\s*\/\s*100\s*\*\s*([0-9.\-]+)\s*\)/i
		);

		if (calcMatch) {
			return parseFloat(calcMatch[1]);
		}

		// XX%
		const percentMatch = value.match(/^([0-9.\-]+)%$/);

		if (percentMatch) {
			return parseFloat(percentMatch[1]);
		}

		return NaN;
	}

	function widthPctToHeightPct(widthPct) {
		if (!tileRect.width || !tileRect.height) return 0;
	
		const px = (widthPct / 100) * tileRect.width;
	
		return (px / tileRect.height) * 100;
	}
	
	function heightPctToWidthPct(heightPct) {
		if (!tileRect.width || !tileRect.height) return 0;
	
		const px = (heightPct / 100) * tileRect.height;
	
		return (px / tileRect.width) * 100;
	}

	function applyPosition(leftPct, topPct) {
		if (isHorizontal) {
			el.style.marginLeft =
				`calc(var(--vertical-height) / 100 * ${leftPct})`;

			el.style.marginTop =
				`calc(var(--vertical-height) / 100 * ${heightPctToWidthPct(topPct)})`;
		} else {
			el.style.marginLeft = `${leftPct}%`;
			el.style.marginTop = `${topPct}%`;
		}
	}

	// --------------------------------------------------
	// Initial Position
	// --------------------------------------------------

	const computed = getComputedStyle(el);

	const rawLeft = el.style.marginLeft || computed.marginLeft;
	const rawTop = el.style.marginTop || computed.marginTop;

	let startLeftPct = parseStoredValue(rawLeft);
	let startTopPct = parseStoredValue(rawTop);

	// Fallback from geometry
	if (!isFinite(startLeftPct)) {
		startLeftPct =
			((elRect.left - tileRect.left) / tileRect.width) * 100;
	}

	if (!isFinite(startTopPct)) {
		startTopPct =
			((elRect.top - tileRect.top) / tileRect.height) * 100;
	} else if (isHorizontal) {
		// convert stored width-based top into height-based top
		startTopPct = widthPctToHeightPct(startTopPct);
	}

	// --------------------------------------------------
	// Bounds
	// --------------------------------------------------

	const elWidthPct =
		(el.offsetWidth / tileRect.width) * 100;

	const elHeightPct =
		(el.offsetHeight / tileRect.height) * 100;

	function getMaxLeftPct() {
		if (!isHorizontal) {
			return 100 - elWidthPct;
		}
	
		// horizontal uses vertical-height coordinate system
		const scaleX = tileRect.width / tileRect.height;
	
		// convert width-bound into "vertical-height space"
		return (100 - elWidthPct) * scaleX;
	}

	// --------------------------------------------------
	// Drag Start
	// --------------------------------------------------

	const startMouseX = mousedownEvent.clientX;
	const startMouseY = mousedownEvent.clientY;

	let currentLeftPct = startLeftPct;
	let currentTopPct = startTopPct;

	// Disable image dragging
	el.querySelectorAll("img").forEach(img => {
		img.draggable = false;
		img.addEventListener("dragstart", e => e.preventDefault());
	});

	// --------------------------------------------------
	// Mouse Move
	// --------------------------------------------------

	function onMouseMove(e) {
		const dx =
			((e.clientX - startMouseX) / tileRect.width) * 100;

		const dy =
			((e.clientY - startMouseY) / tileRect.height) * 100;

		currentLeftPct = startLeftPct + dx;
		currentTopPct = startTopPct + dy;


		// Keep inside tile
		currentLeftPct = Math.max(
			0,
			Math.min(currentLeftPct, getMaxLeftPct())
		);
		
		
		currentTopPct = Math.max(0, currentTopPct);

		applyPosition(currentLeftPct, currentTopPct);
	}

	// --------------------------------------------------
	// Mouse Up
	// --------------------------------------------------

	function onMouseUp() {
		const saveLeft = round(currentLeftPct);

		const saveTop = round(
			isHorizontal
				? heightPctToWidthPct(currentTopPct)
				: currentTopPct
		);

		updateObjectPosition(
			tileId,
			objectName,
			saveLeft,
			saveTop
		);

		document.removeEventListener("mousemove", onMouseMove);
		document.removeEventListener("mouseup", onMouseUp);
	}

	document.addEventListener("mousemove", onMouseMove);
	document.addEventListener("mouseup", onMouseUp);
}

export async function resizeObject(el, handle, mousedownEvent) {
	if (!(el instanceof Element)) return;

	const tile = el.parentElement;
	if (!tile) return;

	const tileId = tile.dataset.tileId;
	const objectName = el.dataset.objectName;

	const tileRect = tile.getBoundingClientRect();
	const startRect = el.getBoundingClientRect();

	// --------------------------------------------------
	// Orientation
	// --------------------------------------------------

	let orientation = "vertical";

	try {
		const o = await getBranchOrientation();
		if (o === "horizontal") orientation = "horizontal";
	} catch {}

	const isHorizontal = orientation === "horizontal";

	// --------------------------------------------------
	// Helpers
	// --------------------------------------------------

	function round(v) {
		return Math.round(v * 100) / 100;
	}

	function heightPctToWidthPct(heightPct) {
		if (!tileRect.width || !tileRect.height) return 0;

		const px = (heightPct / 100) * tileRect.height;

		return (px / tileRect.width) * 100;
	}

	function applySize(widthPct, heightPct) {

		if (isHorizontal) {

			// width uses vertical-height-space
			el.style.width =
				`calc(var(--vertical-height) / 100 * ${widthPct})`;

			// height also uses vertical-height-space
			el.style.height =
				`calc(var(--vertical-height) / 100 * ${heightPctToWidthPct(heightPct)})`;

		} else {

			el.style.width = `${widthPct}%`;
			el.style.height = `${heightPct}%`;

		}
	}

	// --------------------------------------------------
	// Initial Size
	// --------------------------------------------------

	const startWidthPct =
		(startRect.width / tileRect.width) * 100;

	const startHeightPct =
		(startRect.height / tileRect.height) * 100;

	// --------------------------------------------------
	// Drag Start
	// --------------------------------------------------

	const startMouseX = mousedownEvent.clientX;
	const startMouseY = mousedownEvent.clientY;

	let currentWidthPct = startWidthPct;
	let currentHeightPct = startHeightPct;

	// --------------------------------------------------
	// Mouse Move
	// --------------------------------------------------

	function onMouseMove(e) {

		const dxPct =
			((e.clientX - startMouseX) / tileRect.width) * 100;
	
		const dyPct =
			((e.clientY - startMouseY) / tileRect.height) * 100;
	
		let newWidth = startWidthPct + dxPct;
		let newHeight = startHeightPct + dyPct;
	
		// Prevent negative sizes
		newWidth = Math.max(1, newWidth);
		newHeight = Math.max(1, newHeight);
	
		// --------------------------------------------------
		// Proportional scaling with CTRL
		// --------------------------------------------------
	
		if (e.ctrlKey || el.classList.contains("object")) {
	
			const aspectRatio =
				startWidthPct / startHeightPct;
	
			// determine dominant movement axis
			if (Math.abs(dxPct) > Math.abs(dyPct)) {
	
				newHeight = newWidth / aspectRatio;
	
			} else {
	
				newWidth = newHeight * aspectRatio;
	
			}
		}
	
		currentWidthPct = newWidth;
		currentHeightPct = newHeight;
	
		applySize(currentWidthPct, currentHeightPct);
	}

	// --------------------------------------------------
	// Mouse Up
	// --------------------------------------------------

	function onMouseUp() {

		const saveWidth = round(currentWidthPct);

		const saveHeight = round(
			isHorizontal
				? heightPctToWidthPct(currentHeightPct)
				: currentHeightPct
		);

		updateObjectSize(
			tileId,
			objectName,
			saveWidth,
			saveHeight
		);

		document.removeEventListener("mousemove", onMouseMove);
		document.removeEventListener("mouseup", onMouseUp);
	}

	document.addEventListener("mousemove", onMouseMove);
	document.addEventListener("mouseup", onMouseUp);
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

