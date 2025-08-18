$(document).ready(function () {

    $("#datepicker").datepicker({ dateFormat: "yy-mm-dd" });

    function deleteTask() {
        let x = confirm("Czy jesteś pewny?")
        if (x) {
            return true;
        }
        return false;
    }
});