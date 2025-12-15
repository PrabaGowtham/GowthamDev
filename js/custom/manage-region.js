$(document).ready(function(){
    // $('#txtAssociation').selectize();
    $('#txtCategory').selectize();
        $(".countrySelector").countrySelect({
        defaultCountry: "ph",
        onlyCountries: ["ph"],
        responsiveDropdown: true,
      });

    $('#txtAssociation').selectize();
});

$("body").on("change", "#txtCategory", function () {
    var formData = new FormData();

    var catname = $("#txtCategory").val();
    formData.append("catname", catname);

    var txtCountry = $("#txtCountry").val();
    formData.append("txtCountry", txtCountry);

    console.log(txtCountry);
    console.log(catname);

    $.ajax({
        url: "ajax/chapter-association-controller.php",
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

            if (responceData["code"] == 200) {

                $("#txtAssociation").html(responceData.category);
                $("#txtAssociation").selectize();
                $("#txtAssociation")[0].selectize.destroy();
            }

        },
        error: function (data) {
            console.log(data);
            $("#mainloader").hide();


        },
    });

});


$("body").on("click", "#createRegionBtn", function () {
  var formData = new FormData();
  //CSRF Protection
  var CSRF_TOKEN = $("#CSRF_TOKEN").val();
  formData.append("CSRF_TOKEN", CSRF_TOKEN);
  //CSRF Protection

  var txtCountry = $("#txtCountry").val();
  formData.append("txtCountry", txtCountry);

  var txtAssociation = $("#txtAssociation").val();
  formData.append("txtAssociation", txtAssociation);

  var txtRegion = $("#txtRegion").val();
  formData.append("txtRegion", txtRegion);

  // VALIDATION - START
  if (txtCountry == "") {
    $("#txtCountry").focus();
    $.alert({
      title: "Alert!",
      content: "Please select country",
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

  if (txtAssociation == "") {
    $("#txtAssociation").focus();
    $.alert({
      title: "Alert!",
      content: "Please select the association",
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

  if (txtRegion == "") {
    $("#txtRegion").focus();
    $.alert({
      title: "Alert!",
      content: "Please enter the region name",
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

  // VALIDATION - END

  $.ajax({
    url: "ajax/create-region-controller.php",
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
          content: "Region created successfully.",
          icon: "fa fa-check-circle",
          type: "green",
          buttons: {
            okay: function () {
              location.reload();
            },
          },
        });
      }else {
        $.alert({
          title: "Alert!",
          content: responceData["message"],
          icon: "fa fa-exclamation-triangle",
          type: "red",
          theme: "modern",
          buttons: {
            okay: {
              text: "Okay",
              btnClass: "btn-red",
            },
          },
        });
      }
      $("#mainloader").hide();
    },
    error: function (data) {
      console.log(data);
      $("#mainloader").hide();
    },
  });
});