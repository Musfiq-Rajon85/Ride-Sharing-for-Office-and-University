function logout() {
    return confirm("Do you want to log out?");
}

function getType() {
    var types = document.getElementsByName("type");
    var type = "";

    for (let i = 0; i < types.length; i++) {
        if (types[i].checked) {
            type = types[i].value;
        }
    }
    return type;
}

function maxSeats(type) {
    var max;

    switch (type) {
        case "Car":
            max = 6;
            break;
        case "Bike":
            max = 1;
            break;
        case "CNG":
            max = 3;
            break;
        case "Microbus":
            max = 12;
            break;
        default:
            max = 1;
    }
    return max;
}

function seatLimit() {
    var type = getType();
    var max = maxSeats(type);
    document.getElementById("seatHint").innerHTML = "A " + type + " can have 1 to " + max + " seats.";
    document.getElementById("seats").value = max;
}

function addVehicle() {
    var type = getType();
    var model = document.getElementById("model").value.trim();
    var plate = document.getElementById("plate").value.trim();
    var seats = Number(document.getElementById("seats").value);

    var errorBox = document.getElementById("error");
    errorBox.innerHTML = "";

    if (model == "") {
        errorBox.innerHTML = "Please enter the brand and model.";
        return false;
    }

    if (plate == "") {
        errorBox.innerHTML = "Please enter the number plate.";
        return false;
    }

    if (plate.length < 5) {
        errorBox.innerHTML = "Number plate is too short.";
        return false;
    }

    var max = maxSeats(type);
    if (isNaN(seats) || seats < 1 || seats > max) {
        errorBox.innerHTML = "A " + type + " can have 1 to " + max + " seats.";
        return false;
    }

    return true;
}

function confirmDelete() {
    return confirm("Do you want to delete this vehicle?");
}

function loadVehicles() {
    var type = document.getElementById("vehicleFilter").value;

    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            var vehicles = JSON.parse(this.responseText);

            if (vehicles.error) {
                document.getElementById("vehicleTable").innerHTML =
                    "<tr><td colspan='7' class='empty'>" + vehicles.error + "</td></tr>";
                return;
            }

            var rows = "";
            for (var i = 0; i < vehicles.length; i++) {
                rows += "<tr><td>" + vehicles[i].type + "</td><td>" + vehicles[i].model +
                    "</td><td class='plate'>" + vehicles[i].plate + "</td><td>" + vehicles[i].color +
                    "</td><td>" + vehicles[i].seats + "</td><td>" + vehicles[i].facilities + "</td><td>" +
                    "<a href='../../Controller/Driver/update_vehicle.php?id=" + vehicles[i].id + "' class='btn'>Edit</a> " +
                    "<form action='../../Controller/Driver/delete_vehicle.php' method='post' class='inline-form' onsubmit='return confirmDelete()'>" +
                    "<input type='hidden' name='vehicle_id' value='" + vehicles[i].id + "'>" +
                    "<button type='submit' class='btn red'>Delete</button></form></td></tr>";
            }

            if (rows == "") {
                rows = "<tr><td colspan='7' class='empty'>No vehicle found.</td></tr>";
            }

            document.getElementById("vehicleTable").innerHTML = rows;
            document.getElementById("vehicleCount").innerHTML = vehicles.length;
        }
    };

    xhttp.open("GET", "../../Controller/AJAX_JSON/Driver/vehicles_json.php?type=" + type, true);
    xhttp.send();
}
