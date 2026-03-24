// js/vote.js

let selectedCandidates = [];

function loadCandidates() {
    let candidates = getCandidates();
    let container = document.getElementById("candidates");

    container.innerHTML = "";

    candidates.forEach(c => {
        container.innerHTML += `
            <div class="card">
                <h3>${c.name}</h3>
                <p><b>Age:</b> ${c.age}</p>
                <p><b>Class:</b> ${c.class}</p>
                <p><b>Vision:</b> ${c.vision}</p>
                <input type="checkbox" onclick="selectCandidate(${c.id})"> Select
            </div>
        `;
    });
}

function selectCandidate(id) {
    if (selectedCandidates.includes(id)) {
        selectedCandidates = selectedCandidates.filter(c => c !== id);
    } else {
        if (selectedCandidates.length >= 3) {
            alert("You can only vote for 3 candidates!");
            return;
        }
        selectedCandidates.push(id);
    }
}

function submitVote() {
    if (selectedCandidates.length === 0) {
        alert("Select at least one candidate");
        return;
    }

    let students = getStudents();
    let candidates = getCandidates();
    let currentUser = getCurrentUser();

    let student = students.find(s => s.id === currentUser);

    if (!student) {
        alert("User not found");
        return;
    }

    if (student.voted) {
        alert("You already voted!");
        return;
    }

    // Count votes
    selectedCandidates.forEach(id => {
        let candidate = candidates.find(c => c.id === id);
        if (candidate) {
            candidate.votes++;
        }
    });

    student.voted = true;

    saveCandidates(candidates);
    saveStudents(students);

    alert("Vote submitted!");
    window.location.href = "results.html";
}

loadCandidates();