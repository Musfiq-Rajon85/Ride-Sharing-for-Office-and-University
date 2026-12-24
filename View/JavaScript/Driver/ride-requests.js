function logout() {
    return confirm("Do you want to log out?");
}

function confirmAction(action) {
    return confirm("Do you want to " + action + " this request?");
}

function loadHistory() {
    var filter = document.getElementById("historyFilter").value;

    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            var requests = JSON.parse(this.responseText);

            if (requests.error) {
                document.getElementById("historyTable").innerHTML =
                    "<tr><td colspan='5' class='empty'>" + requests.error + "</td></tr>";
                return;
            }

            var rows = "";
            for (var i = 0; i < requests.length; i++) {
                rows += "<tr><td>" + requests[i].passenger + "</td><td>" + requests[i].ride +
                    "</td><td>" + requests[i].seats + "</td><td>" + requests[i].total +
                    " Tk</td><td><span class='badge " + requests[i].status + "'>" +
                    requests[i].status + "</span></td></tr>";
            }

            if (rows == "") {
                rows = "<tr><td colspan='5' class='empty'>No requests yet.</td></tr>";
            }
            document.getElementById("historyTable").innerHTML = rows;
        }
    };

    xhttp.open("GET", "../../Controller/AJAX_JSON/Driver/requests_json.php?filter=" + filter, true);
    xhttp.send();
}

function loadPending() {
    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            var data = JSON.parse(this.responseText);

            if (data.error) {
                document.getElementById("pendingTable").innerHTML =
                    "<tr><td colspan='6' class='empty'>" + data.error + "</td></tr>";
                return;
            }

            var rows = "";
            for (var i = 0; i < data.requests.length; i++) {
                rows += "<tr><td>" + data.requests[i].passenger + "</td><td>" + data.requests[i].phone +
                    "</td><td>" + data.requests[i].ride + "</td><td>" + data.requests[i].date + ", " + data.requests[i].time +
                    "</td><td>" + data.requests[i].seats + "</td><td>" +
                    "<form action='../../Controller/Driver/update_request.php' method='post' class='inline-form'>" +
                    "<input type='hidden' name='booking_id' value='" + data.requests[i].id + "'>" +
                    "<button type='submit' name='status' value='Confirmed' class='btn green' onclick='return confirmAction(\"accept\")'>Accept</button> " +
                    "<button type='submit' name='status' value='Cancelled' class='btn red' onclick='return confirmAction(\"reject\")'>Reject</button>" +
                    "</form></td></tr>";
            }

            if (rows == "") {
                rows = "<tr><td colspan='6' class='empty'>No pending requests.</td></tr>";
            }

            document.getElementById("pendingTable").innerHTML = rows;
            document.getElementById("pendingCount").innerHTML = data.pending;
            document.getElementById("confirmedCount").innerHTML = data.confirmed;
            document.getElementById("cancelledCount").innerHTML = data.cancelled;
            document.getElementById("totalFare").innerHTML = data.total;
        }
    };

    xhttp.open("GET", "../../Controller/AJAX_JSON/Driver/pending_json.php", true);
    xhttp.send();
}

loadHistory();
