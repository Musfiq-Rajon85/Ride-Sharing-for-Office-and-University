function validateForm() {

    var email = document.getElementById("email").value.trim();
    var password = document.getElementById("password").value;
    var errorBox = document.getElementById("error");

    errorBox.innerHTML = "";

    if (email == "") {
        errorBox.innerHTML = "Please enter your email.";
        return false;
    }

    if (email.indexOf("@") == -1 || email.indexOf(".") == -1) {
        errorBox.innerHTML = "Email is not valid (it needs @ and .).";
        return false;
    }

    if (password == "") {
        errorBox.innerHTML = "Please enter your password.";
        return false;
    }

    return true;
}
