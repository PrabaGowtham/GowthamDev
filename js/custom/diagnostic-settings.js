$(document).ready(function () {
    var table = $('#manageDiagnostic').DataTable({
        scrollX: true,
        scrollCollapse: true,
        Response: false,
        paging: true,
        fixedColumns: false
    });
    //CREATE DEFAULT FILED SETTINGS - START

    $('body').on('click', '#createDiagnosticDefaultField', function () {
        var formData = new FormData();

        //CSRF Protection
        var CSRF_TOKEN = $("#CSRF_TOKEN").val();
        formData.append("CSRF_TOKEN", CSRF_TOKEN);
        //CSRF Protection

        var txtDefaultFieldName = $("#txtDefaultFieldName").val();
        formData.append("txtDefaultFieldName", txtDefaultFieldName);

        var dropDefaultFieldType = $("#dropDefaultFieldType").val();
        formData.append("dropDefaultFieldType", dropDefaultFieldType);


        var customformdata = document.getElementsByClassName('checkBoxFormData');
        var customformvalue = [];
        var customformId = [];

        for (var i = 0; i < customformdata.length; i++) {
            customformvalue.push(customformdata[i].value);
        }

        for (var i = 0; i < customformdata.length; i++) {
            customformId.push(customformdata[i].id);
        }

        const customformdataArray = {};
        if (customformId.length === customformvalue.length) {

            for (let i = 0; i < customformId.length; i++) {
                customformdataArray[customformId[i]] = customformvalue[i];
            }
        }

        formData.append('checkBoxFormData', JSON.stringify(customformdataArray));

        var dropDownFormData = document.getElementsByClassName('dropDownFormData');
        var dropDownFormDatavalue = [];
        var dropDownFormDataId = [];

        for (var i = 0; i < dropDownFormData.length; i++) {
            dropDownFormDatavalue.push(dropDownFormData[i].value);
        }

        for (var i = 0; i < dropDownFormData.length; i++) {
            dropDownFormDataId.push(dropDownFormData[i].id);
        }

        const dropDownFormDataArray = {};
        if (dropDownFormDataId.length === dropDownFormDatavalue.length) {

            for (let i = 0; i < dropDownFormDataId.length; i++) {
                dropDownFormDataArray[dropDownFormDataId[i]] = dropDownFormDatavalue[i];
            }
        }

        formData.append('dropDownFormData', JSON.stringify(dropDownFormDataArray));


        var checkbox = document.getElementById('checkDefault');
        if (checkbox.checked) {
            formData.append("defaultField", '1');

        }else{
            formData.append("defaultField", '0');
    
        }

        //VALIDATION
        if (txtDefaultFieldName == "") {
            $("#txtDefaultFieldName").trigger("click");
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
            url: "ajax/diagnostic-default-settings-controller.php",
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
                    content: "Diagnostic has been successfully added.",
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
    })

    //CREATE DEFAULT FILED SETTINGS - END


    //DELETE DIAGNOSTIC - START
    $("body").on("click", ".btnDeleteDefaultField", function () {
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
                                content: "Diagnostic default field is deleted successfully.",
                                theme: "modern",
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
                cancel: function () { },
            },
        });
    });
    //DELETE DIAGNOSTIC - END
    
})


//CHANGE DEFAULT FIELD ORDER - START
$('body').on('click', '#btnUpdateDiagnosticOrder', function () {
    var formData = new FormData();

    //CSRF Protection
    var CSRF_TOKEN = $("#CSRF_TOKEN").val();
    formData.append("CSRF_TOKEN", CSRF_TOKEN);
    //CSRF Protection

    var DefaultFormData = document.getElementsByClassName('changeOrderField');
    var DefaultFormDatavalue = [];
    var DefaultFormDataId = [];

    for (var i = 0; i < DefaultFormData.length; i++) {
        DefaultFormDatavalue.push(DefaultFormData[i].value);
    }

    for (var i = 0; i < DefaultFormData.length; i++) {
        DefaultFormDataId.push(DefaultFormData[i].id);
    }

    const DefaultFormDataArray = {};
    if (DefaultFormDataId.length === DefaultFormDatavalue.length) {

        for (let i = 0; i < DefaultFormDataId.length; i++) {
            DefaultFormDataArray[DefaultFormDataId[i]] = DefaultFormDatavalue[i];
        }
    }

    formData.append('changeOrderField', JSON.stringify(DefaultFormDataArray));


    $.ajax({
        url: "ajax/diagnostic-default-change-controller.php",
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
                content: "Diagnostic order changed successfully updated.",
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
})
//CHANGE DEFAULT FIELD ORDER - END

$('body').on('change', '#dropDefaultFieldType', function(){
    dropDefaultFieldType = $('#dropDefaultFieldType').val();
    if (dropDefaultFieldType == 'checkbox'){
        $('#checkboxAddFieldDiv').show();
        $('#dropDownAddFieldDiv').hide();
    } else if (dropDefaultFieldType == 'dropdown') {
        $('#checkboxAddFieldDiv').hide();
        $('#dropDownAddFieldDiv').show();
    }else{
        $('#checkboxAddFieldDiv').hide();
        $('#dropDownAddFieldDiv').hide();
    }   
})

$('body').on('click','#btnCreateCheckBox', function(){
    var container = document.getElementById('showAllCheckBoxField');
    var div = document.createElement('div');
    div.classList.add('mb-2', 'col-md-12', 'row');

    var col1Div = document.createElement('div');
    col1Div.classList.add('mt-2', 'col-10');

    var col2Div = document.createElement('div');
    col2Div.classList.add('mt-2', 'col-2');

    const randomCode = generateRandomCode(10); 

    var form = document.createElement('input');
    form.type = 'text';
    form.id = randomCode;
    form.classList.add('form-control', 'checkBoxFormData');

    var deleteButton = document.createElement('button');
    deleteButton.type = 'button';
    var iconElement = document.createElement('i');
    iconElement.classList.add('bi', 'bi-trash');
    deleteButton.classList.add('btn', 'btn-danger', 'btn-sm');
    deleteButton.append(iconElement);
    deleteButton.addEventListener('click', function () {
        container.removeChild(div);
    });

    div.appendChild(col1Div);
    col1Div.appendChild(form);
    div.appendChild(col2Div);
    col2Div.appendChild(deleteButton);
    container.appendChild(div);
    
})

$('body').on('click', '#btnCreateDropDown', function () {
    var container = document.getElementById('showAllDropDownField');
    var div = document.createElement('div');
    div.classList.add('mb-2', 'col-md-12', 'row');

    var col1Div = document.createElement('div');
    col1Div.classList.add('mt-2', 'col-10');

    var col2Div = document.createElement('div');
    col2Div.classList.add('mt-2', 'col-2');

    const randomCode = generateRandomCode(10);

    var form = document.createElement('input');
    form.type = 'text';
    form.id = randomCode;
    form.classList.add('form-control', 'dropDownFormData');

    var deleteButton = document.createElement('button');
    deleteButton.type = 'button';
    var iconElement = document.createElement('i');
    iconElement.classList.add('bi', 'bi-trash');
    deleteButton.classList.add('btn', 'btn-danger', 'btn-sm');
    deleteButton.append(iconElement);
    deleteButton.addEventListener('click', function () {
        container.removeChild(div);
    });

    div.appendChild(col1Div);
    col1Div.appendChild(form);
    div.appendChild(col2Div);
    col2Div.appendChild(deleteButton);
    container.appendChild(div);

})


function generateRandomCode(length) {
    const charset = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
    let randomCode = "";
    for (let i = 0; i < length; i++) {
        const randomIndex = Math.floor(Math.random() * charset.length);
        randomCode += charset[randomIndex];
    }
    return randomCode;
}
