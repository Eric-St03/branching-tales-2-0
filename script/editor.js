import { state, getStoryData } from "./modules/state.js";
import { loadBranch } from "./modules/load-branch.js";
import { initInteractions } from "./modules/interactions.js";
import { setBranchList, renderBranchDropdown, updateCurrentBranchName } from "./modules/navigation.js";
import { enableTileEditMode } from "./modules/edit.js";
import { updateStoryName } from "./modules/settings.js";

// init state
state.init();

let branchList = [];

await initBranches();

function initBranches() {
		return fetch("./api/story/branches.php", {
				method: "POST",
				headers: { "Content-Type": "application/json" },
				body: JSON.stringify({ storyId: state.storyId })
		})
		.then(async r => {
				const text = await r.text();

				try {
						return JSON.parse(text);
				} catch (e) {
						console.error("Invalid JSON response:", text);
						throw e;
				}
		})
		.then(data => {
			const branchIds = data.branchIds || [];
			const branchNames = data.branchNames || [];
			const branches = branchIds.map((id, i) => ({
				branchId: id,
				branchName: branchNames[i] ?? ''
			}));
			branchList = branches;
			setBranchList(branchIds);
			renderBranchDropdown(branches, state.branchId);
			updateCurrentBranchName(state.branchId)
		});
}

// initial load
loadBranch(state.storyId, state.branchId).then(() => {
	enableTileEditMode();
});

// load story name
const storyData = await getStoryData();
updateStoryName(storyData["storyName"]);

// manage branch changes
document.addEventListener("branchChanged", () => {
	loadBranch(state.storyId, state.branchId);
	updateCurrentBranchName(state.branchId);
});

// search through branches
document.getElementById("filter-search")?.addEventListener("input", (e) => {
    const value = e.target.value.toLowerCase();

    document.querySelectorAll("#branch-list button").forEach(el => {
        el.style.display = el.textContent.toLowerCase().includes(value)
            ? ""
            : "none";
    });
});


// button actions
initInteractions()


// browser navigation
window.addEventListener("popstate", (e) => {
	const branchId =
		e.state?.branchId ||
		new URL(window.location).searchParams.get("branch");

	if (branchId) {
		state.branchId = branchId;
		loadBranch(state.storyId, state.branchId);
	}
});

// Object interaction management
	document.addEventListener("objectSelected", (e) => {
		document.querySelectorAll(".object.selected")
		  .forEach(el => el.classList.remove("selected"));
	  
		e.detail.el.classList.add("selected");
	  });
	  
	  document.addEventListener("objectDeselected", () => {
		document.querySelectorAll(".object.selected")
		  .forEach(el => el.classList.remove("selected"));
	  });