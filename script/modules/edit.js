import { state, getBranchOrientation, getObjectData, getLinkData, getBranchData, getStoryData } from "./state.js";
import { dispatch } from "./dispatch.js";
import { showModalDialog } from "./modal.js";
import { resolveTileAndObject } from "./objects.js";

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
			btn.remove();
		});
	});
	
}


// edit tiles 

export function enableTileEditMode() {
	const container = document.querySelector(".branch-container");
	if (!container) return;

	const tiles = container.querySelectorAll(".tile");

	tiles.forEach((tile) => {
		const beforeBtn = createTileEditButton();
		tile.appendChild(beforeBtn, tile.firstChild)

	});
  }

export function createTileEditButton() {
	const btn = document.createElement("button");
	
	btn.className = "tile-edit-btn";
	btn.textContent = '';
	
	btn.dataset.action = "openTileSettings";
	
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
		const btn = createInsertButton(0, tool, "last");
		const tilePlaceholder = document.querySelector(".tile-placeholder");
		if (tilePlaceholder) {
			
			tilePlaceholder.appendChild(btn);
		} else {
			container.appendChild(btn);
		}
		
		console.log(tilePlaceholder);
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
		showModalDialog("new-tile", "modal-medium");
		state.newTilePosition = position;
	});

	return btn;
}




// Object interactions
export async function updateObjectPosition(tileId, type, elementId, left, top) {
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
			type,
			elementId,
			left,
			top
		}
	});

	if (!result) return;
}

export async function updateObjectSize(tileId, type, elementId, width, height) {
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
			type,
			elementId,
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
	
	
	document.querySelectorAll(".selected")
	.forEach(el => el.classList.remove("selected"));
	
} 



export async function createTransformContext(el) {

	if (!(el instanceof Element)) return null;

	let type;
	let isObject = false;
	let isLink = false;
	let elId;
	if (el.classList.contains("object")) {
		type = "object";
		isObject = true
		elId = el.dataset.objectId
		
	} else if (el.classList.contains("link")) {
		type = "link";
		isLink = true;
		elId = el.dataset.linkId;
	}

	const tile = el.parentElement;
	if (!tile) return null;

	const tileRect = tile.getBoundingClientRect();
	const elRect = el.getBoundingClientRect();

	// --------------------------------------------------
	// Orientation
	// --------------------------------------------------

	let orientation = "vertical";

	try {
		const o = await getBranchOrientation();

		if (o === "horizontal") {
			orientation = "horizontal";
		}

	} catch {}

	const isHorizontal = orientation === "horizontal";
	const useVerticalHeightCoords =	isObject && isHorizontal;

	// --------------------------------------------------
	// Helpers
	// --------------------------------------------------

	function round(v) {
		return Math.round(v * 100) / 100;
	}

	function clamp(v, min, max) {
		return Math.max(min, Math.min(v, max));
	}

	function parseStoredValue(value) {

		if (!value) return NaN;

		value = value.trim();

		const calcMatch = value.match(
			/calc\(\s*var\(--vertical-height\)\s*\/\s*100\s*\*\s*([0-9.\-]+)\s*\)/i
		);

		if (calcMatch) {
			return parseFloat(calcMatch[1]);
		}

		const percentMatch = value.match(
			/^([0-9.\-]+)%$/
		);

		if (percentMatch) {
			return parseFloat(percentMatch[1]);
		}

		return NaN;
	}

	function getMaxLeft() {

		const elWidthPct =
			(el.offsetWidth / tileRect.width) * 100;
	
		if (!useVerticalHeightCoords) {
			return 100 - elWidthPct;
		}
	
		const scaleX =
			tileRect.width / tileRect.height;
	
		return (100 - elWidthPct) * scaleX;
	}
	
	function getMaxTop() {
	
		// keeping your current behavior:
		// allow leaving bottom side
	
		return Infinity;
	}

	// --------------------------------------------------
	// Coordinate Conversion
	// --------------------------------------------------

	function widthPctToHeightPct(widthPct) {

		if (!tileRect.width || !tileRect.height) {
			return 0;
		}

		const px = (widthPct / 100) * tileRect.width;

		return (px / tileRect.height) * 100;
	}

	function heightPctToWidthPct(heightPct) {

		if (!tileRect.width || !tileRect.height) {
			return 0;
		}

		const px = (heightPct / 100) * tileRect.height;

		return (px / tileRect.width) * 100;
	}

	// --------------------------------------------------
	// Read Initial Position
	// --------------------------------------------------

	const computed = getComputedStyle(el);

	const rawLeft =
		el.style.marginLeft || computed.marginLeft;

	const rawTop =
		el.style.marginTop || computed.marginTop;

	let left =
		parseStoredValue(rawLeft);

	let top =
		parseStoredValue(rawTop);

	if (!Number.isFinite(left)) {

		left =
			((elRect.left - tileRect.left) / tileRect.width) * 100;
	}

	if (!Number.isFinite(top)) {

		top =
			((elRect.top - tileRect.top) / tileRect.height) * 100;

	} else if (useVerticalHeightCoords) {

		top = widthPctToHeightPct(top);
	}

	// --------------------------------------------------
	// Read Initial Size
	// --------------------------------------------------

	let width =
		(elRect.width / tileRect.width) * 100;

	let height =
		(elRect.height / tileRect.height) * 100;

	// --------------------------------------------------
	// Apply Position
	// --------------------------------------------------

	function clampPosition(x, y) {

		return {
			x: clamp(x, 0, getMaxLeft()),
			y: clamp(y, 0, getMaxTop())
		};
	}

	function applyPosition(x, y) {

		if (isLink) {
			el.style.left = `${x}%`;
			el.style.top = `${y}%`;
		}
		else if (useVerticalHeightCoords) {

			el.style.marginLeft =
				`calc(var(--vertical-height) / 100 * ${x})`;

			el.style.marginTop =
				`calc(var(--vertical-height) / 100 * ${heightPctToWidthPct(y)})`;

		} else {

			el.style.marginLeft = `${x}%`;
			el.style.marginTop = `${y}%`;
		}
	}

	// --------------------------------------------------
	// Apply Size
	// --------------------------------------------------

	function clampSize(w, h) {

		return {
			width: Math.max(1, w),
			height: Math.max(1, h)
		};
	}

	function applySize(w, h) {

		if (useVerticalHeightCoords) {

			el.style.width =
				`calc(var(--vertical-height) / 100 * ${w})`;

			el.style.height =
				`calc(var(--vertical-height) / 100 * ${heightPctToWidthPct(h)})`;

		} else {

			el.style.width = `${w}%`;
			el.style.height = `${h}%`;
		}
	}

	// --------------------------------------------------
	// Save Helpers
	// --------------------------------------------------

	function getSavePosition() {

		return {
			left: round(ctx.left),
			top: round(
				useVerticalHeightCoords
					? heightPctToWidthPct(ctx.top)
					: ctx.top
			)
		};
	}

	function getSaveSize() {

		return {
			width: round(ctx.width),
			height: round(
				useVerticalHeightCoords
					? heightPctToWidthPct(ctx.height)
					: ctx.height
			)
		};
	}

	// --------------------------------------------------
	// Public API
	// --------------------------------------------------

	const ctx = {

		el,
		tile,
		elId,
		type,
	
		tileRect,
		elRect,
	
		isHorizontal,
	
		left,
		top,
	
		width,
		height,
	
		clamp,
		round,
	
		applyPosition,
		applySize,
	
		getSavePosition,
		getSaveSize,
	
		widthPctToHeightPct,
		heightPctToWidthPct,

		clampPosition,
		clampSize
	};
	
	return ctx;
}

export async function moveObject(el, mousedownEvent) {

	const ctx = await createTransformContext(el);

	if (!ctx) return;

	const {
		tileRect,
		width,
		left,
		top,
		applyPosition,
		getSavePosition
	} = ctx;

	const startMouseX = mousedownEvent.clientX;
	const startMouseY = mousedownEvent.clientY;

	const startLeft = left;
	const startTop = top;

	let currentLeft = left;
	let currentTop = top;

	function onMouseMove(e) {

		const dx =
			((e.clientX - startMouseX) / tileRect.width) * 100;

		const dy =
			((e.clientY - startMouseY) / tileRect.height) * 100;

			const clamped =
			ctx.clampPosition(
				startLeft + dx,
				startTop + dy
			);
		
		currentLeft = clamped.x;
		currentTop = clamped.y;
		
		applyPosition(currentLeft, currentTop);
	}

	function onMouseUp() {

		ctx.left = currentLeft;
		ctx.top = currentTop;

		const save =
			getSavePosition();

		updateObjectPosition(
			ctx.tile.dataset.tileId,
			ctx.type,
			ctx.elId,
			save.left,
			save.top
		);
		

		document.removeEventListener(
			"mousemove",
			onMouseMove
		);

		document.removeEventListener(
			"mouseup",
			onMouseUp
		);
	}

	document.addEventListener(
		"mousemove",
		onMouseMove
	);

	document.addEventListener(
		"mouseup",
		onMouseUp
	);
}

export async function resizeObject(el, handle, mousedownEvent) {

	const ctx =
		await createTransformContext(el);

	if (!ctx) return;

	const {
		tileRect,
		left,
		top,
		width,
		height,
		applyPosition,
		applySize,
		clampPosition,
		clampSize,
		getSaveSize,
		getSavePosition
	} = ctx;

	// --------------------------------------------------
	// Handle Direction
	// --------------------------------------------------

	const isLeft =
		handle.classList.contains("handle-top-left") ||
		handle.classList.contains("handle-bottom-left");

	const isTop =
		handle.classList.contains("handle-top-left") ||
		handle.classList.contains("handle-top-right");

	// --------------------------------------------------
	// Start Values
	// --------------------------------------------------

	const startMouseX =
		mousedownEvent.clientX;

	const startMouseY =
		mousedownEvent.clientY;

	const startLeft = left;
	const startTop = top;

	const startWidth = width;
	const startHeight = height;

	let currentLeft = left;
	let currentTop = top;

	let currentWidth = width;
	let currentHeight = height;

	const aspectRatio =
		startWidth / startHeight;

	// --------------------------------------------------
	// Mouse Move
	// --------------------------------------------------

	function onMouseMove(e) {

		const dx =
			((e.clientX - startMouseX) / tileRect.width) * 100;

		const dy =
			((e.clientY - startMouseY) / tileRect.height) * 100;

		let newWidth =
			isLeft
				? startWidth - dx
				: startWidth + dx;

		let newHeight =
			isTop
				? startHeight - dy
				: startHeight + dy;

		let newLeft =
			isLeft
				? startLeft + dx
				: startLeft;

		let newTop =
			isTop
				? startTop + dy
				: startTop;

		// --------------------------------------------------
		// Proportional Scaling
		// --------------------------------------------------

		if (e.ctrlKey || ctx.type == "object") {

			if (Math.abs(dx) > Math.abs(dy)) {

				newHeight =
					newWidth / aspectRatio;

			} else {

				newWidth =
					newHeight * aspectRatio;
			}

			// Correct position for left handles
			if (isLeft) {
				newLeft =
					startLeft +
					(startWidth - newWidth);
			}

			// Correct position for top handles
			if (isTop) {
				newTop =
					startTop +
					(startHeight - newHeight);
			}
		}

		// --------------------------------------------------
		// Clamp Size
		// --------------------------------------------------

		const clampedSize =
			clampSize(
				newWidth,
				newHeight
			);

		newWidth =
			clampedSize.width;

		newHeight =
			clampedSize.height;

		// --------------------------------------------------
		// Clamp Position
		// --------------------------------------------------

		const clampedPos =
			clampPosition(
				newLeft,
				newTop
			);

		newLeft =
			clampedPos.x;

		newTop =
			clampedPos.y;

		currentLeft = newLeft;
		currentTop = newTop;

		currentWidth = newWidth;
		currentHeight = newHeight;

		applyPosition(
			currentLeft,
			currentTop
		);

		applySize(
			currentWidth,
			currentHeight
		);
	}

	// --------------------------------------------------
	// Mouse Up
	// --------------------------------------------------

	function onMouseUp() {

		ctx.left = currentLeft;
		ctx.top = currentTop;

		ctx.width = currentWidth;
		ctx.height = currentHeight;

		const savePos =
			getSavePosition();

		const saveSize =
			getSaveSize();

		updateObjectPosition(
			ctx.tile.dataset.tileId,
			ctx.type,
			ctx.elId,
			savePos.left,
			savePos.top
		);

		updateObjectSize(
			ctx.tile.dataset.tileId,
			ctx.type,
			ctx.elId,
			saveSize.width,
			saveSize.height
		);

		document.removeEventListener(
			"mousemove",
			onMouseMove
		);

		document.removeEventListener(
			"mouseup",
			onMouseUp
		);
	}

	document.addEventListener(
		"mousemove",
		onMouseMove
	);

	document.addEventListener(
		"mouseup",
		onMouseUp
	);
}


// context menu

export function handleContextMenu(e) {
	const selectedElement = e.target.closest(".object, .link");

	if (!selectedElement) return;
	
	e.preventDefault();

	// Select the object if it isn't already selected
	state.setSelectedObject(selectedElement);

	showContextMenu(
		e.clientX,
		e.clientY,
		selectedElement
	);
}

async function showContextMenu(x, y, target) {
	removeContextMenu();

	const menu = document.createElement("div");
	menu.className = "context-menu";

	let modalFile;

	if (target.classList.contains("object")) {
		modalFile = "include/modal/object-context-menu.php";
		menu.dataset.objectId = target.dataset.objectId;
	} else if (target.classList.contains("link")) {
		modalFile = "include/modal/link-context-menu.php";
		menu.dataset.linkId = target.dataset.linkId;
	} else {
		return false;
	}

	menu.dataset.tileId = target.closest(".tile").dataset.tileId;

	const res = await fetch(modalFile, { cache: 'no-store' });
	if (!res.ok) throw new Error(`Failed to load ${modalFile}: ${res.status}`);
  
	const modalContentElement = await res.text();
  
	menu.innerHTML = modalContentElement;


	menu.style.left = `${x}px`;
	menu.style.top = `${y}px`;

	document.body.appendChild(menu);
	document.body.classList.add("context-menu-open");

	document.body.appendChild(menu);

	const padding = 8;

	// Hide while measuring
	menu.style.visibility = "hidden";

	let left = x;
	let top = y;
	
	const rect = menu.getBoundingClientRect();
	
	if (left + rect.width > window.innerWidth) {
		left = x - rect.width;
	}
	
	if (top + rect.height > window.innerHeight) {
		top = y - rect.height;
	}
	
	left = Math.max(padding, left);
	top = Math.max(padding, top);

	menu.style.left = `${left}px`;
	menu.style.top = `${top}px`;
	menu.style.visibility = "visible";

    function handleOutsideClick(e) {
        if (!menu.contains(e.target)) {
            removeContextMenu();
        }
    }

    setTimeout(() => {
        document.addEventListener("mousedown", handleOutsideClick);
    });

    menu.cleanup = () => {
        document.removeEventListener("mousedown", handleOutsideClick);
    };
}

function removeContextMenu() {
    const menu = document.querySelector(".context-menu");

	if (menu == null) {
		return;
	}

	delete menu.dataset.objectId;
	delete menu.dataset.linkId;

    if (!menu) return;

    menu.cleanup?.();
    menu.remove();

	document.body.classList.remove("context-menu-open");
}

function getModalInfoForObject(object, type = "image") {
	if (!object) return null;
	if (type == "image" || type == "text") {
		if (object.classList.contains('image')) {
			return { modalId: 'edit-image-object', modalSize: 'modal-medium', type: 'image' };
		}
		if (object.classList.contains('animation')) {
			return { modalId: 'edit-image-object', modalSize: 'modal-medium', type: 'animation' };
		}
		if (object.classList.contains('text')) {
			return { modalId: 'edit-text-object', modalSize: 'modal-medium', type: 'text' };
		}
	} else if (type == "link") {
		return { modalId: 'edit-link', modalSize: 'modal-medium', type: 'link' };
	}
	
	return null;
}

export function showEditElementModal(el, type = "image") {
	const { tileId, elementId, element } = resolveTileAndObject(el, type);

	const modalInfo = getModalInfoForObject(element, type);
	if (!modalInfo) return;

	showModalDialog(modalInfo.modalId, modalInfo.modalSize)
		.then(() => {
			if (type == "image" || type == "text") {
				populateEditObjectModal(tileId, elementId, element, modalInfo.type)
			} else if (type == "link") {
				populateEditLinkModal(tileId, elementId, element, modalInfo.type)
			}
	});
}

export async function populateEditObjectModal(tileId, objectId, object, type) {
	if (!object) throw new Error('Object not found');

	const objectData = await getObjectData(tileId, objectId);

	const modal = document.getElementById("modal-medium");

	modal.dataset.tileId = tileId;
	modal.dataset.objectId = objectId;
	
	if (!objectData) throw new Error('Object data not found in branch');


	const src = `data/${state.storyId}/${objectData.objectName}`;

	if (objectData.style) {
		const styleContainer = document.getElementById('custom-css');
		if (styleContainer) {
			styleContainer.innerHTML = objectData.style;
		}
	}

	if (type === 'image') {
		const targetContainer = document.getElementById('image-content');
		if (!targetContainer) throw new Error('#image-content not found');

		const img = new Image();
		img.src = src;
		img.classList.add('edit-image');
		targetContainer.appendChild(img);

	} else if (type === 'animation') {
		const targetContainer = document.getElementById('image-content');
		if (!targetContainer) throw new Error('#image-content not found');

		const animationContainer = document.createElement('div');
		targetContainer.appendChild(animationContainer);

		const animation = lottie.loadAnimation({
			container: animationContainer,
			renderer: 'svg',
			loop: true,
			autoplay: true,
			path: src
		});

		return animation;

	} else if (type === 'text') {
		const target = document.getElementById('text-content');
		if (!target) throw new Error('#text-content not found');

		const res = await fetch(src);
		if (!res.ok) throw new Error(`Failed to load ${src}: ${res.status}`);
		target.value = await res.text();

	} else {
		throw new Error('Unsupported type: ' + type);
	}
}

export async function populateEditLinkModal(tileId, linkId, link) {
	if (!link) throw new Error('Link not found');

	const linkData = await getLinkData(tileId, linkId);

	const modal = document.getElementById("modal-medium");

	modal.dataset.tileId = tileId;
	modal.dataset.linkId = linkId;
	
	if (!linkData) throw new Error('Link data not found in branch');

	let linkContent

	if (linkData.linkType == "branch") {
		let branchData = await getBranchData(linkData.linkContent)
		
		linkContent = branchData.branchName;
	} else {
		linkContent = linkData.linkContent;
	}

	document.getElementById('link-content').value = linkContent;
	document.getElementById('link-text').value = linkData.linkText;
	document.getElementById('link-target').value = linkData.linkTarget;

	const storyData = await getStoryData();
	const datalist = document.getElementById('branchesList');

	for (const branchWrapper of storyData.branches) {
		const branchKey = Object.keys(branchWrapper)[0];
		const branch = branchWrapper[branchKey];
		
		const option = document.createElement('option');
		option.value = branch.branchName;
		datalist.appendChild(option);
	}	

}

export function toggleAdvancedDropdown(el) {
	const container = el.closest(".advanced-dropdown-container");
	container.classList.toggle("open");

	if (document.getElementById("image-content")) {
		document.getElementById("image-content").classList.toggle("open");
	}
}

export async function showCreateElementModal(tileId, activeTool, left, top, width, height) {
	state.setTool("cursor");
	const cursorTool = document.querySelector('[data-action="setToolCursor"]');
	setActiveTool(cursorTool)

	const branch = document.querySelector(".branch-container");
	branch.classList.remove("adding-elements");

	let type;
	let modal;

	switch (activeTool) {
		case "image":
			type = "image"
			modal = "add-image-object";
			break;
			
		case "text":
			type = "text"
			modal = "add-text-object";
			break;
				
		case "video":
			type = "video"
			modal = "add-video";
			break;
		
		case "link":
			type = "link"
			modal = "add-link";
			break;
	
		default:
			break;
	}

	
	const storyData = await getStoryData();

	showModalDialog(modal, "modal-medium")
		.then(() => {
			const modal = document.getElementById("modal-medium");

			modal.dataset.tileId = tileId;
			modal.dataset.type = type;
			modal.dataset.left = left;
			modal.dataset.top = top;
			modal.dataset.width = width;
			modal.dataset.height = height;

			if (type == "link") {
				const datalist = document.getElementById('branchesList');

				for (const branchWrapper of storyData.branches) {
					const branchKey = Object.keys(branchWrapper)[0];
					const branch = branchWrapper[branchKey];
					
					const option = document.createElement('option');
					option.value = branch.branchName;
					datalist.appendChild(option);
				}	
			}
	});
}

export function enableAddElementMode() {
	const branch = document.querySelector(".branch-container");
	branch.classList.add("adding-elements");
}

export function handleObjectCreation(e) {

	// only when a creation tool is active
	if (!["image", "text", "link", "video"].includes(state.activeTool)) {
		return;
	}

	if (e.button !== 0) return;

	const tile =
		e.target.closest("[data-tile-id]");

	if (!tile) return;

	e.preventDefault();

	startCreationDrag(tile, e);
}

async function startCreationDrag(tile, startEvent) {

	const tileRect =
		tile.getBoundingClientRect();

	const tileId =
		tile.dataset.tileId;

	// --------------------------------------------------
	// Orientation
	// --------------------------------------------------

	let orientation = "vertical";

	try {
		const o = await getBranchOrientation();

		if (o === "horizontal") {
			orientation = "horizontal";
		}
	} catch {}

	const isHorizontal =
		orientation === "horizontal";

	const isLink =
		state.activeTool === "link";

	// --------------------------------------------------
	// Start Position
	// --------------------------------------------------

	const startX =
		startEvent.clientX - tileRect.left;

	const startY =
		startEvent.clientY - tileRect.top;

	// --------------------------------------------------
	// Preview Element
	// --------------------------------------------------

	const selectionBox =
		document.createElement("div");

	selectionBox.classList.add(
		"creation-preview"
	);

	tile.appendChild(selectionBox);

	// --------------------------------------------------
	// Values shared between move/up
	// --------------------------------------------------

	let left = startX;
	let top = startY;

	let width = 0;
	let height = 0;

	// --------------------------------------------------
	// Helpers
	// --------------------------------------------------

	function heightPctToWidthPct(heightPct) {

		if (!tileRect.width || !tileRect.height) {
			return 0;
		}

		const px =
			(heightPct / 100) *
			tileRect.height;

		return (
			px / tileRect.width
		) * 100;
	}

	// --------------------------------------------------
	// Mouse Move
	// --------------------------------------------------

	function onMouseMove(e) {

		const currentX = Math.max(
			0,
			Math.min(
				e.clientX - tileRect.left,
				tileRect.width
			)
		);

		const currentY = Math.max(
			0,
			Math.min(
				e.clientY - tileRect.top,
				tileRect.height
			)
		);

		left =
			Math.min(
				startX,
				currentX
			);

		top =
			Math.min(
				startY,
				currentY
			);

		width =
			Math.abs(
				currentX - startX
			);

		height =
			Math.abs(
				currentY - startY
			);

		selectionBox.style.left =
			left + "px";

		selectionBox.style.top =
			top + "px";

		selectionBox.style.width =
			width + "px";

		selectionBox.style.height =
			height + "px";
	}

	// --------------------------------------------------
	// Mouse Up
	// --------------------------------------------------

	function onMouseUp() {

		document.removeEventListener(
			"mousemove",
			onMouseMove
		);

		document.removeEventListener(
			"mouseup",
			onMouseUp
		);

		// Ignore clicks
		if (
			width < 5 ||
			height < 5
		) {
			selectionBox.remove();
			return;
		}

		selectionBox.remove();

		// --------------------------------------------------
		// Convert to percentages
		// --------------------------------------------------

		const leftPct =
			(left / tileRect.width) * 100;

		const topPct =
			(top / tileRect.height) * 100;

		const widthPct =
			(width / tileRect.width) * 100;

		const heightPct =
			(height / tileRect.height) * 100;

		// --------------------------------------------------
		// Match editor storage format
		// --------------------------------------------------

		let saveLeft =
			leftPct;

		let saveTop =
			topPct;

		let saveWidth =
			widthPct;

		let saveHeight =
			heightPct;

		// Horizontal objects use
		// vertical-height coordinate space
		if (
			isHorizontal &&
			!isLink
		) {

			saveTop =
				heightPctToWidthPct(
					topPct
				);

			saveHeight =
				heightPctToWidthPct(
					heightPct
				);
		}

		// --------------------------------------------------
		// Dispatch
		// --------------------------------------------------

		showCreateElementModal(
			tileId,
			state.activeTool,
			saveLeft,
			saveTop,
			saveWidth,
			saveHeight
		);
	}

	document.addEventListener(
		"mousemove",
		onMouseMove
	);

	document.addEventListener(
		"mouseup",
		onMouseUp
	);
}