function validateForm(form) {

    var errorBox = form.querySelector(".error-message");
    errorBox.innerHTML = "";

    var name = document.getElementById("policyName").value.trim();
    var fare = document.getElementById("maxFare").value.trim();
    var seats = document.getElementById("maxSeats").value.trim();
    var from = document.getElementById("allowedFrom").value;
    var to = document.getElementById("allowedTo").value;

    if (name == "") {
        errorBox.innerHTML = "Please enter the policy name.";
        return false;
    }

    if (fare == "" || isNaN(fare) || Number(fare) <= 0) {
        errorBox.innerHTML = "Max fare per km must be a positive number.";
        return false;
    }

    if (seats == "" || !/^[0-9]+$/.test(seats) || Number(seats) < 1) {
        errorBox.innerHTML = "Max seats must be a whole number of at least 1.";
        return false;
    }

    if (from == "" || to == "") {
        errorBox.innerHTML = "Please select the allowed time (from and to).";
        return false;
    }

    if (from >= to) {
        errorBox.innerHTML = "The from time must be earlier than the to time.";
        return false;
    }

    return true;
}
