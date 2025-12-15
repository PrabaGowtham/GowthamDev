
//Initialation
$(document).ready(function () {
    $('#doctorexporttable').DataTable();
});
//Initialation

$("body").on("click", "#exporttobrevo", function () {
    var formData = new FormData();

    $.confirm({
        title: "Confirm!",
        content: "Are you sure want to Export?",
        buttons: {
            confirm: function () {
                $.ajax({
                    url: "ajax/export-brevo-controller.php",
                    type: "POST",
                    cache: false,
                    processData: false,
                    contentType: false,
                    data: formData,
                    beforeSend: function () {
                        $("#mainloader").show();
                    },
                    success: function (data) {
                        $("#mainloader").hide();
                        console.log(data);
                        $.alert({
                            title: "Success!",
                            content: "Export <strong>Successfull!</strong>.",
                            icon: "fa fa-check-circle",
                            type: "green",
                            buttons: {
                                okay: function () {
                                    location.reload();
                                },
                            },
                        });
                    },
                    error: function (data) {
                        console.log(data);
                        $("#mainloader").hide();


                    },
                });
            },
            cancel: function () { },
        },
    });

});