$(document).ready(function () {
  $("#txtCategory").selectize();
  $('#assosiation').dataTable();
});

$(document).on("click", ".categoryasignbtn", function () {
  var formData = new FormData();
  $id = $(this).attr("id");
  formData.append("asid", $id);

  $.ajax({
    url: "ajax/category-asign-filter.php",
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
        $(".test").empty();
        $(".test").html(responceData.category);
        $("#asign_remove").modal("show");
        $("#assID").val($id);
      } else {
        $(".test").empty();
        $(".test").html(responceData.category);
      }
    },
    error: function (data) {
      console.log(data);
      $("#mainloader").hide();
    },
  });

  $("#asign_remove").modal("show");
  $("#assID").val($id);
});

$("body").on("click", ".deletecat", function () {
  var formData = new FormData();

  cat = $(this).attr("id");
  formData.append("catname", cat);
  asid = $("#assID").val();
  formData.append("assid", asid);

  console.log(asid);
  console.log(cat);

  $.ajax({
    url: "ajax/delete-cat-association.php",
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
        content: "Association type removed successfully.",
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

//asign category
$("body").on("click", ".add_asigncat", function () {
  var formData = new FormData();

  asid = $("#assID").val();
  formData.append("assid", asid);
  cat = $("#asign_cat").val();
  formData.append("category", cat);

  console.log(asid);
  console.log(cat);

  if (cat == "") {
    $("#asign_cat").focus();
    $.alert({
      title: "Alert!",
      content: "Please Select The Category",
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
    url: "ajax/assign-cat-association.php",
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
        content: "Association type assigned successfully",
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
//asign category

//Initialation
$(document).ready(function () {
  $("#overlay-Loader").show();
  $("#assosiation").DataTable();

  $("#associationname").selectize({
    maxItems: null,
  });

  $("#associationname").selectize();

  $(".countrySelector").countrySelect({
    defaultCountry: "ph",
    onlyCountries: ["ph"],
    responsiveDropdown: true,
  });

  var input = document.querySelector(".teleSelector");
  window.intlTelInput(input, {
    formatOnDisplay: true,
    defaultCountry: "ph",
    onlyCountries: ["ph"],
    separateDialCode: true,
    utilsScript: "source/telephone-select/js/utils.js",
  });

  $("#txtCity").selectize();
  $("#txtCountry").trigger("change");
  $("#overlay-Loader").hide();
});
//Initialation

//CHANGE COUNTRY - START
$("body").on("change", "#txtCountry", function () {
  $("#txtCity")[0].selectize.destroy();

  var formData = new FormData();
  const countryData = $("#txtCountry").countrySelect("getSelectedCountryData");
  var country = countryData.name;
  var countryCode = countryData.iso2;
  formData.append("country", country);

  var contactInput = document.querySelector("#txtPhone");
  const contactData = window.intlTelInputGlobals.getInstance(contactInput);
  contactData.setCountry(countryCode);

  $.ajax({
    url: "ajax/get-city-by-country.php",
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
      const responceData = JSON.parse(data);
      $("#txtCity").html(responceData.cityOption);
      $("#txtCity").selectize();
    },
    error: function (data) {
      console.log(data);
      $("#mainloader").hide();

      ajaxError(data);
    },
  });
});
//CHANGE COUNTRY - START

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

$("body").on("click", "#adminbtn", function () {
  var formData = new FormData();
  //CSRF Protection
  var CSRF_TOKEN = $("#CSRF_TOKEN").val();
  formData.append("CSRF_TOKEN", CSRF_TOKEN);
  //CSRF Protection

  var txtFirstName = $("#txtFirstName").val();
  formData.append("txtFirstName", txtFirstName);

  var txtLastName = $("#txtLastName").val();
  formData.append("txtLastName", txtLastName);

  var txtEmail = $("#txtEmail").val();
  formData.append("txtEmail", txtEmail);

  var txtPhone = $("#txtPhone").val();
  formData.append("txtPhone", txtPhone);

  var txtCountry = $("#txtCountry").val();
  formData.append("txtCountry", txtCountry);

  var txtCity = $("#txtCity").val();
  formData.append("txtCity", txtCity);

  var txtPostCode = $("#txtPostCode").val();
  formData.append("txtPostCode", txtPostCode);

  var txtAddress = $("#txtAddress").val();
  formData.append("txtAddress", txtAddress);

  var associationname = $(".associationname").val();
  newassociation = associationname.replace(/#/g, " ");
  formData.append("associationname", newassociation);

  // VALIDATION - START
  if (txtFirstName == "") {
    $("#txtFirstName").focus();
    $.alert({
      title: "Alert!",
      content: "Please enter the first Name",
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

  if (txtLastName == "") {
    $("#txtLastName").focus();
    $.alert({
      title: "Alert!",
      content: "Please enter the last Name",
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

  if (txtEmail == "") {
    $("#txtEmail").focus();
    $.alert({
      title: "Alert!",
      content: "Please enter the email address",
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



  if (txtCountry == "") {
    $("#txtCountry").focus();
    $.alert({
      title: "Alert!",
      content: "Please select the country",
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




  if (associationname == "") {
    $("#associationname").focus();
    $.alert({
      title: "Alert!",
      content: "Please enter the association Name",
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
    url: "ajax/manage-association.php",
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
          content: "Association created successfully.",
          icon: "fa fa-check-circle",
          type: "green",
          buttons: {
            okay: function () {
              location.reload();
            },
          },
        });
      } else if (responceData["code"] == 404) {
        $.alert({
          title: "Alert!",
          content: "Email already exists try again!",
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
    },
  });
});

$("body").on("click", "#addchapter", function () {
  var formData = new FormData();

  //CSRF Protection
  var CSRF_TOKEN = $("#CSRF_TOKEN").val();
  formData.append("CSRF_TOKEN", CSRF_TOKEN);
  //CSRF Protection

  var txtCountry = $("#txtCountry").val();
  newtxtCountry = txtCountry.replace(/#/g, " ");
  formData.append("txtCountry", newtxtCountry);

  var catname = $("#catnamecheck").val();
  newcatname = catname.replace(/#/g, " ");
  formData.append("catname", newcatname);

  var associationname = $("#associationname").val();
  newassociation = associationname.replace(/#/g, " ");
  formData.append("associationname", newassociation);

  var address = $("#address").val();
  newaddress = address.replace(/#/g, " ");
  formData.append("address", newaddress);

  var email = $("#email").val();
  newemail = email.replace(/#/g, " ");
  formData.append("email", newemail);

  var personname = $("#personname").val();
  newpersonname = personname.replace(/#/g, " ");
  formData.append("personname", newpersonname);

  // var contactphonenumber = $("#contactphonenumber").val();
  // newcontactphonenumber = contactphonenumber.replace(/#/g, ' ');
  // formData.append("contactphonenumber", newcontactphonenumber);

  var contactInput = document.querySelector("#contactphonenumber");
  const contactData = window.intlTelInputGlobals.getInstance(contactInput);
  var contactNo = contactData.getNumber();
  formData.append("contactphonenumber", contactNo);

  var chaptername = $("#chaptername").val();
  newchaptername = chaptername.replace(/#/g, " ");
  formData.append("chaptername", newchaptername);

  // console.log(txtCountry);
  // console.log(catname);
  // console.log(associationname);
  // console.log(address);
  // console.log(email);
  // console.log(personname);

  if (catname == "") {
    $("#catname").focus();
    $.alert({
      title: "Alert!",
      content: "Please select the category",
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

  if (associationname == "") {
    $("#associationname").focus();
    $.alert({
      title: "Alert!",
      content: "Please enter the association Name",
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
    url: "ajax/create-chapter-association.php",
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

$("body").on("change", "#catnamecheck", function () {
  var formData = new FormData();

  var catname = $("#catnamecheck").val();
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
        $("#associationname").html(responceData.category);
        $("#associationname")[0].selectize.destroy();
        $("#associationname").selectize();
      }
    },
    error: function (data) {
      console.log(data);
      $("#mainloader").hide();
    },
  });
});

//user reset password
$("body").on("click", "#userresetpassword", function () {
  var formData = new FormData();

  var currentpassword = $("#currentpassword").val();
  formData.append("currentpassword", currentpassword);

  var newpassword = $("#newpassword").val();
  formData.append("newpassword", newpassword);

  var retypepassword = $("#retypepassword").val();
  formData.append("retypepassword", retypepassword);

  var accountemail = $("#accountemail").val();
  formData.append("accountemail", accountemail);

  if (currentpassword == "") {
    $("#currentpassword").focus();
    $.alert({
      title: "Alert!",
      content: "Please Enter The Current Password",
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

  if (newpassword == "") {
    $("#newpassword").focus();
    $.alert({
      title: "Alert!",
      content: "Please Enter The New Password",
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

  if (retypepassword == "") {
    $("#retypepassword").focus();
    $.alert({
      title: "Alert!",
      content: "Please Enter The Re-Type Password",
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

  if (retypepassword != newpassword) {
    $.alert({
      title: "Alert!",
      content: "Password Not Match Try Again!",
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
    url: "ajax/resetpassword-user-controller.php",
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
        $.alert({
          title: "Success!",
          content: "Reset<strong>Successfully!</strong>.",
          icon: "fa fa-check-circle",
          type: "green",
          buttons: {
            okay: function () {
              location.reload();
            },
          },
        });
      } else if (responceData["code"] == 400) {
        $.alert({
          title: "Alert!",
          content: "Current Password Wrong Try Again!",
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
    },
    error: function (data) {
      console.log(data);
      $("#mainloader").hide();
    },
  });
});
//user reset password

$("body").on("change", "#txtCountry", function () {
  var formData = new FormData();

  var catname = $("#catnamecheck").val();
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
        $("#associationname").html(responceData.category);
        $("#associationname").selectize();
        $("#associationname")[0].selectize.destroy();
      }
    },
    error: function (data) {
      console.log(data);
      $("#mainloader").hide();
    },
  });
});

delete $("body").on("click", ".deleteassociate", function () {
  var formData = new FormData();

  //CSRF Protection
  var CSRF_TOKEN = $("#CSRF_TOKEN").val();
  formData.append("CSRF_TOKEN", CSRF_TOKEN);
  //CSRF Protection

  var id = $(this).attr("id");
  formData.append("id", id);

  $.confirm({
    title: "Confirm!",
    content: "Are you sure want to delete ?",
    buttons: {
      confirm: function () {
        $.ajax({
          url: "ajax/associate-delete.php",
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
      cancel: function () {},
    },
  });
});

$("body").on("click", ".deletechapter", function () {
  var formData = new FormData();

  //CSRF Protection
  var CSRF_TOKEN = $("#CSRF_TOKEN").val();
  formData.append("CSRF_TOKEN", CSRF_TOKEN);
  //CSRF Protection

  var id = $(this).attr("id");
  formData.append("id", id);

  var email = $(this).attr("email");
  formData.append("email", email);

  $.confirm({
    title: "Confirm!",
    content: "Are you sure want to delete ?",
    buttons: {
      confirm: function () {
        $.ajax({
          url: "ajax/chapter-delete-controller.php",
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
      cancel: function () {},
    },
  });
});

delete $("body").on("click", ".deleteassociation", function () {
  var formData = new FormData();

  //CSRF Protection
  var CSRF_TOKEN = $("#CSRF_TOKEN").val();
  formData.append("CSRF_TOKEN", CSRF_TOKEN);
  //CSRF Protection

  var id = $(this).attr("id");
  formData.append("id", id);

  var contry = $(this).attr("contry");
  formData.append("contry", contry);

  console.log(contry);

  $.confirm({
    title: "Confirm!",
    content: "Are you sure want to delete ?",
    buttons: {
      confirm: function () {
        $.ajax({
          url: "ajax/associate-delete.php",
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
                  window.location.href = "index.php?page=manage-association";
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
      cancel: function () {},
    },
  });
});

//update

$("body").on("click", ".updatebtn", function () {
  var formData = new FormData();

  //CSRF Protection
  var CSRF_TOKEN = $("#CSRF_TOKEN").val();
  formData.append("CSRF_TOKEN", CSRF_TOKEN);
  //CSRF Protection

  var txtFirstName = $("#txtFirstName").val();
  formData.append("txtFirstName", txtFirstName);

  var txtLastName = $("#txtLastName").val();
  formData.append("txtLastName", txtLastName);

  var txtEmail = $("#txtEmail").val();
  formData.append("txtEmail", txtEmail);

  var txtPhone = $("#txtPhone").val();
  formData.append("txtPhone", txtPhone);

  var txtCountry = $("#txtCountry").val();
  formData.append("txtCountry", txtCountry);

  var txtCity = $("#txtCity").val();
  formData.append("txtCity", txtCity);

  var txtPostCode = $("#txtPostCode").val();
  formData.append("txtPostCode", txtPostCode);

  var txtAddress = $("#txtAddress").val();
  formData.append("txtAddress", txtAddress);

  var associationname = $(".associationname").val();
  newassociation = associationname.replace(/#/g, " ");
  formData.append("associationname", newassociation);

  var id = $(this).attr("id");
  formData.append("id", id);

  // VALIDATION - START
  if (txtFirstName == "") {
    $("#txtFirstName").focus();
    $.alert({
      title: "Alert!",
      content: "Please enter the first Name",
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

  if (txtLastName == "") {
    $("#txtLastName").focus();
    $.alert({
      title: "Alert!",
      content: "Please enter the last Name",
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

  if (txtEmail == "") {
    $("#txtEmail").focus();
    $.alert({
      title: "Alert!",
      content: "Please enter the email address",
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

  if (txtPhone == "") {
    $("#txtPhone").focus();
    $.alert({
      title: "Alert!",
      content: "Please enter the phone number",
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

  if (txtCountry == "") {
    $("#txtCountry").focus();
    $.alert({
      title: "Alert!",
      content: "Please select the country",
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

  if (txtCity == "") {
    $("#txtCity").focus();
    $.alert({
      title: "Alert!",
      content: "Please select the city",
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

  if (txtPostCode == "") {
    $("#txtPostCode").focus();
    $.alert({
      title: "Alert!",
      content: "Please enter your post code",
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

  if (txtAddress == "") {
    $("#txtAddress").focus();
    $.alert({
      title: "Alert!",
      content: "Please enter your address",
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

  if (associationname == "") {
    $("#associationname").focus();
    $.alert({
      title: "Alert!",
      content: "Please enter the association Name",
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
    url: "ajax/association-edit.php",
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
          content: "Association Updated Successfully.",
          icon: "fa fa-check-circle",
          type: "green",
          buttons: {
            okay: function () {
              window.location.href = "index.php?page=manage-association";
            },
          },
        });
      } else {
        $.alert({
          title: "Alert!",
          content: "Email address already exists try again",
          icon: "fa fa-exclamation-triangle",
          type: "red",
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

$("body").on("click", "#updatechapter", function () {
  var formData = new FormData();

  //CSRF Protection
  var CSRF_TOKEN = $("#CSRF_TOKEN").val();
  formData.append("CSRF_TOKEN", CSRF_TOKEN);
  //CSRF Protection

  var txtCountry = $("#updatetxtCountry").val();
  newtxtCountry = txtCountry.replace(/#/g, " ");
  formData.append("txtCountry", newtxtCountry);

  var catname = $("#updatecatnamecheck").val();
  newcatname = catname.replace(/#/g, " ");
  formData.append("catname", newcatname);

  var associationname = $("#updateassociationname").val();
  newassociation = associationname.replace(/#/g, " ");
  formData.append("associationname", newassociation);

  var address = $("#updateaddress").val();
  newaddress = address.replace(/#/g, " ");
  formData.append("address", newaddress);

  var email = $("#updateemail").val();
  newemail = email.replace(/#/g, " ");
  formData.append("email", newemail);

  var personname = $("#updatepersonname").val();
  newpersonname = personname.replace(/#/g, " ");
  formData.append("personname", newpersonname);

  var contactInput = document.querySelector("#updatecontactphonenumber");
  const contactData = window.intlTelInputGlobals.getInstance(contactInput);
  var contactNo = contactData.getNumber();
  formData.append("contactphonenumber", contactNo);

  var chaptername = $("#updatechaptername").val();
  newchaptername = chaptername.replace(/#/g, " ");
  formData.append("chaptername", newchaptername);

  var chapterid = $("#chapterid").val();
  newchapterid = chapterid.replace(/#/g, " ");
  formData.append("chapterid", newchapterid);

  if (catname == "") {
    $("#catname").focus();
    $.alert({
      title: "Alert!",
      content: "Please select the category",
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

  if (associationname == "") {
    $("#associationname").focus();
    $.alert({
      title: "Alert!",
      content: "Please enter the association Name",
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

  if (chaptername == "") {
    $("#chaptername").focus();
    $.alert({
      title: "Alert!",
      content: "Please enter the chapter Name",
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
    url: "ajax/update-chapter-association.php",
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
        content: "Chapter Updated Successfully.",
        icon: "fa fa-check-circle",
        type: "green",
        buttons: {
          okay: function () {
            window.location.href = "index.php?page=manage-association";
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

//Edit view model
$(document).ready(function () {
  $(document).on("click", ".resetview", function () {
    $accountemail = $(this).attr("accountemail");

    $("#resetpasswordmodal").modal("show");
    $("#accountemail").val($accountemail);
  });
});

//SOCIETY

$("body").on("click", ".deleteSociety", function () {
  var formData = new FormData();

  //CSRF Protection
  var CSRF_TOKEN = $("#CSRF_TOKEN").val();
  formData.append("CSRF_TOKEN", CSRF_TOKEN);
  //CSRF Protection

  var id = $(this).attr("id");
  formData.append("id", id);

  var email = $(this).attr("email");
  formData.append("email", email);

  $.confirm({
    title: "Confirm!",
    content: "Are you sure want to delete ?",
    buttons: {
      confirm: function () {
        $.ajax({
          url: "ajax/society-delete-controller.php",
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
      cancel: function () {},
    },
  });
});
