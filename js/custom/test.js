jQuery(document).ready(function ($) {

    var canvas = document.getElementById("signature");
    var signaturePad = new SignaturePad(canvas);

    $('#clear-signature').on('click', function () {
        // signaturePad.clear();
        location.reload();
    });

});

// 1.
const canvas = document.getElementById("signature");
const ctx = canvas.getContext("2d");

$(document).ready(function() {
    // 2.
    const reader = new FileReader();
    const img = new Image();
    // Load background image
    const backgroundImage = new Image();
    backgroundImage.crossOrigin = "Anonymous";
    backgroundImage.src = "../images/login-bg.jpg"; // Replace with your background image URL

    // Wait for the image to load
    backgroundImage.onload = function () {
        // Draw the background image on the canvas
        ctx.drawImage(backgroundImage, 0, 0, canvas.width, canvas.height);
    };

})
// 5.
$('body').on('click', '#tttt', function(){
    var formData = new FormData();
    const image = canvas.toDataURL();
    formData.append('image', image);
    const link = document.createElement("a");
    link.href = image;
    link.download = "image.jpeg";
    link.click();

    $.ajax({
        url: "ajax/save-signature.php",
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
                content: "Save <strong>Successfull!</strong>.",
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




