function logout() {
    return confirm("Do you want to log out?");
}

function toggleInfo() {
    var info = document.getElementById("info");
    var btn = document.getElementById("infoBtn");

    if (info.style.display == "none") {
        info.style.display = "grid";
        btn.innerHTML = "Hide";
    } else {
        info.style.display = "none";
        btn.innerHTML = "Show";
    }
}

function loadRides() {
    var filter = document.getElementById("rideFilter").value;

    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            var rides = JSON.parse(this.responseText);

            if (rides.error) {
                document.getElementById("rideTable").innerHTML =
                    "<tr><td colspan='6' class='empty'>" + rides.error + "</td></tr>";
                return;
            }

            var rows = "";
            for (var i = 0; i < rides.length; i++) {
                rows += "<tr><td>" + rides[i].route + "</td><td>" + rides[i].date +
                    "</td><td>" + rides[i].time + "</td><td>" + rides[i].seats +
                    "</td><td>" + rides[i].fare + " Tk</td><td><span class='badge " +
                    rides[i].status + "'>" + rides[i].label + "</span></td></tr>";
            }

            if (rows == "") {
                rows = "<tr><td colspan='6' class='empty'>No rides found.</td></tr>";
            }
            document.getElementById("rideTable").innerHTML = rows;
        }
    };

    xhttp.open("GET", "../../Controller/AJAX_JSON/Driver/rides_json.php?filter=" + filter, true);
    xhttp.send();
}

loadRides();
