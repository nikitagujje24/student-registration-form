$(document).ready(function () {

    $("#registrationForm").on("submit", function (event) {

        let phone = $("input[name='phone']").val();

        if (!/^[0-9]{10}$/.test(phone)) {
            event.preventDefault();
            alert("Enter a valid 10-digit phone number.");
            return;
        }

        alert("Submitting your application!");

    });

});