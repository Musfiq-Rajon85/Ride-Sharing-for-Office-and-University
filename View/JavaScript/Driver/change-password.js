function logout() {
    return confirm("Do you want to log out?");
}

function checkStrength() {
    var password = document.getElementById("password").value;

    if (password.length >= 8) {
        document.getElementById("ruleLength").classList.add("ok");
    } else {
        document.getElementById("ruleLength").classList.remove("ok");
    }

    if (/[A-Z]/.test(password)) {
        document.getElementById("ruleCapital").classList.add("ok");
    } else {
        document.getElementById("ruleCapital").classList.remove("ok");
    }

    if (/[a-z]/.test(password)) {
        document.getElementById("ruleSmall").classList.add("ok");
    } else {
        document.getElementById("ruleSmall").classList.remove("ok");
    }

    if (/[0-9]/.test(password)) {
        document.getElementById("ruleNumber").classList.add("ok");
    } else {
        document.getElementById("ruleNumber").classList.remove("ok");
    }

    if (/[^A-Za-z0-9]/.test(password)) {
        document.getElementById("ruleSpecial").classList.add("ok");
    } else {
        document.getElementById("ruleSpecial").classList.remove("ok");
    }
}

function resetRules() {
    document.getElementById("ruleLength").classList.remove("ok");
    document.getElementById("ruleCapital").classList.remove("ok");
    document.getElementById("ruleSmall").classList.remove("ok");
    document.getElementById("ruleNumber").classList.remove("ok");
    document.getElementById("ruleSpecial").classList.remove("ok");
}

function validateForm() {
    var current = document.getElementById("current").value;
    var password = document.getElementById("password").value;
    var confirmPassword = document.getElementById("confirmPassword").value;

    var errorBox = document.getElementById("error");
    errorBox.innerHTML = "";

    if (current == "") {
        errorBox.innerHTML = "Please enter your current password.";
        return false;
    }

    if (password.length < 8) {
        errorBox.innerHTML = "Password must be at least 8 characters.";
        return false;
    }

    if (/[A-Z]/.test(password) == false) {
        errorBox.innerHTML = "Password must have at least one capital letter (A-Z).";
        return false;
    }

    if (/[a-z]/.test(password) == false) {
        errorBox.innerHTML = "Password must have at least one small letter (a-z).";
        return false;
    }

    if (/[0-9]/.test(password) == false) {
        errorBox.innerHTML = "Password must have at least one number (0-9).";
        return false;
    }

    if (/[^A-Za-z0-9]/.test(password) == false) {
        errorBox.innerHTML = "Password must have at least one special character (@, #, $, ! etc).";
        return false;
    }

    if (password == current) {
        errorBox.innerHTML = "New password must be different from the current password.";
        return false;
    }

    if (password != confirmPassword) {
        errorBox.innerHTML = "Password and Confirm Password do not match.";
        return false;
    }

    return true;
}
