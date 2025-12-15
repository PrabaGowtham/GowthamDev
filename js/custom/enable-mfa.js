$("body").on("click", "#checkVirtualMfa", function () {
    $("#divMfaActived").hide();

    if ($("#checkVirtualMfa").is(":checked")) {
        $("#divVirtualMfaActive").show();
        enableVirtualmfa();
    } else {
        $("#divVirtualMfaActive").hide();
        diableVirtualmfa();
    }
});

function enableVirtualmfa() {
    var formData = new FormData();

    var secretKey = $("#virtualMfaSecretKey").val();
    formData.append("secretKey", secretKey);

    console.log(secretKey);


    $.ajax({
        url: "ajax/enable-virtual-mfa.php",
        type: "POST",
        cache: false,
        processData: false,
        contentType: false,
        data: formData,
        beforeSend: function () {
            $("#mainloader").show();
        },
        success: function (data) {
            console.log(data);
            $("#mainloader").hide();

        },
        error: function (data) {
            console.log(data);
            $("#mainloader").hide();


        },
    });


}

function diableVirtualmfa() {

    $.ajax({
        url: "ajax/disable-virtual-mfa.php",
        type: "POST",
        beforeSend: function () {
            $("#mainloader").show();
        },
        success: function (data) {
            console.log(data);
            $("#mainloader").hide();
        },
    });
}