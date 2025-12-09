$(document).ready(function () {

    $("#regForm").submit(function (e) {

        let phone = $("input[name='phone']").val();
        if (phone.length !== 10 || isNaN(phone)) {
            alert("Phone number must be 10 digits.");
            e.preventDefault();
        }

    });

});
