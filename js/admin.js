// js/admin.js

// ===== Add Candidate =====
function addCandidate() {
    let name = document.getElementById("cName").value;
    let age = document.getElementById("cAge").value;
    let cClass = document.getElementById("cClass").value;
    let vision = document.getElementById("cVision").value;

    if (!name || !age || !cClass || !vision) {
        alert("Fill all fields");
        return;
    }

    let candidates = getCandidates();

    candidates.push({
        id: Date.now(),
        name,
        age,
        class: cClass,
        vision,
        votes: 0
    });

    saveCandidates(candidates);
    displayCandidates();
}

// ===== Students =====
function displayStudents() {
    let students = getStudents();
    let container = document.getElementById("students");

    container.innerHTML = "";

    students.forEach(s => {
        container.innerHTML += `
            <div>
                ${s.name} (${s.status})
                ${s.status === "pending" ? `
                    <button onclick="approve('${s.id}')">Approve</button>
                    <button onclick="reject('${s.id}')">Reject</button>
                ` : ""}
            </div>
        `;
    });
}

function approve(id) {
    let students = getStudents();
    let student = students.find(s => s.id === id);
    student.status = "approved";
    saveStudents(students);
    displayStudents();
}

function reject(id) {
    let students = getStudents().filter(s => s.id !== id);
    saveStudents(students);
    displayStudents();
}

// ===== Candidates =====
function displayCandidates() {
    let candidates = getCandidates();
    let container = document.getElementById("candidates");

    container.innerHTML = "";

    candidates.forEach(c => {
        container.innerHTML += `
            <div>
                ${c.name} - Votes: ${c.votes}
            </div>
        `;
    });
}

// ===== Reset Votes =====
function resetVotes() {
    let candidates = getCandidates();
    let students = getStudents();

    candidates.forEach(c => c.votes = 0);
    students.forEach(s => s.voted = false);

    saveCandidates(candidates);
    saveStudents(students);

    alert("Votes reset!");
    displayCandidates();
}

// Load
displayStudents();
displayCandidates();