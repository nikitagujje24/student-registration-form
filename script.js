document.getElementById("registrationForm")
.addEventListener("submit", function(event) {
    event.preventDefault();

    const student = {
        name: document.getElementById("name").value,
        email: document.getElementById("email").value,
        phone: document.getElementById("phone").value,
        dob: document.getElementById("dob").value,
        gender: document.getElementById("gender").value,
        course: document.getElementById("course").value,
        address: document.getElementById("address").value
    };

    let students = JSON.parse(
        localStorage.getItem("students") || "[]"
    );

    students.push(student);

    localStorage.setItem("students", JSON.stringify(students));

    document.getElementById("message").textContent =
        "Registration successful!";

    this.reset();
});
