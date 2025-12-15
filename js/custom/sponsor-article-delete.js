$(document).ready(function(){
    delete
        $("body").on("click", "#btnDeleteSponsorArticle", function () {
            var formData = new FormData();

            //CSRF Protection
            var CSRF_TOKEN = $("#CSRF_TOKEN").val();
            formData.append("CSRF_TOKEN", CSRF_TOKEN);
            //CSRF Protection

            var id = $(this).attr("data-id");
            formData.append("id", id);

            console.log(id);

            $.confirm({
                title: "Confirm!",
                content: "Are you sure want to delete ?",
                buttons: {
                    confirm: function () {
                        $.ajax({
                            url: "ajax/delete-sponsor-article.php",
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


    //unpin update

    $("body").on("click", ".btnupdateunpin", function () {
        var formData = new FormData();

        //CSRF Protection
        var CSRF_TOKEN = $("#CSRF_TOKEN").val();
        formData.append("CSRF_TOKEN", CSRF_TOKEN);
        //CSRF Protection

        var id = $(this).attr("id");
        formData.append("id", id);

        console.log(id);

        $.ajax({
            url: "ajax/sponsor-article-unpin.php",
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


    //pin update

    $("body").on("click", ".btnupdatepin", function () {
        var formData = new FormData();

        //CSRF Protection
        var CSRF_TOKEN = $("#CSRF_TOKEN").val();
        formData.append("CSRF_TOKEN", CSRF_TOKEN);
        //CSRF Protection


        var id = $(this).attr("id");
        formData.append("id", id);

        var category = $(this).attr("category");
        formData.append("category", JSON.stringify(category));

        var title = $(this).attr("title");
        formData.append("title", title);

        // console.log(category); 
        console.log(id);

        $.ajax({
            url: "ajax/sponsor-article-pin.php",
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
                    content: " <strong>Successfully!</strong>.",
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

})