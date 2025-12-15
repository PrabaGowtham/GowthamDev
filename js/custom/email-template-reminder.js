//Initialation
$(document).ready(function () {
  $("#tblEmailTemp").DataTable();
  $('#txt90DaysAlert').selectize();
  $('#txt60DaysAlert').selectize();
  $('#txt30DaysAlert').selectize();
  $("#txt90DaysEmailBody").summernote({
    toolbar: [
      ["style", ["bold", "italic", "underline", "clear"]],
      ["font", ["strikethrough", "superscript", "subscript"]],
      ["insert", ["fontname"]],
      ["fontsize", ["fontsize"]],
      ["color", ["color"]],
      ["para", ["ul", "ol", "paragraph"]],
      ["height", ["height"]],
      ["insert", ["link"]],
      ["view", ["codeview", "fullscreen"]],
    ],
    callbacks: {
      onImageUpload: function (files) {
        uploadDescriptionImage(files[0]);
      },
    },
    placeholder: "Description",
    tabsize: 2,
    height: 200,
    disableResizeImage: true,
    fullscreen: true,
  });
  $("#txt60DaysEmailBody").summernote({
    toolbar: [
      ["style", ["bold", "italic", "underline", "clear"]],
      ["font", ["strikethrough", "superscript", "subscript"]],
      ["insert", ["fontname"]],
      ["fontsize", ["fontsize"]],
      ["color", ["color"]],
      ["para", ["ul", "ol", "paragraph"]],
      ["height", ["height"]],
      ["insert", ["link"]],
      ["view", ["codeview", "fullscreen"]],
    ],
    callbacks: {
      onImageUpload: function (files) {
        uploadDescriptionImage(files[0]);
      },
    },
    placeholder: "Description",
    tabsize: 2,
    height: 200,
    disableResizeImage: true,
    fullscreen: true,
  });
  $("#txt30DaysEmailBody").summernote({
    toolbar: [
      ["style", ["bold", "italic", "underline", "clear"]],
      ["font", ["strikethrough", "superscript", "subscript"]],
      ["insert", ["fontname"]],
      ["fontsize", ["fontsize"]],
      ["color", ["color"]],
      ["para", ["ul", "ol", "paragraph"]],
      ["height", ["height"]],
      ["insert", ["link"]],
      ["view", ["codeview", "fullscreen"]],
    ],
    callbacks: {
      onImageUpload: function (files) {
        uploadDescriptionImage(files[0]);
      },
    },
    placeholder: "Description",
    tabsize: 2,
    height: 200,
    disableResizeImage: true,
    fullscreen: true,
  });
  $("#txt1DaysEmailBody").summernote({
    toolbar: [
      ["style", ["bold", "italic", "underline", "clear"]],
      ["font", ["strikethrough", "superscript", "subscript"]],
      ["insert", ["fontname"]],
      ["fontsize", ["fontsize"]],
      ["color", ["color"]],
      ["para", ["ul", "ol", "paragraph"]],
      ["height", ["height"]],
      ["insert", ["link"]],
      ["view", ["codeview", "fullscreen"]],
    ],
    callbacks: {
      onImageUpload: function (files) {
        uploadDescriptionImage(files[0]);
      },
    },
    placeholder: "Description",
    tabsize: 2,
    height: 200,
    disableResizeImage: true,
    fullscreen: true,
  });
});
//Initialation

//90 DAYS REMINDER - START
$("body").on("click", "#btnSave90DaysEmailTemplate", function () {
  var formData = new FormData();

  //CSRF Protection
  var CSRF_TOKEN = $("#CSRF_TOKEN").val();
  formData.append("CSRF_TOKEN", CSRF_TOKEN);
  //CSRF Protection

  var txt90DaysSubject = $("#txt90DaysSubject").val();
  formData.append("txt90DaysSubject", txt90DaysSubject);

  var txt90DaysAlert = $("#txt90DaysAlert").val();
  formData.append("txt90DaysAlert", txt90DaysAlert);

  var txt90DaysDefaultNote = $("#txt90DaysDefaultNote").val();
  formData.append("txt90DaysDefaultNote", txt90DaysDefaultNote);

  var txt90DaysEmailBody = $("#txt90DaysEmailBody").summernote("code");
  formData.append("txt90DaysEmailBody", txt90DaysEmailBody);

  if (txt90DaysSubject == "") {
    $("#txt90DaysSubject").focus();
    $.alert({
      title: "Alert!",
      content: "Please enter the subject",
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

  if (txt90DaysEmailBody == "") {
    $("#txt90DaysEmailBody").focus();
    $.alert({
      title: "Alert!",
      content: "Please enter the email body",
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
    url: "ajax/90days-email-template.php",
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
//90 DAYS REMINDER - END

//60 DAYS REMINDER - START
$("body").on("click", "#btnSave60DaysEmailTemplate", function () {
    var formData = new FormData();
  
    //CSRF Protection
    var CSRF_TOKEN = $("#CSRF_TOKEN").val();
    formData.append("CSRF_TOKEN", CSRF_TOKEN);
    //CSRF Protection
  
    var txt60DaysSubject = $("#txt60DaysSubject").val();
    formData.append("txt60DaysSubject", txt60DaysSubject);

    var txt60DaysAlert = $("#txt60DaysAlert").val();
    formData.append("txt60DaysAlert", txt60DaysAlert);

    var txt60DaysDefaultNote = $("#txt60DaysDefaultNote").val();
    formData.append("txt60DaysDefaultNote", txt60DaysDefaultNote);
  
    var txt60DaysEmailBody = $("#txt60DaysEmailBody").summernote("code");
    formData.append("txt60DaysEmailBody", txt60DaysEmailBody);
  
    if (txt60DaysSubject == "") {
      $("#txt60DaysSubject").focus();
      $.alert({
        title: "Alert!",
        content: "Please enter the subject",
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
  
    if (txt60DaysEmailBody == "") {
      $("#txt60DaysEmailBody").focus();
      $.alert({
        title: "Alert!",
        content: "Please enter the email body",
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
      url: "ajax/60days-email-template.php",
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
  //60 DAYS REMINDER - END

  //30 DAYS REMINDER - START
$("body").on("click", "#btnSave30DaysEmailTemplate", function () {
    var formData = new FormData();
  
    //CSRF Protection
    var CSRF_TOKEN = $("#CSRF_TOKEN").val();
    formData.append("CSRF_TOKEN", CSRF_TOKEN);
    //CSRF Protection
  
    var txt30DaysSubject = $("#txt30DaysSubject").val();
    formData.append("txt30DaysSubject", txt30DaysSubject);

    var txt30DaysAlert = $("#txt30DaysAlert").val();
    formData.append("txt30DaysAlert", txt30DaysAlert);

    var txt30DaysDefaultNote = $("#txt30DaysDefaultNote").val();
    formData.append("txt30DaysDefaultNote", txt30DaysDefaultNote);
  
    var txt30DaysEmailBody = $("#txt30DaysEmailBody").summernote("code");
    formData.append("txt30DaysEmailBody", txt30DaysEmailBody);
  
    if (txt30DaysSubject == "") {
      $("#txt30DaysSubject").focus();
      $.alert({
        title: "Alert!",
        content: "Please enter the subject",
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
  
    if (txt30DaysEmailBody == "") {
      $("#txt30DaysEmailBody").focus();
      $.alert({
        title: "Alert!",
        content: "Please enter the email body",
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
      url: "ajax/30days-email-template.php",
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
  //30 DAYS REMINDER - END

    //1 DAYS REMINDER - START
$("body").on("click", "#btnSave1DaysEmailTemplate", function () {
    var formData = new FormData();
  
    //CSRF Protection
    var CSRF_TOKEN = $("#CSRF_TOKEN").val();
    formData.append("CSRF_TOKEN", CSRF_TOKEN);
    //CSRF Protection
  
    var txt1DaysSubject = $("#txt1DaysSubject").val();
    formData.append("txt1DaysSubject", txt1DaysSubject);

    var txt1DaysDefaultNote = $("#txt1DaysDefaultNote").val();
    formData.append("txt1DaysDefaultNote", txt1DaysDefaultNote);
  
    var txt1DaysEmailBody = $("#txt1DaysEmailBody").summernote("code");
    formData.append("txt1DaysEmailBody", txt1DaysEmailBody);
  
    if (txt1DaysSubject == "") {
      $("#txt1DaysSubject").focus();
      $.alert({
        title: "Alert!",
        content: "Please enter the subject",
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
  
    if (txt1DaysEmailBody == "") {
      $("#txt1DaysEmailBody").focus();
      $.alert({
        title: "Alert!",
        content: "Please enter the email body",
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
      url: "ajax/one-days-email-template.php",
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
  //1 DAYS REMINDER - END

$("body").on("click", "#addtemplate", function () {
  var formData = new FormData();

  //CSRF Protection
  var CSRF_TOKEN = $("#CSRF_TOKEN").val();
  formData.append("CSRF_TOKEN", CSRF_TOKEN);
  //CSRF Protection

  var signupemail = $("#signupemail").val();
  formData.append("signupemail", signupemail);

  var emailsubject = $("#emailsubject").val();
  formData.append("emailsubject", emailsubject);

  var emailbody = $("#emailbody").summernote("code");
  formData.append("contents", emailbody);

  console.log(emailsubject);
  console.log(emailbody);
  console.log(signupemail);

  if (signupemail == "") {
    $("#signupemail").focus();
    $.alert({
      title: "Alert!",
      content: "Please select the Template",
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

  if (emailsubject == "") {
    $("#emailsubject").focus();
    $.alert({
      title: "Alert!",
      content: "Please enter the Subject",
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

  if (emailbody == "<p><br></p>") {
    $("#emailbody").focus();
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
    url: "ajax/email-template.php",
    type: "POST",
    cache: false,
    processData: false,
    contentType: false,
    data: formData,
    beforeSend: function () {
      $("#overlay-Loader").show();
    },
    success: function (data) {
      console.log(data);
      $("#overlay-Loader").hide();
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
      $("#overlay-Loader").hide();
    },
  });
});

$("body").on("click", "#updatetemplate", function () {
  var formData = new FormData();

  //CSRF Protection
  var CSRF_TOKEN = $("#CSRF_TOKEN").val();
  formData.append("CSRF_TOKEN", CSRF_TOKEN);
  //CSRF Protection

  var signupemail = $("#signupemail").val();
  formData.append("signupemail", signupemail);

  var emailsubject = $("#emailsubject").val();
  formData.append("emailsubject", emailsubject);

  var emailbody = $("#emailbody").summernote("code");
  formData.append("contents", emailbody);

  console.log(emailsubject);
  console.log(emailbody);
  console.log(signupemail);

  if (signupemail == "") {
    $("#signupemail").focus();
    $.alert({
      title: "Alert!",
      content: "Please select the Template",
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

  if (emailsubject == "") {
    $("#emailsubject").focus();
    $.alert({
      title: "Alert!",
      content: "Please enter the Subject",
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

  if (emailbody == "<p><br></p>") {
    $("#emailbody").focus();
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
    url: "ajax/email-template.php",
    type: "POST",
    cache: false,
    processData: false,
    contentType: false,
    data: formData,
    beforeSend: function () {
      $("#overlay-Loader").show();
    },
    success: function (data) {
      console.log(data);
      $("#overlay-Loader").hide();
      $.alert({
        title: "Success!",
        content: " <strong>Successfully!</strong>.",
        icon: "fa fa-check-circle",
        type: "green",
        buttons: {
          okay: function () {
            window.location.href = "index.php?page=email-template";
          },
        },
      });
    },
    error: function (data) {
      console.log(data);
      $("#overlay-Loader").hide();
    },
  });
});

//OTP Email

$("body").on("click", "#otpemail", function () {
  var formData = new FormData();

  //CSRF Protection
  var CSRF_TOKEN = $("#CSRF_TOKEN").val();
  formData.append("CSRF_TOKEN", CSRF_TOKEN);
  //CSRF Protection

  var otpemailsubject = $("#otpemailsubject").val();
  formData.append("otpemailsubject", otpemailsubject);

  var otpc = $("#otpemailtext").summernote("code");
  formData.append("otpcontents", otpc);

  console.log(otpemailsubject);
  console.log(otpc);

  if (otpemailsubject == "") {
    $("#otpemailsubject").focus();
    $.alert({
      title: "Alert!",
      content: "Please enter the Subject",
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

  if (otpc == "<p><br></p>") {
    $("#otpcontents").focus();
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
    url: "ajax/otp-emailtemplate.php",
    type: "POST",
    cache: false,
    processData: false,
    contentType: false,
    data: formData,
    beforeSend: function () {
      $("#overlay-Loader").show();
    },
    success: function (data) {
      console.log(data);
      $("#overlay-Loader").hide();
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
      $("#overlay-Loader").hide();
    },
  });
});

delete $("body").on("click", ".deletetemplate", function () {
  var formData = new FormData();

  //CSRF Protection
  var CSRF_TOKEN = $("#CSRF_TOKEN").val();
  formData.append("CSRF_TOKEN", CSRF_TOKEN);
  //CSRF Protection

  var temname = $(this).attr("temname");

  formData.append("id", temname);

  console.log(temname);

  $.confirm({
    title: "Confirm!",
    content: "Are you sure want to delete ?",
    buttons: {
      confirm: function () {
        $.ajax({
          url: "ajax/email-template-delete.php",
          type: "POST",
          cache: false,
          processData: false,
          contentType: false,
          data: formData,
          beforeSend: function () {
            $("#overlay-Loader").show();
          },
          success: function (data) {
            $("#overlay-Loader").hide();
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
            $("#overlay-Loader").hide();
          },
        });
      },
      cancel: function () {},
    },
  });
});

delete $("body").on("click", ".deletetemplated", function () {
  var formData = new FormData();

  //CSRF Protection
  var CSRF_TOKEN = $("#CSRF_TOKEN").val();
  formData.append("CSRF_TOKEN", CSRF_TOKEN);
  //CSRF Protection

  var temname = $(this).attr("temname");

  formData.append("id", temname);

  console.log(temname);

  $.confirm({
    title: "Confirm!",
    content: "Are you sure want to delete ?",
    buttons: {
      confirm: function () {
        $.ajax({
          url: "ajax/email-template-delete.php",
          type: "POST",
          cache: false,
          processData: false,
          contentType: false,
          data: formData,
          beforeSend: function () {
            $("#overlay-Loader").show();
          },
          success: function (data) {
            $("#overlay-Loader").hide();
            console.log(data);
            $.alert({
              title: "Success!",
              content: "Deleted <strong>Successfull!</strong>.",
              icon: "fa fa-check-circle",
              type: "green",
              buttons: {
                okay: function () {
                  window.location.href = "index.php?page=email-template";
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
