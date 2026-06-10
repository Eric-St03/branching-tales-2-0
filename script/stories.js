import { initLimitedInteraction } from "./modules/interactions.js";
import { getStoryListData } from "./modules/state.js";
import { createStoryListElement } from "./modules/story-list.js";



/* === story list === */

const stories = await getStoryListData();

const listContainer = document.querySelector(".story-list")

stories.forEach((story, index) => { 
	listContainer.appendChild(createStoryListElement(story, index))
});


// button actions
initLimitedInteraction();