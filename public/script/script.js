$(document).ready(function () {
    $(".deleteTask").click(function () {
        let x = confirm("Czy jesteś pewny?")
        if (x) {
            return true;
        }
        return false;
    });
    $("#datepicker").datepicker({ dateFormat: "yy-mm-dd" });


});