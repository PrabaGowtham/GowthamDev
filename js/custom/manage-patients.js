$(document).ready(function(){
   table =  $('#managePatients').DataTable();

   $(".countrySelectornew").countrySelect({
    defaultCountry: "sg",
    preferredCountries: ["sg", "ph"],
    responsiveDropdown: true,
  });

  $("#filterSelect").on("change", function () {
    var status = $(this).val();
    console.log(status);
    table.column(6).search(status).draw();
  });

  $("#txtCountry").on("change", function () {
    var country = $(this).val();
    console.log(country);
    table.column(5).search(country).draw();
  });

  //date range filter
  $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
    // Get the values from the input fields in YYYY-MM-DD format
    var min = $("#fromdatePatient").val(); // e.g., "2025-01-01"
    var max = $("#todatePatient").val(); // e.g., "2025-12-31"
  
    // Get the date from the table (data[1] is in DD-MM-YYYY format)
    var dateString = data[1]; // e.g., "23-11-2023"
  
    // Convert the table date (DD-MM-YYYY) into a Date object
    var parts = dateString.split("-");
    var date = new Date(parts[2], parts[1] - 1, parts[0]); // Convert to YYYY-MM-DD format
  
    // Convert input dates to Date objects (if not empty)
    var minDate = min ? new Date(min) : null;
    var maxDate = max ? new Date(max) : null;
  
    // Apply the filtering logic
    if (
      (!minDate || date >= minDate) &&
      (!maxDate || date <= maxDate)
    ) {
      return true;
    }
    return false;
  });
  

  // Handle the date range inputs
  $("#fromdatePatient, #todatePatient").change(function () {
    table.draw();
  });
  //date range filter
})

//DELETE PATIENT - START

$("body").on("click", ".deletePatient", function () {
  var formData = new FormData();

  //CSRF Protection
  var CSRF_TOKEN = $("#CSRF_TOKEN").val();
  formData.append("CSRF_TOKEN", CSRF_TOKEN);
  //CSRF Protection

  var id = $(this).attr("data-id");
  formData.append("id", id);

  var tableName = $(this).attr("table-name");
  formData.append("tableName", tableName);

  console.log(id);

  $.confirm({
    title: "Confirm!",
    content: "Do you want to delete account?",
    buttons: {
      confirm: function () {
        $.ajax({
          url: "ajax/delete-patient-account.php",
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
              $.alert({
                title: "Success!",
                content: "Delete <strong>Successfully</strong>.",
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
//DELETE PATIENT - END