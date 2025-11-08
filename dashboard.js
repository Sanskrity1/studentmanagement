document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".save-btn").forEach(button => {
        button.addEventListener("click", function() {
            let studentId = this.dataset.id;
            let subjects = document.querySelector(`.edit-subjects[data-id='${studentId}']`).innerText;
            let attendance = document.querySelector(`.edit-attendance[data-id='${studentId}']`).innerText;
            let grades = document.querySelector(`.edit-grades[data-id='${studentId}']`).innerText;

            fetch("update_student.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: `id=${studentId}&subjects=${subjects}&attendance=${attendance}&grades=${grades}`
            })
            .then(response => response.text())
            .then(data => alert(data));
        });
    });
});
