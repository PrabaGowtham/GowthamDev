//UPDATE ARTICLE -START


$("body").on("click", "#updateSponsorArticle", function () {
    var formData = new FormData();

    //CSRF Protection
    var CSRF_TOKEN = $("#CSRF_TOKEN").val();
    formData.append("CSRF_TOKEN", CSRF_TOKEN);
    //CSRF Protection

    var bloggerhead = $("#bloggerhead").val();
    formData.append("bloggerhead", bloggerhead);

    var bloggerbody = $("#bloggerbody").summernote("code");
    formData.append("contents", bloggerbody);

    var id = $(this).attr("sponsorId");
    formData.append("id", id);

    console.log(bloggerhead);
    console.log(bloggerbody);
    console.log(Category);
    console.log(id);

    // checkbox category
    if ($('#checkall').prop('checked')) {
        association = $('#association').val();
        doctor = $('#doctor').val();
        chapters = $('#chapters').val();
        patient = $('#patient').val();
        vendors = $('#vendors').val();
        directory = $('#directory').val();
    } else {
        association = '0';
        doctor = '0';
        chapters = '0';
        patient = '0';
        vendors = '0';
        directory = '0';
    }

    if ($('#association').prop('checked')) {
        association = $('#association').val();
    } else {
        association = '0';
    }

    if ($('#doctor').prop('checked')) {
        doctor = $('#doctor').val();
    } else {
        doctor = '0';
    }

    if ($('#chapters').prop('checked')) {
        chapters = $('#chapters').val();
    } else {
        chapters = '0';
    }

    if ($('#patient').prop('checked')) {
        patient = $('#patient').val();
    } else {
        patient = '0';
    }

    if ($('#vendors').prop('checked')) {
        vendors = $('#vendors').val();
    } else {
        vendors = '0';
    }

    if ($('#directory').prop('checked')) {
        directory = $('#directory').val();
    } else {
        directory = '0';
    }

    testarray = [association, doctor, chapters, patient, vendors, directory]

    console.log(testarray)

    var Category = $("#Category").val();
    formData.append("Category", JSON.stringify(testarray));

    // checkbox category

    //validaton start here

    // Check if all elements in the array are equal to '0'
    const allElementsAreZero = testarray.every(element => element === '0');

    if (allElementsAreZero) {
        $("#checkall").focus();
        $.alert({
            title: "Alert!",
            content: "Please select atleaset 1 category",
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

    if (bloggerhead == "") {
        $("#bloggerhead").focus();
        $.alert({
            title: "Alert!",
            content: "Please enter the Article Title",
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

    if (Category == "") {
        $("#Category").focus();
        $.alert({
            title: "Alert!",
            content: "Please enter the Category",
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



    if (bloggerbody == "<p></p>") {
        $("#bloggerbody").focus();
        $.alert({
            title: "Alert!",
            content: "Please enter the Body",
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

    if (bloggerbody == "") {
        $("#bloggerbody").focus();
        $.alert({
            title: "Alert!",
            content: "Please enter the Body",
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

    if (bloggerbody == "<br>") {
        $("#bloggerbody").focus();
        $.alert({
            title: "Alert!",
            content: "Please enter the Body",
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
        url: "ajax/update-sponsor-article-controller.php",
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
                content: "Updated Successfully.",
                icon: "fa fa-check-circle",
                type: "green",
                buttons: {
                    okay: function () {
                        location.href='index.php?page=sponsor-article'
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









$("#checkall").change(function () {
    if ($(this).prop('checked')) {
        $('input:checkbox').prop('checked', true);

    } else {
        $('input:checkbox').prop('checked', false);
    }
});
//UPDATE ARTICLE -END




$("body").on("click", ".reuploadimage", function () {
    var formData = new FormData();

    //CSRF Protection
    var CSRF_TOKEN = $("#CSRF_TOKEN").val();
    formData.append("CSRF_TOKEN", CSRF_TOKEN);
    //CSRF Protection

    var fileupload = $("#fileupload").val();
    //validaton start here

    if (fileupload == "") {
        $("#fileupload").focus();
        $.alert({
            title: "Alert!",
            content: "Please select the Banner Image",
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


});


let imageInput = document.getElementById('fileupload');
imageInput.addEventListener('change', function () {
    let file = imageInput.files[0];
    let reader = new FileReader();

    reader.addEventListener('load', function () {
        let imageDataUrl = reader.result;
        // Do something with the image data URL (e.g., display it in an image element)


        $("body").on("click", ".reuploadimage", function () {
            var formData = new FormData();

            //CSRF Protection
            var CSRF_TOKEN = $("#CSRF_TOKEN").val();
            formData.append("CSRF_TOKEN", CSRF_TOKEN);
            //CSRF Protection

            formData.append("fileupload", imageDataUrl);
            var id = $(this).attr("id");
            formData.append("id", id);
            console.log(imageDataUrl);
            console.log(id);
            var fileupload = $("#fileupload").val();

            //validaton start here

            if (fileupload == "") {
                $("#fileupload").focus();
                $.alert({
                    title: "Alert!",
                    content: "Please select the Banner Image",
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
                url: "ajax/change-sponsor-article-banner.php",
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
                        content: "Banner Changed successfully.",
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

    });





    reader.readAsDataURL(file);
});
