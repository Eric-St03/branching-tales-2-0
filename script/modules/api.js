export const api = {
	sendAction(action) {
		const isFormData = action instanceof FormData;
		return fetch("./api/core/action.php", {
			method: "POST",
			headers: isFormData
				? undefined
				: {
					"Content-Type": "application/json"
				},
			body: isFormData
				? action
				: JSON.stringify(action)
		});
	}
};