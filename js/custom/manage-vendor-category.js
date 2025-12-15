$("body").on("click", "#savecat", function () {

    var formData = new FormData();


    //CSRF Protection
    var CSRF_TOKEN = $("#CSRF_TOKEN").val();
    formData.append("CSRF_TOKEN", CSRF_TOKEN);
    //CSRF Protection

    var icons = $("#icons").val();
    formData.append("icons", icons);

    var categoryname = $("#categoryname").val();
    formData.append("categoryname", categoryname);


    console.log(icons);
    console.log(categoryname);


    if (categoryname == "") {
        $("#categoryname").focus();
        $.alert({
            title: "Alert!",
            content: "Please enter the categoryname",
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

    if (icons == "") {
        $("#icons").focus();
        $.alert({
            title: "Alert!",
            content: "Please select the icon",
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
        url: "ajax/manage-vendor-category.php",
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
            $.alert({
                title: "Success!",
                content: "<strong>Successfully!</strong>.",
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


delete
    $("body").on("click", ".deletecat", function () {
        var formData = new FormData();

        //CSRF Protection
        var CSRF_TOKEN = $("#CSRF_TOKEN").val();
        formData.append("CSRF_TOKEN", CSRF_TOKEN);
        //CSRF Protection

        var id = $(this).attr("id");
        formData.append("id", id);

        console.log(id);

        $.confirm({
            title: "Confirm!",
            content: "Are you sure want to delete ?",
            buttons: {
                confirm: function () {
                    $.ajax({
                        url: "ajax/vendor-category-delete.php",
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


delete
    $("body").on("click", ".deletecategory", function () {
        var formData = new FormData();

        //CSRF Protection
        var CSRF_TOKEN = $("#CSRF_TOKEN").val();
        formData.append("CSRF_TOKEN", CSRF_TOKEN);
        //CSRF Protection

        var id = $(this).attr("id");
        formData.append("id", id);

        console.log(id);

        $.confirm({
            title: "Confirm!",
            content: "Are you sure want to delete ?",
            buttons: {
                confirm: function () {
                    $.ajax({
                        url: "ajax/category-delete.php",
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
                                        window.location.href = "index.php?page=manage-category";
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

//update category
$("body").on("click", ".updatecat", function () {

    var formData = new FormData();


    //CSRF Protection
    var CSRF_TOKEN = $("#CSRF_TOKEN").val();
    formData.append("CSRF_TOKEN", CSRF_TOKEN);
    //CSRF Protection

    var icons = $("#icons").val();
    formData.append("icons", icons);

    var categoryname = $("#categoryname").val();
    formData.append("categoryname", categoryname);

    var id = $(this).attr("id");
    formData.append("id", id);

    console.log(icons);
    console.log(categoryname);


    if (categoryname == "") {
        $("#categoryname").focus();
        $.alert({
            title: "Alert!",
            content: "Please enter the categoryname",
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

    if (icons == "") {
        $("#icons").focus();
        $.alert({
            title: "Alert!",
            content: "Please select the icon",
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
        url: "ajax/vendor-edit-category.php",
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
            $.alert({
                title: "Success!",
                content: "<strong>Successfully!</strong>.",
                icon: "fa fa-check-circle",
                type: "green",
                buttons: {
                    okay: function () {
                        window.location.href = "index.php?page=manage-vendor-category";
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

//Modal to set id - START
$(document).on('click', '.getCategoryId', function () {
    $categoryId = $(this).attr("id");

    $('#addSubCategoryModal').modal('show');
    $('#categoryId').val($categoryId);

});
//Modal to set id - END

//Add SUb Category - START
$('body'). on('click', '#btnAddSubCategory', function(){
    var formData = new FormData();

    //CSRF Protection
    var CSRF_TOKEN = $("#CSRF_TOKEN").val();
    formData.append("CSRF_TOKEN", CSRF_TOKEN);
    //CSRF Protection

    var categoryId = $('#categoryId').val();
    formData.append("categoryId", categoryId);

    var subCategoryName = $('#subCategoryName').val();
    formData.append("subCategoryName", subCategoryName);

    if (subCategoryName == "") {
        $("#subCategoryName").focus();
        $.alert({
            title: "Alert!",
            content: "Please enter the subCategoryName",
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
        url: "ajax/vendor-add-sub-category.php",
        type: "POST",
        cache: false,
        processData: false,
        contentType: false,
        data: formData,
        beforeSend: function () {
            $("#mainloader").show();
        },
        success: function (data) {
            const responceData = JSON.parse(data);
            if (responceData["code"] == 200) {
                $.alert({
                    title: "Success!",
                    content: "<strong>Successfully!</strong>.",
                    icon: "fa fa-check-circle",
                    type: "green",
                    buttons: {
                        okay: function () {
                            location.reload();
                        },
                    },
                });
                $("#mainloader").hide();
            }else{
                $.alert({
                    title: "Alert!",
                    content: "Somthing is wrong try again",
                    icon: "fa fa-exclamation-triangle",
                    type: "red",
                    buttons: {
                        okay: {
                            text: "Okay",
                            btnClass: "btn-red",
                        },
                    },
                });
                $("#mainloader").hide();
            }
        },
        error: function (data) {
            console.log(data);
            $("#mainloader").hide();
        },
    });
});
//Add SUb Category - END

//delete SUb Category - START
$('body').on('click', '.btnSubCatDelete', function(){
    var formData = new FormData();

    //CSRF Protection
    var CSRF_TOKEN = $("#CSRF_TOKEN").val();
    formData.append("CSRF_TOKEN", CSRF_TOKEN);
    //CSRF Protection

    var id = $(this).attr("subcat-id");
    formData.append("id", id);

    $.confirm({
        title: "Confirm!",
        content: "Are you sure want to delete ?",
        buttons: {
            confirm: function () {
                $.ajax({
                    url: "ajax/delete-sub-category-controller.php",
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
//delete SUb Category - END