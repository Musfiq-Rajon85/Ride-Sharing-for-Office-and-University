
function requestJSON(fileName, query, displayFunction) {

    var xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function() {

        if (this.readyState == 4 && this.status == 200) {

            var data = JSON.parse(this.responseText);

            document.getElementById("jsonResult").textContent = this.responseText;

            displayFunction(data);

            document.getElementById("message").innerHTML = "Data loaded successfully.";

        }

        else if (this.readyState == 4) {

            document.getElementById("message").innerHTML = "Request failed.";

        }

    };

    xhttp.open("GET", fileName + query, true);

    xhttp.send();

}

function showTable(data, fields, headings) {

    var table = "<tr>";

    for (var i = 0; i < headings.length; i++) {

        table += "<th>" + headings[i] + "</th>";

    }

    table += "</tr>";

    if (data.length == 0) {

        table += "<tr><td colspan='" + headings.length +"'>No records found.</td></tr>";

    }

    else {

        for (var i = 0; i < data.length; i++) {

            table += "<tr>";

            for (var j = 0; j < fields.length; j++) {

                table += "<td>" + (data[i][fields[j]] || "") + "</td>";

            }

            table += "</tr>";

        }

    }

    document.getElementById("dataTable").innerHTML = table;

}

function loadUsers() {

    var name = document.getElementById("userName").value;
    var email = document.getElementById("userEmail").value;

    var query = "?userName=" + encodeURIComponent(name) +
                "&email=" + encodeURIComponent(email);

    requestJSON("../../Controller/AJAX_JSON/Admin/users_json.php", query, function(data) {

        showTable(data,["user_id", "full_name", "email", "phone", "role", "created_at", "status"], ["ID", "Name", "Email", "Phone", "Role", "Created", "Status"]);

    });

}

function loadRides() {

    var id = document.getElementById("rideID").value;
    var passenger = document.getElementById("passenger").value;

    var query = "?rideID=" + encodeURIComponent(id) +
                "&passenger=" + encodeURIComponent(passenger);

    requestJSON("../../Controller/AJAX_JSON/Admin/rides_json.php", query, function(data) {

        showTable(data,["ride_id", "passenger_name", "driver_name", "pickup_location","destination", "ride_date", "fare", "status"], ["ID", "Passenger", "Driver", "Pickup", "Destination","Date", "Fare", "Status"]);

    });

}


function loadReports() {

    var id = document.getElementById("reportID").value;

    var query = "?reportID=" + encodeURIComponent(id);

    requestJSON("../../Controller/AJAX_JSON/Admin/reports_json.php", query, function(data) {

        showTable(data,["report_id", "report_type", "start_date", "end_date","status", "remarks", "created_at"], ["ID", "Type", "Start", "End", "Status", "Remarks", "Created"]);

    });

}


function loadComplaints() {

    var id = document.getElementById("complaintID").value;
    var name = document.getElementById("complaintUser").value;

    var query = "?complaintID=" + encodeURIComponent(id) +
                "&userName=" + encodeURIComponent(name);

    requestJSON("../../Controller/AJAX_JSON/Admin/complaints_json.php", query, function(data) {

        showTable(data,["complaint_id", "user_name", "email", "role","complaint_type", "description", "created_at", "status", "remarks"], ["ID", "User", "Email", "Role", "Type","Description", "Date", "Status", "Remarks"]);

    });

}


function loadDashboard() {

    requestJSON("../../Controller/AJAX_JSON/Admin/dashboard_json.php", "", function(data) {

        var table = "<tr><th>Dashboard Item</th><th>Total</th></tr>";

        for (var key in data) {

            table += "<tr><td>" + key + "</td><td>" + data[key] + "</td></tr>";

        }

        document.getElementById("dataTable").innerHTML = table;

    });

}
