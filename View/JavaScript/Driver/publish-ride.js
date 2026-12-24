function logout() {
    return confirm("Do you want to log out?");
}

function showEarning() {
    var seats = Number(document.getElementById("seats").value);
    var fare = Number(document.getElementById("fare").value);
    document.getElementById("earning").innerHTML = seats * fare;
}

function countNotes() {
    document.getElementById("count").innerHTML = document.getElementById("notes").value.length;
}

function publishRide() {
    var vehicle = document.getElementById("vehicle");
    var from = document.getElementById("from").value.trim();
    var to = document.getElementById("to").value.trim();
    var date = document.getElementById("date").value;
    var seats = Number(document.getElementById("seats").value);
    var fare = Number(document.getElementById("fare").value);

    var errorBox = document.getElementById("error");
    errorBox.innerHTML = "";

    if (vehicle.value == "") {
        errorBox.innerHTML = "Please add a vehicle first.";
        return false;
    }

    var vehicleSeats = Number(vehicle.options[vehicle.selectedIndex].getAttribute("data-seats"));

    if (from == "") {
        errorBox.innerHTML = "Please enter the pickup point.";
        return false;
    }

    if (to == "") {
        errorBox.innerHTML = "Please enter the destination.";
        return false;
    }

    if (from == to) {
        errorBox.innerHTML = "Pickup point and destination cannot be the same.";
        return false;
    }

    if (date == "") {
        errorBox.innerHTML = "Please select the date.";
        return false;
    }

    if (isNaN(seats) || seats < 1) {
        errorBox.innerHTML = "Please give at least 1 seat.";
        return false;
    }

    if (seats > vehicleSeats) {
        errorBox.innerHTML = "This vehicle has only " + vehicleSeats + " seat(s).";
        return false;
    }

    if (isNaN(fare) || fare < 10) {
        errorBox.innerHTML = "Fare must be at least 10 Taka.";
        return false;
    }

    return true;
}

function getVehicle() {
    var id = document.getElementById("vehicle").value;

    if (id == "") {
        return;
    }

    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            var data = JSON.parse(this.responseText);

            if (data.error) {
                document.getElementById("vehicleInfo").textContent = data.error;
            } else {
                document.getElementById("vehicleInfo").textContent =
                    data.vehicle_type + " | " + data.plate_number + " | " + data.color +
                    " | " + data.seats + " seats | Facilities: " + data.facilities;
            }
        }
    };

    xhttp.open("GET", "../../Controller/AJAX_JSON/Driver/vehicle_json.php?id=" + id, true);
    xhttp.send();
}

showEarning();
countNotes();
getVehicle();
