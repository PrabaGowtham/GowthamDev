

function copyToClipboard(text) {
  var dummy = document.createElement("textarea");
  document.body.appendChild(dummy);
  dummy.value = text;
  dummy.select();
  document.execCommand("copy");
  document.body.removeChild(dummy);
  // document.getElementById("msg").innerHTML = "Copied";
  $.alert({
    title: "Success!",
    content: "Copied successfully",
    icon: "fa fa-check-circle",
    type: "green",
    buttons: {
      okay: {
        text: "Okay",
        btnClass: "btn-green",
      },
    },
  });
}

delete
  $("body").on("click", "#deletebtn", function () {
    var formData = new FormData();

    //CSRF Protection
    var CSRF_TOKEN = $("#CSRF_TOKEN").val();
    formData.append("CSRF_TOKEN", CSRF_TOKEN);
    //CSRF Protection

    var image = $(this).attr("image");
    formData.append("image", image);

    $.confirm({
      title: "Confirm!",
      content: "Are you sure want to delete ?",
      buttons: {
        confirm: function () {
          $.ajax({
            url: "ajax/delete-image.php",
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
                content: "Image Deleted Successfully.",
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




// //cropper image
// $(document).ready(function () {
//   var $modal = $('#modal_crop');
//   var crop_image = document.getElementById('sample_image');
//   var cropper;

//   $('#fileupload').change(function (event) {
//     var files = event.target.files;
//     var done = function (url) {
//       crop_image.src = url;
//       $modal.modal('show');
//     };
//     if (files && files.length > 0) {
//       reader = new FileReader();
//       reader.onload = function (event) {
//         done(reader.result);
//       };
//       reader.readAsDataURL(files[0]);
//     }
//   });
//   $modal.on('shown.bs.modal', function () {
//     cropper = new Cropper(crop_image, {
//       aspectRatio: 1,
//       viewMode: 3,
//       preview: '.preview'
//     });
//   }).on('hidden.bs.modal', function () {
//     cropper.destroy();
//     cropper = null;
//   });
//   $('#crop_and_upload').click(function () {
//     canvas = cropper.getCroppedCanvas({
//       width: 400,
//       height: 400,
//     });
//     canvas.toBlob(function (blob) {
//       url = URL.createObjectURL(blob);
//       var reader = new FileReader();
//       reader.readAsDataURL(blob);
//       reader.onloadend = function () {
//         var base64data = reader.result;
//         var formData = new FormData();
//         //CSRF Protection
//         var CSRF_TOKEN = $("#CSRF_TOKEN").val();
//         formData.append("CSRF_TOKEN", CSRF_TOKEN);
//         //CSRF Protection
//         var image = base64data;
//         formData.append("image", image);
//         console.log(image)
//         $modal.modal('hide');


//         $("body").on("click", "#uploadbtn", function () {
//           var formData = new FormData();

//           var option = $("#option").val();
//           formData.append("option", option);

//           var filename = $("#filename").val();
//           formData.append("filename", filename);

//           var description = $("#description").val();
//           formData.append("description", description);

//           var fileupload = $("#fileupload").val();
//           formData.append("fileupload", fileupload);

//           var images = base64data;
//           formData.append("images", images);
//           //validation 

//           if (option == "") {
//             $("#option").focus();
//             $.alert({
//               title: "Alert!",
//               content: "Please select the file type",
//               icon: "fa fa-exclamation-triangle",
//               type: "red",
//               buttons: {
//                 okay: {
//                   text: "Okay",
//                   btnClass: "btn-red",
//                 },
//               },
//             });
//             return false;
//           }

//           if (filename == "") {
//             $("#filename").focus();
//             $.alert({
//               title: "Alert!",
//               content: "Please enter the filename",
//               icon: "fa fa-exclamation-triangle",
//               type: "red",
//               buttons: {
//                 okay: {
//                   text: "Okay",
//                   btnClass: "btn-red",
//                 },
//               },
//             });
//             return false;
//           }

//           if (description == "") {
//             $("#description").focus();
//             $.alert({
//               title: "Alert!",
//               content: "Please enter the description",
//               icon: "fa fa-exclamation-triangle",
//               type: "red",
//               buttons: {
//                 okay: {
//                   text: "Okay",
//                   btnClass: "btn-red",
//                 },
//               },
//             });
//             return false;
//           }

//           $.ajax({
//             url: "ajax/upload-image.php",
//             type: "POST",
//             cache: false,
//             processData: false,
//             contentType: false,
//             data: formData,
//             beforeSend: function () {
//               $("#mainloader").show();
//             },
//             success: function (data) {
//               $("#mainloader").hide();
//               console.log(data);
//               $.alert({
//                 title: "Success!",
//                 content: "Upload <strong>Successfull!</strong>.",
//                 icon: "fa fa-check-circle",
//                 type: "green",
//                 buttons: {
//                   okay: function () {
//                     location.reload();
//                   },
//                 },
//               });
//               return false;
//             },
//             error: function (data) {
//               console.log(data);
//               $("#mainloader").hide();


//             },
//           });
//         });
//       };
//     });
//   });
// });


  //Change img to Crop and Upload
  var cropper;
  var base64dataCategory;
  var image = document.getElementById("catImgCropable");
  var $modal = $("#cropCatImageModal");
  
  $("#txCategoryImage").change(function (event) {
    var files = event.target.files;
  
    var reader = new FileReader();
    reader.onload = function (event) {
      image.src = reader.result;
      $modal.modal("show");
    };
    reader.readAsDataURL(files[0]);
  });
  
  $modal
    .on("shown.bs.modal", function () {
      cropper = new Cropper(image, {
        aspectRatio: 2,
        viewMode: 3,
      });
    })
    .on("hidden.bs.modal", function () {
      cropper.destroy();
      cropper = null;
    });
  
  $("#btnImageCrop").click(function () {
    canvas = cropper.getCroppedCanvas({
      width: 1200,
      height: 1200,
    });
  
    canvas.toBlob(function (blob) {
      var reader = new FileReader();
      reader.readAsDataURL(blob);
      reader.onloadend = function () {
        base64dataCategory = reader.result;
        $modal.modal("hide");

      };
    });
  });
  //Change img to Crop and Upload

$("body").on("click", "#uploadbtn", function () {
  var formData = new FormData();

  var option = $("#option").val();
  formData.append("option", option);

  var filename = $("#filename").val();
  formData.append("filename", filename);

  var description = $("#description").val();
  formData.append("description", description);

  var fileupload = $("#fileupload").val();
  formData.append("fileupload", fileupload);
  let imageInput = document.getElementById("txCategoryImage").files[0];
  formData.append("images", base64dataCategory);
  //validation 

  if (imageInput == undefined) {
    $("#txCategoryImage").focus();
    $.alert({
      title: "Alert!",
      content: "Please select the  Image",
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
  if (option == "") {
    $("#option").focus();
    $.alert({
      title: "Alert!",
      content: "Please select the file type",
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

  if (filename == "") {
    $("#filename").focus();
    $.alert({
      title: "Alert!",
      content: "Please enter the filename",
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

  if (description == "") {
    $("#description").focus();
    $.alert({
      title: "Alert!",
      content: "Please enter the description",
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
    url: "ajax/upload-image.php",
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
        content: "Upload <strong>Successfull!</strong>.",
        icon: "fa fa-check-circle",
        type: "green",
        buttons: {
          okay: function () {
            location.reload();
          },
        },
      });
      return false;
    },
    error: function (data) {
      console.log(data);
      $("#mainloader").hide();


    },
  });
});