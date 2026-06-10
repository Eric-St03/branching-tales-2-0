import { state } from "./state.js";
import { actions } from "./actions.js";
import { addHandles, removHandles, moveObject, resizeObject, handleContextMenu, handleObjectCreation } from "./edit.js";


// Context management
function getCurrentContext() {

	const modalLarge =
		document.getElementById("modal-large");

	const modalSmall =
		document.getElementById("modal-medium");

	// modals

	if (modalSmall?.open) {
		return {
			mode: "modal-medium",
			selection: null
		};
	}

	if (modalLarge?.open) {
		return {
			mode: "modal-large",
			selection: null
		};
	}

	// selections

	const selected =
		document.querySelector(
			".object.selected, .link.selected"
		);

	if (selected) {

		if (selected.classList.contains("object")) {
			return {
				mode: "editor",
				selection: "object",
				el: selected
			};
		}

		if (selected.classList.contains("link")) {
			return {
				mode: "editor",
				selection: "link",
				el: selected
			};
		}
	}

	// default

	return {
		mode: "editor",
		selection: null
	};
}

// Key mapping
const keymap = {
	editor: {
		"v": "setToolCursor",
		"i": "setToolImage",
		"t": "setToolText",
		"y": "setToolVideo",
		"a": "setToolAudio",
		"l": "setToolLink",
		"Shift+T": "setToolNewTile",
		"Ctrl+Shift+p": "preview",
		"Ctrl+,": "openSettings",
		"Ctrl+z": "undo",
		"Ctrl+Shift+z": "redo",
		"ArrowLeft": "previousBranch",
		"ArrowRight": "nextBranch",
		"Home": "scrollToStartTile",
		"End": "scrollToEndTile",
		"ArrowUp": "scrollToPreviousTile",
		"ArrowDown": "scrollToNextTile"
	},

	"modal-large": {
		Escape: "closeSettings"
	},

	"modal-medium": {
		Escape: "closeModal"
	},

	"object": {
		Delete: "deleteObject",
		Backspace: "deleteObject",
		Enter: "editObject",
		"Ctrl+Alt+ArrowUp": "moveObjectUp",
		"Ctrl+Alt+ArrowDown": "moveObjectDown",
		"Ctrl+Shift+Alt+ArrowUp": "moveObjectToTop",
		"Ctrl+Shift+Alt+ArrowDown": "moveObjectToBottom",
	},

	"link": {
		Delete: "deleteLink",
		Backspace: "deleteLink",
		Enter: "editLink"
	}
};

// Key handling

function buildKeyString(e) {
	let key = "";

	if (e.ctrlKey) key += "Ctrl+";
	if (e.shiftKey) key += "Shift+";
	if (e.altKey) key += "Alt+";

	key += e.key;

	return key;
}

function handleKeydown(e) {
	const context = getCurrentContext();

	let map = null;

	if (context.mode !== "editor") {
		map = keymap[context.mode];
	} else if (context.selection) {
		map = keymap[context.selection];
	} else {
		map = keymap.editor;
	}

	if (!map) return;

	const key = buildKeyString(e);
	const actionName = map[key];

	if (!actionName) return;

	const action = actions[actionName];
	if (!action) return;
  
	const el =
		context.el ||
		document.querySelector(
			`[data-action="${actionName}"]`
		) ||
		null;

	e.preventDefault();

	action(el, state, e);
}

// Click Handling

function handleClick(e) {
	const button = e.target.closest("[data-action]");

	const selectedElement = e.target.closest(".object, .link");

	if (button) {
		const action = button.dataset.action;

		if (actions[action]) {
			actions[action](button, state);
		}
	}

	if (selectedElement && state.activeTool === "cursor") {
		e.preventDefault();
		state.setSelectedObject(selectedElement);
		return;
	}

	if (!e.target.closest(".object, .link")) {
		state.clearSelectedObject();
	}
	
}

// Initialize the interactions
export function initInteractions() {
	document.addEventListener("click", handleClick);
	document.addEventListener("keydown", handleKeydown);
	document.addEventListener("contextmenu", handleContextMenu);
	
	// Object interaction management
	document.addEventListener("objectSelected", (e) => {
		const selectedElement = e.detail.el;

		removHandles();
		addHandles(selectedElement);
	});
	  
	document.addEventListener("objectDeselected", () => {
		removHandles();
	});

	document.addEventListener("mousedown", handleObjectCreation);

	document.addEventListener("mousedown", (e) => {
		if (e.button !== 0) return;
	
		const selectedElement = e.target.closest(".object, .link");
	
		if (selectedElement instanceof Element && selectedElement.classList.contains("selected")) {
			document.body.classList.add("object-movement");
			e.preventDefault();
			moveObject(selectedElement, e);
		}
	
		const handle = e.target.closest(".handle");
		if (handle instanceof Element) {
			document.body.classList.add("object-movement");
			e.preventDefault();
			resizeObject(handle.targetObject, handle, e);
			return;
		}
	});	  

	document.addEventListener("mouseup", (e) => {
		if (e.button !== 0) return;
	
		document.body.classList.remove("object-movement");
		const branch = document.querySelector(".branch-container");
		branch.classList.remove("adding-elements");
	});
	  
}

export function initLimitedInteraction() {
	document.addEventListener("click", handleClick);
}