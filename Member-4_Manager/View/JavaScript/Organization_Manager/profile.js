function validateForm() {

    var organization = document.getElementById("organizationName").value.trim();
    var manager = document.getElementById("managerName").value.trim();
    var email = document.getElementById("officialEmail").value.trim();
    var phone = document.getElementById("phone").value.trim();
    var errorBox = document.getElementById("error");

    errorBox.innerHTML = "";

    if (organization == "") {
        errorBox.innerHTML = "Please enter the organization name.";
        return false;
    }

    if (manager == "") {
        errorBox.innerHTML = "Please enter the manager name.";
        return false;
    }

    if (/[^A-Za-z ]/.test(manager)) {
        errorBox.innerHTML = "Manager name can contain only letters and spaces.";
        return false;
    }

    if (email != "" && (email.indexOf("@") == -1 || email.indexOf(".") == -1)) {
        errorBox.innerHTML = "Email is not valid (it needs @ and .).";
        return false;
    }

    if (phone != "" && (isNaN(phone) || phone.length < 6 || phone.length > 15)) {
        errorBox.innerHTML = "Phone number must contain 6 to 15 digits.";
        return false;
    }

    return true;
}
