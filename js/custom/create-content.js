
// Initialize Cropper variables
var cropper;
var base64dataUpdate;
var image = document.getElementById("imgCropableUpdate");
var $modal = $("#cropImageModalUpdate");

// Handle file upload and show cropping modal
$("#fileupload").change(function (event) {
  var files = event.target.files;
  var reader = new FileReader();

  reader.onload = function (event) {
    image.src = reader.result;
    base64dataUpdate = ""; // Reset cropped data
    $modal.modal("show");
  };

  reader.readAsDataURL(files[0]);
});

// Initialize and destroy Cropper when the modal is shown or hidden
$modal
  .on("shown.bs.modal", function () {
    cropper = new Cropper(image, {
      aspectRatio: 2,
      viewMode: 3,
    });
  })
  .on("hidden.bs.modal", function () {
    if (cropper) {
      cropper.destroy();
      cropper = null;
    }
  });

// Handle image cropping and update base64dataUpdate
$("#btnImageCropUpdate").click(function () {
  if (cropper) {
    var canvas = cropper.getCroppedCanvas({
      width: 400,
      height: 400,
    });

    canvas.toBlob(function (blob) {
      var reader = new FileReader();
      reader.onloadend = function () {
        base64dataUpdate = reader.result; // Save cropped image as Base64
        $modal.modal("hide");
      };
      reader.readAsDataURL(blob);
    });
  }
});

// Handle form submission when Add Content button is clicked
$("body").on("click", "#addContent", function () {
  // Validate if image has been cropped


  // Prepare form data
  var formData = new FormData();
  formData.append("CSRF_TOKEN", $("#CSRF_TOKEN").val());
  formData.append("bloggerhead", $("#bloggerhead").val());
  formData.append("contents", $("#bloggerbody").summernote("code"));
  formData.append("fileupload", base64dataUpdate);

  // Add checkbox values to formData
  const testarray = [
    $("#association").prop("checked") ? $("#association").val() : null,
    $("#doctor").prop("checked") ? $("#doctor").val() : null,
    $("#chapters").prop("checked") ? $("#chapters").val() : null,
    $("#patient").prop("checked") ? $("#patient").val() : null,
    $("#vendors").prop("checked") ? $("#vendors").val() : null,
    $("#directory").prop("checked") ? $("#directory").val() : null,
  ].filter(Boolean);

  const catArray = [
    $("#updates").prop("checked") ? $("#updates").val() : null,
    $("#articles").prop("checked") ? $("#articles").val() : null,
    $("#sponsoredArticles").prop("checked") ? $("#sponsoredArticles").val() : null,
  ].filter(Boolean);

  formData.append("Category", JSON.stringify(testarray));
  formData.append("userCategory", JSON.stringify(catArray));

  // Validation
  if (!$("#bloggerhead").val()) {
    $("#bloggerhead").focus();
    $.alert({
      title: "Alert!",
      content: "Please enter the article title.",
      icon: "fa fa-exclamation-triangle",
      type: "red",
    });
    return false;
  }



  if (testarray.length === 0) {
    $.alert({
      title: "Alert!",
      content: "Please select at least one recipient.",
      icon: "fa fa-exclamation-triangle",
      type: "red",
    });
    return false;
  }

  if (catArray.length === 0) {
    $.alert({
      title: "Alert!",
      content: "Please select at least one category.",
      icon: "fa fa-exclamation-triangle",
      type: "red",
    });
    return false;
  }
  if (!base64dataUpdate) {
    $.alert({
      title: "Alert!",
      content: "Please crop and save the banner image.",
      icon: "fa fa-exclamation-triangle",
      type: "red",
      buttons: {
        okay: { text: "Okay", btnClass: "btn-red" },
      },
    });
    return false;
  }
  if (
    !$("#bloggerbody").summernote("code") ||
    $("#bloggerbody").summernote("code") === "<p><br></p>"
  ) {
    $("#bloggerbody").focus();
    $.alert({
      title: "Alert!",
      content: "Please enter the body content.",
      icon: "fa fa-exclamation-triangle",
      type: "red",
    });
    return false;
  }

  // Submit data using AJAX
  $.ajax({
    url: "ajax/add-content-controller.php",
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
        content: "Content created successfully.",
        icon: "fa fa-check-circle",
        type: "green",
        buttons: {
          okay: function () {
            location.reload();
          },
        },
      });
    },
    error: function (error) {
      console.error(error);
      $("#mainloader").hide();
      $.alert({
        title: "Error!",
        content: "An error occurred while submitting the content.",
        icon: "fa fa-exclamation-triangle",
        type: "red",
      });
    },
  });
});



$("#checkall").change(function () {
  if ($(this).prop("checked")) {
    $("#association").prop("checked", true);
    $("#doctor").prop("checked", true);
    $("#patient").prop("checked", true);
    $("#vendors").prop("checked", true);
    $("#directory").prop("checked", true);
    $("#chapters").prop("checked", true);
  } else {
    $("#association").prop("checked", false);
    $("#doctor").prop("checked", false);
    $("#patient").prop("checked", false);
    $("#vendors").prop("checked", false);
    $("#directory").prop("checked", false);
    $("#chapters").prop("checked", false);
  }
});

$("#checkallCategory").change(function () {
  if ($(this).prop("checked")) {
    $("#updates").prop("checked", true);
    $("#articles").prop("checked", true);
    $("#sponsoredArticles").prop("checked", true);
  } else {
    $("#updates").prop("checked", false);
    $("#articles").prop("checked", false);
    $("#sponsoredArticles").prop("checked", false);
  }
});

$("body").on("click", "#sponsoredArticles", function () {
  if ($("#sponsoredArticles").prop("checked")) {
    var articles = document.getElementById("articles");
    articles.disabled = true;
    var updates = document.getElementById("updates");
    updates.disabled = true;
  } else {
    var articles = document.getElementById("articles");
    articles.disabled = false;
    var updates = document.getElementById("updates");
    updates.disabled = false;
  }
});

$("body").on("click", "#articles", function () {
  if ($("#articles").prop("checked")) {
    var sponsoredArticles = document.getElementById("sponsoredArticles");
    sponsoredArticles.disabled = true;
    var updates = document.getElementById("updates");
    updates.disabled = true;
  } else {
    var sponsoredArticles = document.getElementById("sponsoredArticles");
    sponsoredArticles.disabled = false;
    var updates = document.getElementById("updates");
    updates.disabled = false;
  }
});

$("body").on("click", "#updates", function () {
  if ($("#updates").prop("checked")) {
    var articles = document.getElementById("articles");
    articles.disabled = true;
    var sponsoredArticles = document.getElementById("sponsoredArticles");
    sponsoredArticles.disabled = true;
  }else{
    var articles = document.getElementById("articles");
    articles.disabled = false;
    var sponsoredArticles = document.getElementById("sponsoredArticles");
    sponsoredArticles.disabled = false;
  }
});
