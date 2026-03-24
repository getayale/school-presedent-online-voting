// js/results.js

function loadResults() {
    let candidates = getCandidates();
    let container = document.getElementById("results");

    container.innerHTML = "";

    if (candidates.length === 0) {
        container.innerHTML = "<p>No results available</p>";
        return;
    }

    candidates
        .sort((a, b) => b.votes - a.votes)
        .forEach(c => {
            container.innerHTML += `
                <div class="box">
                    <h3>${c.name}</h3>
                    <p>Votes: <b>${c.votes}</b></p>
                </div>
            `;
        });
}

loadResults();