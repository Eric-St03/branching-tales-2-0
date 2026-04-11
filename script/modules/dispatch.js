// modules/dispatch.js
import { reducer } from "./reducer.js";
import { api } from "./scr-api.js";
import { history } from "./history.js";

export function dispatch(action) {
	reducer(action);

	api.sendAction(action);

	history.push(action);
}