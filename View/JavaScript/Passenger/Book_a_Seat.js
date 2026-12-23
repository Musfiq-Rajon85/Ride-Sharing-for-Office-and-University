
function loadRideDetails() {

    var params = new URLSearchParams(window.location.search);

    var rideID = params.get("ride_id");

    var message = document.getElementById("bookingMessage");

    var confirmButton =
        document.getElementById("confirmBooking");


    if (rideID == null || rideID == "" || !/^[1-9]\d*$/.test(rideID)) {

        message.innerHTML = "Please select a valid ride from Search and Filter Rides.";

        document.getElementById("pickupDetails").innerHTML = "Not selected";
        document.getElementById("destinationDetails").innerHTML = "Not selected";
        document.getElementById("dateDetails").innerHTML = "Not selected";
        document.getElementById("timeDetails").innerHTML = "Not selected";
        document.getElementById("driverDetails").innerHTML = "Not selected";
        document.getElementById("vehicleDetails").innerHTML = "Not selected";
        document.getElementById("availableDetails").innerHTML = "Not selected";
        document.getElementById("fareDetails").innerHTML = "Not selected";

        confirmButton.disabled = true;

        return;

    }


    message.innerHTML = "Loading selected ride details...";


    var xhttp = new XMLHttpRequest();


    xhttp.onreadystatechange = function() {

        if (this.readyState == 4) {

            if (this.status == 200) {

                var data;

                try {

                    data = JSON.parse(this.responseText);

                } catch (error) {

                    message.innerHTML = "Invalid response from server. Check PHP files.";

                    console.error(this.responseText);

                    return;

                }


                if (data.error) {

                    message.innerHTML = data.error;

                    confirmButton.disabled = true;

                    return;

                }


                document.getElementById("ride-id").value =
                    data.ride_id;

                document.getElementById("pickupDetails").innerHTML =
                    data.pickup_location;

                document.getElementById("destinationDetails").innerHTML =
                    data.destination;

                document.getElementById("dateDetails").innerHTML =
                    data.ride_date;

                document.getElementById("timeDetails").innerHTML =
                    data.departure_time;

                document.getElementById("driverDetails").innerHTML =
                    data.driver_name;

                document.getElementById("vehicleDetails").innerHTML =
                    data.vehicle_type + " - " + data.vehicle_model;

                document.getElementById("availableDetails").innerHTML =
                    data.available_seats;

                document.getElementById("fareDetails").innerHTML =
                    data.fare + " BDT";


                var seatsInput = document.getElementById("seats");

                seatsInput.max = data.available_seats;

                seatsInput.dataset.fare = data.fare;

                seatsInput.value = 1;

                seatsInput.disabled = false;


                var requestDate = document.getElementById("request-date");

                var today = new Date();

                var localDate = today.getFullYear() + "-" + String(today.getMonth() + 1).padStart(2, "0") + "-" + String(today.getDate()).padStart(2, "0");

                requestDate.min = localDate;

                requestDate.value = localDate;


                confirmButton.disabled = false;


                calculateFare();


                message.innerHTML =
                    "Ride details loaded successfully.";

            }

            else {

                message.innerHTML =
                    "Unable to load ride details. HTTP Status: " +
                    this.status;

                console.error(this.responseText);

                confirmButton.disabled = true;

            }

        }

    };


    xhttp.open(
        "GET",
        "../../Controller/AJAX_JSON/Passenger/ride_details_json.php?ride_id=" +
        encodeURIComponent(rideID),
        true
    );

    xhttp.send();

}


function calculateFare() {

    var seats = Number(document.getElementById("seats").value);

    var farePerSeat =
        Number(document.getElementById("seats").dataset.fare || 0);

    var totalFare = seats * farePerSeat;

    if (!Number.isFinite(totalFare) || seats < 1) {

        totalFare = 0;

    }

    document.getElementById("totalFare").innerHTML =
        totalFare.toFixed(2) + " BDT";

}


function bookSeat() {

    var rideID = document.getElementById("ride-id").value;

    var seats = document.getElementById("seats").value;

    var requestDate =
        document.getElementById("request-date").value;

    var maximumSeats =
        Number(document.getElementById("seats").max);


    if (rideID == "") {

        alert("Please select a ride.");

        return false;

    }


    if (
        seats == "" ||
        Number(seats) < 1 ||
        Number(seats) > maximumSeats
    ) {

        alert("Please enter a valid number of available seats.");

        return false;

    }


    if (requestDate == "") {

        alert("Please select request date.");

        return false;

    }


    return confirm("Are you sure you want to confirm booking?");

}


window.onload = function() {

    document.getElementById("seats").disabled = true;

    document.getElementById("confirmBooking").disabled = true;

    loadRideDetails();

};
