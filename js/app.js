// js/app.js

// ===== LocalStorage Helpers =====
function getData(key) {
    return JSON.parse(localStorage.getItem(key)) || [];
}

function setData(key, data) {
    localStorage.setItem(key, JSON.stringify(data));
}

// ===== Current User =====
function getCurrentUser() {
    return localStorage.getItem("currentUser");
}

function setCurrentUser(userId) {
    localStorage.setItem("currentUser", userId);
}

// ===== Students =====
function getStudents() {
    return getData("students");
}

function saveStudents(data) {
    setData("students", data);
}

// ===== Candidates =====
function getCandidates() {
    return getData("candidates");
}

function saveCandidates(data) {
    setData("candidates", data);
}

// ===== Check Login =====
function isLoggedIn() {
    return getCurrentUser() !== null;
}