export const api = {
	sendAction(action) {
		return fetch("./api/core/action.php", {
			method: "POST",
			headers: {
				"Content-Type": "application/json"
			},
			body: JSON.stringify(action)
		});
	}
};