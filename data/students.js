const defaultStudents = [
    { id: "stu001", name: "Abel", voted: false },
    { id: "stu002", name: "Sara", voted: false },
    { id: "stu003", name: "Dawit", voted: false },
    { id: "stu004", name: "Hana", voted: false }
];

// Initialize students in localStorage if not already set
if (!localStorage.getItem("students")) {
    localStorage.setItem("students", JSON.stringify(defaultStudents));
}