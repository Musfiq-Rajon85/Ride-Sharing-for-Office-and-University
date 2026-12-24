function logout() {
    return confirm("Do you want to log out?");
}

function countBio() {
    document.getElementById("count").innerHTML = document.getElementById("bio").value.length;
}

function saveProfile() {
    var name = document.getElementById("fullname").value.trim();
    var email = document.getElementById("email").value.trim();
    var phone = document.getElementById("phone").value.trim();
    var org = document.getElementById("org").value.trim();
    var license = document.getElementById("license").value.trim();

    var errorBox = document.getElementById("error");
    errorBox.innerHTML = "";

    if (name == "") {
        errorBox.innerHTML = "Please enter your full name.";
        return false;
    }

    if (email.indexOf("@") == -1 || email.indexOf(".") == -1) {
        errorBox.innerHTML = "Email is not valid (it needs @ and .).";
        return false;
    }

    if (isNaN(phone) || phone.length != 11) {
        errorBox.innerHTML = "Phone number must be 11 digits.";
        return false;
    }

    if (org == "") {
        errorBox.innerHTML = "Please enter your university or office name.";
        return false;
    }

    if (license == "") {
        errorBox.innerHTML = "Please enter your driving license number.";
        return false;
    }

    return true;
}

function checkEmail() {
    var email = document.getElementById("email").value.trim();

    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            var data = JSON.parse(this.responseText);

            if (data.error) {
                document.getElementById("emailInfo").textContent = data.error;
            } else {
                document.getElementById("emailInfo").textContent = data.message;
            }
        }
    };

    xhttp.open("GET", "../../Controller/AJAX_JSON/Driver/email_json.php?email=" + encodeURIComponent(email), true);
    xhttp.send();
}

countBio();
