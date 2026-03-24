const defaultCandidates = [
    { id: 1, name: "Candidate A", votes: 0 },
    { id: 2, name: "Candidate B", votes: 0 },
    { id: 3, name: "Candidate C", votes: 0 }
];

// Initialize candidates in localStorage if not already set
if (!localStorage.getItem("candidates")) {
    localStorage.setItem("candidates", JSON.stringify(defaultCandidates));
}