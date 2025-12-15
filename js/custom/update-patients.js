//Initialation
$(document).ready(function () {
    $(".countrySelector").countrySelect({
      defaultCountry: "sg",
      preferredCountries: ["sg", "id", "ph", "my"],
      responsiveDropdown: true,
    });
  
    var input = document.querySelector(".teleSelector");
    window.intlTelInput(input, {
      formatOnDisplay: true,
      preferredCountries: ["sg", "id", "ph", "my"],
      separateDialCode: true,
      utilsScript: "source/telephone-select/js/utils.js",
    });
  
    $("#txtCity").selectize();
    $('#txtCountry').trigger('change');
    // getCurrentCountry();
  });
  //Initialation
  
  //CHANGE COUNTRY - START
  // $("body").on("change", "#txtCountry", function () {
  //   $("#txtCity")[0].selectize.destroy();
  
  //   var formData = new FormData();
  //   const countryData = $("#txtCountry").countrySelect("getSelectedCountryData");
  //   var country = countryData.name;
  //   var countryCode = countryData.iso2;
  //   formData.append("country", country);

  //   var txtGetCity = $("#txtGetCity").val();
  //   if (txtGetCity!= "") {
  //     formData.append("txtGetCity", txtGetCity);
  //   }else{
  //     formData.append("txtGetCity", "");
  //   }
  
  //   var contactInput = document.querySelector("#txtPhone");
  //   const contactData = window.intlTelInputGlobals.getInstance(contactInput);
  //   contactData.setCountry(countryCode);
  
  //   $.ajax({
  //     url: "ajax/get-city-by-country-patient.php",
  //     type: "POST",
  //     cache: false,
  //     processData: false,
  //     contentType: false,
  //     data: formData,
  //     beforeSend: function () {
  //       $("#mainloader").show();
  //     },
  //     success: function (data) {
  //       $("#mainloader").hide();
  //       const responceData = JSON.parse(data);
  //       $("#txtCity").html(responceData.cityOption);
  //       $("#txtCity").selectize();
  //     },
  //     error: function (data) {
  //       console.log(data);
  //       $("#mainloader").hide();
  
  //       ajaxError(data);
  //     },
  //   });
  // });
  //CHANGE COUNTRY - START


//CHANGE PHONE - START
var contactInput = document.querySelector("#txtPhone");
contactInput.addEventListener("countrychange", function (e) {
  const contactData = window.intlTelInputGlobals.getInstance(contactInput);
  var countryData = contactData.getSelectedCountryData();
  var country = countryData.name;
  console.log("country");
  console.log(country);

  $("#txtCountry").countrySelect("setCountry", country);
  $('#txtCountry').trigger('change');
});
//CHANGE PHONE - START


//SYNC SGLOCATE - START
$("body").on("click", "#btnSyncSglocate", function () {
    var formData = new FormData();
  
    const countryData = $("#txtCountry").countrySelect("getSelectedCountryData");
    var country = countryData.name;
  
    var txtPostCode = $("#txtPostCode").val();
    formData.append("txtPostCode", txtPostCode);
  
    if (country != "Singapore") {
      $.alert({
        title: "Only Available to Singapore!",
        content:
          "We're sorry, but this function is only available to users located in Singapore. If you are located outside of Singapore, you will not be able to access this feature. We apologize for any inconvenience this may cause. Thank you for your understanding.",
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
      return false;
    }
  
    $.ajax({
      url: "ajax/get-sg-locate.php",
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
  
        if (data == "error") {
          $.alert({
            title: "Invalid Postal Code",
            content: "Address Could Not Be Found!",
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
          return false;
        } else {
          $("#txtAddress").val(data);
        }
      },
      error: function (data) {
        console.log(data);
        $("#mainloader").hide();
  
        ajaxError(data);
      },
    });
  });
  //SYNC SGLOCATE - END

  function getCurrentCountry() {
    $.getJSON("https://ipapi.co/json/", function (data) {
      var country = data.country_name;
      $("#txtCountry").countrySelect("setCountry", country);
      $("#txtCountry").trigger("change");
    }).fail(function (error) {
      console.log(error);
      $("#txtCountry").trigger("change");
    });
  }

  $('body').on('click', '.btnUpdateUsers', function(){
    var formData = new FormData();

    //CSRF Protection
    var CSRF_TOKEN = $("#CSRF_TOKEN").val();
    formData.append("CSRF_TOKEN", CSRF_TOKEN);
    //CSRF Protection
  
    var txtFirstName = $("#txtFirstName").val();
    formData.append("txtFirstName", txtFirstName);
  
    var txtLastName = $("#txtLastName").val();
    formData.append("txtLastName", txtLastName);

    
  var contactInput = document.querySelector("#txtPhone");
  const contactData = window.intlTelInputGlobals.getInstance(contactInput);
  var contactNo = contactData.getNumber();
  formData.append("txtPhone", contactNo);

  var txtAddress = $("#txtAddress").val();
  formData.append("txtAddress", txtAddress);

  var patientId = $(this).attr('data-id');
  formData.append("patientId", patientId);

  const countryData = $("#txtCountry").countrySelect("getSelectedCountryData");
  var country = countryData.name;
  formData.append("txtCountry", country);

  var txtCity = $("#txtCity").val();
  formData.append("txtCity", txtCity);

  var txtPostCode = $("#txtPostCode").val();
  formData.append("txtPostCode", txtPostCode);

  if (txtFirstName == "") {
    $("#txtFirstName").focus();
    Toastify({
      text: "Please enter your first name.",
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

  if (txtLastName == "") {
    $("#txtLastName").focus();
    Toastify({
      text: "Please enter your last name.",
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



  if (txtCity == "") {
    $("#txtCity").focus();
    Toastify({
      text: "Please select your City.",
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

  $.ajax({
    url: "ajax/patient-user-update-controller.php",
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

      if (responceData["code"] == 200) {
        $.alert({
          title: "Success!",
          content: "Your patient has been successfully updated.",
          icon: "fa fa-check-circle",
          type: "green",
          theme: "modern",
          buttons: {
            okay: function () {
                location.href='index.php?page=manage-patients'
            },
        },
        });
      } else {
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

      ajaxError(data);
    },
  });

  });

  $("body").on("change", "#txtCountry", function () {
  var formData = new FormData();
  var CSRF_TOKEN = $("#CSRF_TOKEN").val();
  var txtCountry = $("#txtCountry").val();
  var txtcityName = $('#txtcityName').val();

  formData.append("CSRF_TOKEN", CSRF_TOKEN);
  formData.append("txtCountry", txtCountry);
   formData.append("txtcityName", txtcityName);

  $.ajax({
    url: "ajax/get-city-info.php",
    type: "POST",
    data: formData,
    cache: false,
    processData: false,
    contentType: false,
    dataType: "json", // ✅ tell jQuery to parse JSON automatically
    success: function (data) {
      console.log(data);

      var $citySelect = $("#txtCity");

      if (data.code == 200) {
        var locationOptions = data.locationOptions;

        // Check if Selectize is already initialized
        var selectizeInstance = $citySelect[0].selectize;
        if (selectizeInstance) {
          selectizeInstance.destroy(); // ✅ safely destroy previous instance
        }

        if (!locationOptions || locationOptions.trim() === "") {
          $citySelect.html("<option value=''>City not found.</option>");
        } else {
          $citySelect.html(locationOptions);
        }

        // ✅ Reinitialize Selectize cleanly
        $citySelect.selectize();
      } else {
        console.log("Error:", data.message);
      }
    },
    error: function (xhr) {
      console.log("AJAX Error:", xhr.responseText);
    },
  });
});
