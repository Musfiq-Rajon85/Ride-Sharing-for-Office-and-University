function validateForm(form) {

    var errorBox = form.querySelector(".error-message");
    errorBox.innerHTML = "";

    var fromDate = document.getElementById("fromDate").value;
    var toDate = document.getElementById("toDate").value;

    if (fromDate != "" && toDate != "" && fromDate > toDate) {
        errorBox.innerHTML = "From Date must be earlier than To Date.";
        return false;
    }

    return true;
}

function drawChart() {

    var canvas = document.getElementById("rideChart");
    var ctx = canvas.getContext("2d");
    var rows = document.getElementById("reportTable").getElementsByTagName("tbody")[0].getElementsByTagName("tr");

    ctx.clearRect(0, 0, canvas.width, canvas.height);
    ctx.font = "12px Arial";

    var dates = [];
    var rideTotals = [];
    var passengerTotals = [];

    for (var i = 0; i < rows.length; i++) {

        var cells = rows[i].getElementsByTagName("td");

        if (cells.length == 4) {

            var date = cells[0].textContent;
            var position = -1;

            for (var j = 0; j < dates.length; j++) {
                if (dates[j] == date) {
                    position = j;
                }
            }

            if (position == -1) {
                dates.push(date);
                rideTotals.push(0);
                passengerTotals.push(0);
                position = dates.length - 1;
            }

            rideTotals[position] = rideTotals[position] + Number(cells[2].textContent);
            passengerTotals[position] = passengerTotals[position] + Number(cells[3].textContent);
        }
    }

    if (dates.length == 0) {
        ctx.fillStyle = "#667085";
        ctx.fillText("No data to draw", 20, 30);
        return;
    }

    var biggest = 1;

    for (var k = 0; k < dates.length; k++) {
        if (rideTotals[k] > biggest) { biggest = rideTotals[k]; }
        if (passengerTotals[k] > biggest) { biggest = passengerTotals[k]; }
    }

    var chartHeight = canvas.height - 40;
    var slotWidth = (canvas.width - 50) / dates.length;
    var barWidth = Math.min(slotWidth / 2 - 6, 26);

    for (var n = 0; n < dates.length; n++) {

        var x = 45 + n * slotWidth + slotWidth / 2 - barWidth;
        var rideHeight = rideTotals[n] / biggest * chartHeight;
        var passengerHeight = passengerTotals[n] / biggest * chartHeight;

        ctx.fillStyle = "#0e8a82";
        ctx.fillRect(x, chartHeight + 10 - rideHeight, barWidth, rideHeight);

        ctx.fillStyle = "#e0a030";
        ctx.fillRect(x + barWidth + 2, chartHeight + 10 - passengerHeight, barWidth, passengerHeight);

        ctx.fillStyle = "#1b2a41";
        ctx.fillText(dates[n].substring(5), x, canvas.height - 8);
    }

    ctx.fillStyle = "#0e8a82";
    ctx.fillRect(45, 0, 10, 10);
    ctx.fillStyle = "#1b2a41";
    ctx.fillText("Rides", 60, 9);

    ctx.fillStyle = "#e0a030";
    ctx.fillRect(110, 0, 10, 10);
    ctx.fillStyle = "#1b2a41";
    ctx.fillText("Passengers", 125, 9);
}

drawChart();
