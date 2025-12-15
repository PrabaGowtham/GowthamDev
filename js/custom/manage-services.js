var $mSelect = $("#select_cat").selectize({
    placeholder: "Select a Category",
});


$(document).ready(function () {

$('#usermanage').dataTable();

    //services add function
    $("body").on("click", "#addservicebtn", function () {
        var formData = new FormData();

        category = $("#select_cat").val();
        formData.append('category', JSON.stringify(category));

        servicename = $("#servicename").val();
        formData.append('servicename', servicename);


        if (category == "") {
            $("#select_cat").focus();
            $.alert({
                title: "Alert!",
                content: "Please Select The Category",
                icon: "fa fa-exclamation-triangle",
                type: "red",
                buttons: {
                    okay: {
                        text: "Okay",
                        btnClass: "btn-red",
                    },
                },
            });
            return false;
        }

        if (servicename == "") {
            $("#servicename").focus();
            $.alert({
                title: "Alert!",
                content: "Enter The Service Name",
                icon: "fa fa-exclamation-triangle",
                type: "red",
                buttons: {
                    okay: {
                        text: "Okay",
                        btnClass: "btn-red",
                    },
                },
            });
            return false;
        }

        $.ajax({
            url: "ajax/manage-services-controller.php",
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
                    content: "Service Created Successfully </strong>.",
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


    })
    //services add function

    //DELETE SERVICES
    $('body').on("click", ".deleteservice", function () {
        var formData = new FormData();


        id = $(this).attr('id');
        formData.append('id', id)


        $.confirm({
            title: "Confirm!",
            content: "Are you sure want to delete ?",
            buttons: {
                confirm: function () {
                    $.ajax({
                        url: "ajax/delete-service-controller.php",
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
                                content: "Deleted <strong>Successfull!</strong>.",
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
    //DELETE SERVICES

    //UPDATE SERVICE
    $("body").on("click", "#Updateservicebtn", function () {
        var formData = new FormData();

        category = $("#select_cat").val();
        formData.append('category', JSON.stringify(category));

        servicename = $("#servicename").val();
        formData.append('servicename', servicename);

        serviceid = $("#serviceid").val();
        formData.append('serviceid', serviceid);

        console.log(category)


        if (category == "") {
            $("#select_cat").focus();
            $.alert({
                title: "Alert!",
                content: "Please Select The Category",
                icon: "fa fa-exclamation-triangle",
                type: "red",
                buttons: {
                    okay: {
                        text: "Okay",
                        btnClass: "btn-red",
                    },
                },
            });
            return false;
        }

        if (servicename == "") {
            $("#servicename").focus();
            $.alert({
                title: "Alert!",
                content: "Enter The Service Name",
                icon: "fa fa-exclamation-triangle",
                type: "red",
                buttons: {
                    okay: {
                        text: "Okay",
                        btnClass: "btn-red",
                    },
                },
            });
            return false;
        }

        $.ajax({
            url: "ajax/update-services-controller.php",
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
                    content: "create <strong>Successfull!</strong>.",
                    icon: "fa fa-check-circle",
                    type: "green",
                    buttons: {
                        okay: function () {
                            window.location.href = "index.php?page=show-manage-services";
                        },
                    },
                });
            },
            error: function (data) {
                console.log(data);
                $("#mainloader").hide();
            },
        });


    })
    //UPDATE SERVICE
})

