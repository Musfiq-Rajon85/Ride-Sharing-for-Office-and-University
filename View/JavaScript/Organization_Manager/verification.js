function filterTable() {

    var search = document.getElementById("searchBox").value.toLowerCase().trim();
    var status = document.getElementById("statusFilter").value;
    var rows = document.getElementById("requestTable").getElementsByTagName("tbody")[0].getElementsByTagName("tr");
    var shown = 0;

    for (var i = 0; i < rows.length; i++) {

        var rowName = rows[i].getAttribute("data-name");

        if (rowName != null) {

            var rowID = rows[i].getAttribute("data-idnumber").toLowerCase();
            var rowStatus = rows[i].getAttribute("data-status");

            var searchMatch = rowName.toLowerCase().indexOf(search) != -1 || rowID.indexOf(search) != -1;
            var statusMatch = (status == "all" || rowStatus == status);

            if (searchMatch && statusMatch) {
                rows[i].style.display = "";
                shown = shown + 1;
            } else {
                rows[i].style.display = "none";
            }
        }
    }

    if (shown == 0) {
        document.getElementById("noMatch").style.display = "block";
    } else {
        document.getElementById("noMatch").style.display = "none";
    }
}

function viewDetails(button) {

    document.getElementById("detailName").textContent = button.getAttribute("data-name");
    document.getElementById("detailID").textContent = button.getAttribute("data-idnumber");
    document.getElementById("detailDepartment").textContent = button.getAttribute("data-department");
    document.getElementById("detailEmail").textContent = button.getAttribute("data-email");
    document.getElementById("detailPhone").textContent = button.getAttribute("data-phone");
    document.getElementById("detailType").textContent = button.getAttribute("data-type");
    document.getElementById("detailDate").textContent = button.getAttribute("data-date");
    document.getElementById("detailStatus").textContent = button.getAttribute("data-status");

    document.getElementById("detailsModal").style.display = "flex";
}

function closeDetails() {

    document.getElementById("detailsModal").style.display = "none";
}
