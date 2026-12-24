
function requestJSON(fileName, query, displayFunction) {

    var xhttp = new XMLHttpRequest();

    var message = document.getElementById("message");

    xhttp.onreadystatechange = function() {

        if (this.readyState == 4) {

            if (this.status == 200) {

                var data;

                try {

                    data = JSON.parse(this.responseText);

                } catch (error) {

                    if (message) {
                        message.innerHTML =
                            "Invalid JSON response. Check PHP errors.";
                    }

                    console.error(this.responseText);

                    return;

                }

                var jsonResult =
                    document.getElementById("jsonResult");

                if (jsonResult) {
                    jsonResult.textContent = this.responseText;
                }

                if (data.error) {

                    if (message) {
                        message.innerHTML = data.error;
                    }

                    return;

                }

                displayFunction(data);

                if (message) {
                    message.innerHTML = "Data loaded successfully.";
                }

            }

            else {

                if (message) {
                    message.innerHTML =
                        "Request failed. HTTP Status: " + this.status;
                }

                console.error(this.responseText);

            }

        }

    };

    xhttp.open("GET", fileName + query, true);

    xhttp.send();

}


function escapeHTML(value) {

    return String(value == null ? "" : value)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");

}


function showTable(data, fields, headings) {

    var table = "<tr>";

    for (var i = 0; i < headings.length; i++) {

        table += "<th>" + escapeHTML(headings[i]) + "</th>";

    }

    table += "</tr>";

    if (data.length == 0) {

        table += "<tr><td colspan='" +
            headings.length +
            "'>No records found.</td></tr>";

    }

    else {

        for (var i = 0; i < data.length; i++) {

            table += "<tr>";

            for (var j = 0; j < fields.length; j++) {

                table += "<td>" +
                    escapeHTML(data[i][fields[j]]) +
                    "</td>";

            }

            table += "</tr>";

        }

    }

    document.getElementById("dataTable").innerHTML = table;

}


function showPassengerRideTable(data) {

    var table = "<tr>";

    var headings = [
        "Ride ID",
        "Pickup",
        "Destination",
        "Date",
        "Departure",
        "Vehicle",
        "Model",
        "Driver",
        "Available Seats",
        "Fare",
        "Action"
    ];

    for (var i = 0; i < headings.length; i++) {

        table += "<th>" + escapeHTML(headings[i]) + "</th>";

    }

    table += "</tr>";

    if (data.length == 0) {

        table += "<tr><td colspan='11'>No available rides found.</td></tr>";

    }

    else {

        for (var i = 0; i < data.length; i++) {

            table += "<tr>";

            table += "<td>" +
                escapeHTML(data[i].ride_id) + "</td>";

            table += "<td>" +
                escapeHTML(data[i].pickup_location) + "</td>";

            table += "<td>" +
                escapeHTML(data[i].destination) + "</td>";

            table += "<td>" +
                escapeHTML(data[i].ride_date) + "</td>";

            table += "<td>" +
                escapeHTML(data[i].departure_time) + "</td>";

            table += "<td>" +
                escapeHTML(data[i].vehicle_type) + "</td>";

            table += "<td>" +
                escapeHTML(data[i].vehicle_model) + "</td>";

            table += "<td>" +
                escapeHTML(data[i].driver_name) + "</td>";

            table += "<td>" +
                escapeHTML(data[i].available_seats) + "</td>";

            table += "<td>" +
                escapeHTML(data[i].fare) + " BDT</td>";

            table += "<td><button type='button' onclick='bookSelectedRide(" +
                Number(data[i].ride_id) +
                ")'>Book Seat</button></td>";

            table += "</tr>";

        }

    }

    document.getElementById("dataTable").innerHTML = table;

}


function bookSelectedRide(rideID) {

    if (!Number.isInteger(Number(rideID)) || Number(rideID) < 1) {

        alert("Invalid Ride ID.");

        return;

    }

    window.location.href =
        "Book_a_Seat.html?ride_id=" + encodeURIComponent(rideID);

}


function loadPassengerRides() {

    var pickup = document.getElementById("pickup").value.trim();

    var destination =
        document.getElementById("destination").value.trim();

    var date = document.getElementById("date").value;

    var time = document.getElementById("time").value;

    var vehicle = document.getElementById("vehicle").value;

    var fare = document.getElementById("fare").value;


    var query = "?pickup=" + encodeURIComponent(pickup) +
                "&destination=" + encodeURIComponent(destination) +
                "&date=" + encodeURIComponent(date) +
                "&time=" + encodeURIComponent(time) +
                "&vehicle=" + encodeURIComponent(vehicle) +
                "&fare=" + encodeURIComponent(fare);


    var message = document.getElementById("message");

    if (message) {
        message.innerHTML = "Searching available rides...";
    }

    requestJSON(
        "../../Controller/AJAX_JSON/Passenger/search_rides_json.php",
        query,
        function(data) {

            showPassengerRideTable(data);

        }
    );

}


function resetPassengerRides() {

    setTimeout(function() {

        loadPassengerRides();

    }, 0);

}


function loadPassengerHistory() {

    requestJSON(
        "../../Controller/AJAX_JSON/Passenger/ride_history_json.php",
        "",
        function(data) {

            showTable(

                data,

                [
                    "booking_id",
                    "ride_id",
                    "pickup_location",
                    "destination",
                    "ride_date",
                    "departure_time",
                    "seats",
                    "total_fare",
                    "status"
                ],

                [
                    "Booking ID",
                    "Ride ID",
                    "Pickup",
                    "Destination",
                    "Date",
                    "Departure",
                    "Seats",
                    "Total Fare",
                    "Status"
                ]

            );

        }
    );

}
