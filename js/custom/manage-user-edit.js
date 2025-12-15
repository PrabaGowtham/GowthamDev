
$(document).ready(function () {
    $('#usermanage').DataTable();
});

$(document).ready(function () {
    $(".selectize").selectize({
        maxItems: null,
    });



    $(".countrySelector").countrySelect({
        defaultCountry: "ph",
        onlyCountries: ["ph"],
        responsiveDropdown: true,
      });

      var input = document.querySelector(".teleSelector");
      window.intlTelInput(input, {
        formatOnDisplay: true,
        defaultCountry: "ph",
        onlyCountries: ["ph"],
        separateDialCode: true,
        utilsScript: "source/telephone-select/js/utils.js",
      });

    $("#txtCity").selectize();
    $("#txtCountry").trigger("change");
});

$("body").on("change", "#txtCountry", function () {
    $("#txtCity")[0].selectize.destroy();

    var formData = new FormData();
    const countryData = $("#txtCountry").countrySelect("getSelectedCountryData");
    var country = countryData.name;
    formData.append("country", country);

    var city = $(this).attr("data-city");
    formData.append("city", city);

    $.ajax({
        url: "ajax/get-city-by-country-update.php",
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
            const responceData = JSON.parse(data);
            $("#txtCity").html(responceData.cityOption);
            $("#txtCity").selectize();
        },
        error: function (data) {
            console.log(data);
            $("#mainloader").hide();

            ajaxError(data);
        },
    });;
});


//Admin account create
$("body").on("click", "#usercreate", function () {
    var formData = new FormData();

    var txtFName = $("#txtFName").val();
    formData.append("txtFName", txtFName);

    var txtLastName = $("#txtLastName").val();
    formData.append("txtLastName", txtLastName);

    var txtEmail = $("#txtEmail").val();
    formData.append("txtEmail", txtEmail);

    var contactInput = document.querySelector("#txtPhone");
    const contactData = window.intlTelInputGlobals.getInstance(contactInput);
    var contactNo = contactData.getNumber();
    formData.append("txtPhone", contactNo);

    var txtCountry = $("#txtCountry").val();
    formData.append("txtCountry", txtCountry);

    var txtCity = $("#txtCity").val();
    formData.append("txtCity", txtCity);

    var txtAddress = $("#txtAddress").val();
    formData.append("txtAddress", txtAddress);

    // var txtPostCode = $("#txtPostCode").val();
    // formData.append("txtPostCode", txtPostCode);

    var txtPassword = $("#txtPassword").val();
    formData.append("txtPassword", txtPassword);

    var txtRePassword = $("#txtRePassword").val();
    formData.append("txtRePassword", txtRePassword);

    var accounttype = $("#accounttype").val();
    formData.append("accounttype", accounttype);

    console.log(txtFName);
    console.log(txtCountry);
    console.log(contactNo);

    //Validation
    if (txtFName == "") {
        $("#txtFName").focus();
        $.alert({
            title: "Alert!",
            content: "Please enter the First name",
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

    if (txtLastName == "") {
        $("#txtLastName").focus();
        $.alert({
            title: "Alert!",
            content: "Please enter the Last name",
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

    if (txtEmail == "") {
        $("#txtEmail").focus();
        $.alert({
            title: "Alert!",
            content: "Please enter the Email Address",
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

    if (txtPassword == "") {
        $("#txtPassword").focus();
        $.alert({
            title: "Alert!",
            content: "Please enter the Password",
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

    if (txtRePassword == "") {
        $("#txtRePassword").focus();
        $.alert({
            title: "Alert!",
            content: "Please enter the Password",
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

    if (txtPassword != txtRePassword) {

        $.alert({
            title: "Alert!",
            content: "Password Not Match!",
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
    //End Validation



    $.ajax({
        url: "ajax/manage-user-controller.php",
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
                content: "User created successfully.",
                icon: "fa fa-check-circle",
                type: "green",
                buttons: {
                    okay: function () {
                        location.href="index.php?page=manage-user"
                    },
                },
            });
        },
        error: function (data) {
            console.log(data);
            $("#mainloader").hide();
        },
    });
});


//Admin account update
$("body").on("click", "#userupdate", function () {
    var formData = new FormData();

    var txtFName = $("#txtFName").val();
    formData.append("txtFName", txtFName);

    var empid = $("#empid").val();
    formData.append("empid", empid);

    var txtLastName = $("#txtLastName").val();
    formData.append("txtLastName", txtLastName);

    var txtEmail = $("#txtEmail").val();
    formData.append("txtEmail", txtEmail);

    var contactInput = document.querySelector("#txtPhone");
    const contactData = window.intlTelInputGlobals.getInstance(contactInput);
    var contactNo = contactData.getNumber();
    formData.append("txtPhone", contactNo);

    var txtCountry = $("#txtCountry").val();
    formData.append("txtCountry", txtCountry);

    var txtCity = $("#txtCity").val();
    formData.append("txtCity", txtCity);

    console.log(txtCity)

    var txtAddress = $("#txtAddress").val();
    formData.append("txtAddress", txtAddress);

    // var txtPostCode = $("#txtPostCode").val();
    // formData.append("txtPostCode", txtPostCode);

    var accounttype = $("#accounttype").val();
    formData.append("accounttype", accounttype);

    console.log(txtFName);
    console.log(txtCountry);
    console.log(contactNo);

    //Validation
    if (txtFName == "") {
        $("#txtFName").focus();
        $.alert({
            title: "Alert!",
            content: "Please enter the First name",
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

    if (txtLastName == "") {
        $("#txtLastName").focus();
        $.alert({
            title: "Alert!",
            content: "Please enter the Last name",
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

    if (txtEmail == "") {
        $("#txtEmail").focus();
        $.alert({
            title: "Alert!",
            content: "Please enter the Email Address",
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

    //End Validation



    $.ajax({
        url: "ajax/manage-updateuser-controller.php",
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
            const responceData = JSON.parse(data);
            console.log(responceData);

            if (responceData["code"] == 200) {
                $.alert({
                    title: "Success!",
                    content: "Update <strong>Successfull!</strong>.",
                    icon: "fa fa-check-circle",
                    type: "green",
                    buttons: {
                        okay: function () {
                            window.location.href = "index.php?page=manage-user";
                        },
                    },
                });
            } else if (responceData["code"] == 505) {
                $.alert({
                    title: "Alert!",
                    content: "Already registered Email Try Again!",
                    icon: "fa fa-exclamation-triangle",
                    type: "red",
                    theme: "modern",
                    buttons: {
                        okay: function () {
                            location.reload();
                        },
                    },
                });
            }

        },
        error: function (data) {
            console.log(data);
            $("#mainloader").hide();
        },
    });
});

$('body').on('click', '.btnDeleteUser', function () {
    var formData = new FormData();

    id = $(this).attr('id');
    formData.append('id', id);

    $.confirm({
        title: "Confirm!",
        content: "Are you sure want to delete ?",
        buttons: {
            confirm: function () {
                $.ajax({
                    url: "ajax/delete-user-controller.php",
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


//user reset password
$("body").on("click", "#userresetpassword", function () {
    var formData = new FormData();

    var newpassword = $("#newpassword").val();
    formData.append("newpassword", newpassword);

    var retypepassword = $("#retypepassword").val();
    formData.append("retypepassword", retypepassword);

    var userid = $('#userid').val();
    formData.append("userid", userid);



    if (newpassword == "") {
        $("#newpassword").focus();
        $.alert({
            title: "Alert!",
            content: "Please Enter The New Password",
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

    if (retypepassword == "") {
        $("#retypepassword").focus();
        $.alert({
            title: "Alert!",
            content: "Please Enter The Re-Type Password",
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

    if (retypepassword != newpassword) {
        $.alert({
            title: "Alert!",
            content: "Password Not Match Try Again!",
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
        url: "ajax/resetpassword-useracc-controller.php",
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

            const responceData = JSON.parse(data);
            console.log(responceData);
            $.alert({
                title: "Success!",
                content: "Reset<strong>Successfully!</strong>.",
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

});
//user reset password


//Edit view model
$(document).ready(function () {
    $(document).on('click', '.resetuserpassword', function () {
        $userid = $(this).attr("id");

        $('#resetpasswordmodal').modal('show');
        $('#userid').val($userid);

    });
});

