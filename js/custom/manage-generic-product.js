$(document).ready(function () {
  var table = $("#manageGenericProduct").DataTable({
    scrollX: true,
    scrollCollapse: true,
    Response: false,
    paging: true,
    fixedColumns: false,
    // order: [[1, "asc"]],
  });
  //Generic Products Add  - START

  $("body").on("click", "#createGenericProduct", function () {
    var formData = new FormData();

    //CSRF Protection
    var CSRF_TOKEN = $("#CSRF_TOKEN").val();
    formData.append("CSRF_TOKEN", CSRF_TOKEN);
    //CSRF Protection

    var txtGenericProductFieldName = $("#txtGenericProductFieldName").val();
    formData.append("txtDefaultFieldName", txtGenericProductFieldName);

    var checkbox = document.getElementById("checkDefault");
    if (checkbox.checked) {
      formData.append("defaultField", "1");
    } else {
      formData.append("defaultField", "0");
    }

    //VALIDATION
    if (txtGenericProductFieldName == "") {
      $("#txtGenericProductFieldName").trigger("click");
      Toastify({
        text: "Please enter field name",
        duration: 5000,
        newWindow: false,
        close: true,
        gravity: "top",
        position: "center",
        stopOnFocus: false,
        style: {
          background: "#fbeb61",
          color: "#2c2c2c",
        },
      }).showToast();
      return false;
    }
    //VALIDATION

    $.ajax({
      url: "ajax/add-generic-products.php",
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
        console.log(responceData);

        $.alert({
          title: "Success!",
          content: "New Generic Product has been successfully added.",
          icon: "fa fa-check-circle",
          type: "green",
          theme: "modern",
          buttons: {
            okay: {
              text: "Okay",
              btnClass: "btn-green",
              action: function () {
                $("#mainloader").show();
                location.reload();
              },
            },
          },
        });

        $("#mainloader").hide();
      },
      error: function (data) {
        console.log(data);
        $("#mainloader").hide();

        ajaxError(data);
      },
    });
  });
});
//Generic Products Add  - END

//DELETE Generic Products - START
$("body").on("click", ".btnDeleteGenericProduct", function () {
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
          url: "ajax/dignostic-default-field-delete.php",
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
              content: "Generic Product is deleted successfully.",
              icon: "fa fa-check-circle",
              theme: "modern",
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
            $("#overlay-Loader").hide();
          },
        });
      },
      cancel: function () {},
    },
  });
});
//DELETE Generic Products  - END

function generateRandomCode(length) {
  const charset = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
  let randomCode = "";
  for (let i = 0; i < length; i++) {
    const randomIndex = Math.floor(Math.random() * charset.length);
    randomCode += charset[randomIndex];
  }
  return randomCode;
}
