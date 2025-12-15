$(document).ready(function(){
    $('#viewtable').DataTable({
        scrollX: true,
        scrollCollapse: true,

        paging: true,
        fixedColumns: false,
    })
})

let imageInput = document.getElementById('fileupload');
imageInput.addEventListener('change', function () {
    let file = imageInput.files[0];
    let reader = new FileReader();

    reader.addEventListener('load', function () {
        let imageDataUrl = reader.result;
        // Do something with the image data URL (e.g., display it in an image element)


        $("body").on("click", "#addSponsorArticle", function () {
            var formData = new FormData();

            //CSRF Protection
            var CSRF_TOKEN = $("#CSRF_TOKEN").val();
            formData.append("CSRF_TOKEN", CSRF_TOKEN);
            //CSRF Protection

            var bloggerhead = $("#bloggerhead").val();
            formData.append("bloggerhead", bloggerhead);

            var bloggerbody = $("#bloggerbody").summernote("code");
            formData.append("contents", bloggerbody);



            formData.append("fileupload", imageDataUrl);

            console.log(imageDataUrl);
            console.log(bloggerhead);
            console.log(bloggerbody);
            console.log(bloggerbody);

            // checkbox category
            if ($('#checkall').prop('checked')) {
                association = $('#association').val();
                doctor = $('#doctor').val();
                chapters = $('#chapters').val();
                patient = $('#patient').val();
                vendors = $('#vendors').val();
                directory = $('#directory').val();
            } else {
                // association = '';
                // doctor = '';
                // chapters = '';
                // patient = '';
                // vendors = '';
                // directory = '';
            }

            if ($('#association').prop('checked')) {
                association = $('#association').val();
            } else {
                association = null;
            }

            if ($('#doctor').prop('checked')) {
                doctor = $('#doctor').val();
            } else {
                doctor = null;
            }

            if ($('#chapters').prop('checked')) {
                chapters = $('#chapters').val();
            } else {
                chapters = null;
            }

            if ($('#patient').prop('checked')) {
                patient = $('#patient').val();
            } else {
                patient = null;
            }

            if ($('#vendors').prop('checked')) {
                vendors = $('#vendors').val();
            } else {
                vendors = null;
            }

            if ($('#directory').prop('checked')) {
                directory = $('#directory').val();
            } else {
                directory = null;
            }


            const testarray = [association, doctor, chapters, patient, vendors, directory]

            const filteredArr = testarray.filter(item => item !== null);

            var Category = $("#Category").val();
            formData.append("Category", JSON.stringify(filteredArr));

            // checkbox category


            //validaton start here

            // Check if all elements in the array are equal to '0'
            const allElementsAreZero = testarray.every(element => element === '0');

            if (allElementsAreZero) {
                $("#bloggerbody").focus();
                $.alert({
                    title: "Alert!",
                    content: "Please Select Atleaset 1 Category",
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

            if (bloggerbody == "<p><br></p>") {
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
                url: "ajax/sponsor-article-controller.php",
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

    });





    reader.readAsDataURL(file);
});

var $mSelect = $("#Category").selectize({
    placeholder: "Select a Permission",
});


$("#checkall").change(function () {
    if ($(this).prop('checked')) {
        $('input:checkbox').prop('checked', true);

    } else {
        $('input:checkbox').prop('checked', false);
    }
});

