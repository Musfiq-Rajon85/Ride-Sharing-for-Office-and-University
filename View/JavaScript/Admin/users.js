function validateForm(form) {

    var errorBox = form.querySelector(".error-message");

    if (errorBox) {

        errorBox.innerHTML = "";

    }


    if (form.id == "userSearchForm") {

        var userID = document.getElementById("userID").value.trim();

        var userName = document.getElementById("userName").value.trim();

        var email = document.getElementById("email").value.trim();

        var role = document.getElementById("role").value;

        var status = document.getElementById("status").value;


        if (userID == "" && userName == "" && email == ""
            && role == "all" && status == "all") {

            errorBox.innerHTML = "Please enter User ID, User Name, Email, or select a filter.";

            return false;

        }


        if (userID != "" && !/^[0-9]+$/.test(userID)) {

            errorBox.innerHTML = "User ID must contain numbers only.";

            return false;

        }


        if (userName != "" && /[^A-Za-z ]/.test(userName)) {

            errorBox.innerHTML = "User Name can contain only letters and spaces.";

            return false;

        }


        if (email != "" &&
            !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {

            errorBox.innerHTML = "Please enter a valid Email Address.";

            return false;

        }


        return true;

    }


    if (form.id == "userUpdateForm") {

        var manageID = document.getElementById("manageID").value.trim();

        var remarks = document.getElementById("remarks").value.trim();


        if (manageID == "") {

            errorBox.innerHTML = "Please enter the User ID.";

            return false;

        }


        if (!/^[0-9]+$/.test(manageID)) {

            errorBox.innerHTML = "User ID must contain numbers only.";

            return false;

        }


        if (remarks != "" && remarks.length < 3) {

            errorBox.innerHTML = "Admin Remarks must contain at least 3 characters.";

            return false;

        }


        return true;

    }


    return false;

}
