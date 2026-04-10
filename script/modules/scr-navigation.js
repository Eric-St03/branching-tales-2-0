let branchList = [];

export function setBranchList(list) {
	branchList = list.map(Number);
}

export function getCurrentIndex(branchId) {
	return branchList.indexOf(Number(branchId));
}

export function hasPrev(branchId) {
	return getCurrentIndex(branchId) > 0;
}

export function hasNext(branchId) {
	return getCurrentIndex(branchId) < branchList.length - 1;
}

export function getPrevBranchId(branchId) {
	const i = getCurrentIndex(branchId);
	return i > 0 ? branchList[i - 1] : null;
}

export function getNextBranchId(branchId) {
	const i = getCurrentIndex(branchId);
	return (i >= 0 && i < branchList.length - 1)
		? branchList[i + 1]
		: null;
}