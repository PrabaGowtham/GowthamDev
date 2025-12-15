<?php
$stmt = $db->prepare("SELECT * FROM tbl_default_diagnostic ORDER BY orderNo ASC");
$stmt->execute();
$userRetrieveDefault = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>

<div class="card shadow">
    <div class="card-header">
        <i class="fas fa-file-medical-alt"></i> Diagnostic Settings
    </div>
    <div class="card-body">
        <div class="row-2 d-flex justify-content-end mt-3">
            <div class="col">
                <a href="index.php?page=diagnostic-change-order"><button class="btn btn-primary btn-sm">Change Order</button></a>


                <a href="index.php?page=generic-product"><button class="btn btn-primary btn-sm">Generic Product</button></a>
            </div>
            <button class=" btn btn-primary btn-sm" data-bs-toggle='modal' data-bs-target='#createDefaultSettingsFormModal'>Add</button>
        </div>
        <br>
        <div class="row">
            <table class="table table-striped ver-center-table" id="manageDiagnostic" style="width: 100%;">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Field Name</th>
                        <th>Field Type</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    foreach ($userRetrieveDefault as $item) {
                        $fieldName = $item['fieldName'];
                        $fieldType = $item['fieldType'];
                        $orderNo = $item['orderNo'];
                        $id = $item['id'];
                        if ($fieldType === 'genericProducts') {
                            continue;
                        }
                        if ($fieldType == 'text') {
                            $fieldType = 'Single Line';
                        } else if ($fieldType == 'textarea') {
                            $fieldType = 'Multi Line';
                        } else if ($fieldType == 'dropdown') {
                            $fieldType = 'Drop Down';
                        } else if ($fieldType == 'checkbox') {
                            $fieldType = 'Check Box';
                        } else {
                            $fieldType = 'Number';
                        }
                        echo "<tr>";
                        echo "<td>$i</td>";
                        echo "<td>$fieldName</td>";
                        echo "<td>$fieldType</td>";
                        echo "<td  class='d-flex justify-content-center'>
                         <button class='btn btn-danger btn-sm btnDeleteDefaultField' data-id='$id'><i class='fa fa-trash' aria-hidden='true'></i></button>
                        </td>";
                        echo "</tr>";
                        $i++;
                    }
                    ?>
                </tbody>

            </table>
        </div>
    </div>
</div>



<!-- Add Custom Form Modal -->
<div class="modal fade" id="createDefaultSettingsFormModal" tabindex="-1" aria-labelledby="createDefaultSettingsFormModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createDefaultSettingsFormModalLabel">
                    <i class="fas fa-file-medical"></i> Create Default Form Field
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="form-group mb-3">
                    <lable class="form-label strong">Field Name</lable>
                    <input type="text" class="form-control" id="txtDefaultFieldName" value="">
                </div>
                <div class="row mb-3">
                    <div class="col-10">
                        <lable class="form-label strong"> Default </lable>
                    </div>
                    <div class="col-1 form-check form-switch">
                        <!-- <input type="checkbox" id="checkDefault"> -->
                        <input class='form-check-input' type='checkbox' id='checkDefault'>
                    </div>
                </div>
                <div class="form-group mb-3">
                    <lable class="form-label strong">Field Type</lable>
                    <select name="" id="dropDefaultFieldType" class="form-control">
                        <option value="text">Single Line</option>
                        <option value="textarea">Multi Line</option>
                        <option value="number">Number</option>
                        <option value="checkbox">Check Box</option>
                        <option value="dropdown">Drop Down</option>
                    </select>
                </div>

                <div class="form-group mb-3 hidden" id="checkboxAddFieldDiv">
                    <div class="row">
                        <label for="" class="fw-bold">Check Box Field</label>
                    </div>
                    <button class="btn btn-primary btn-sm mt-2" id="btnCreateCheckBox">Add Field</button>
                    <div id="showAllCheckBoxField"></div>
                </div>

                <div class="form-group mb-3 hidden" id="dropDownAddFieldDiv">
                    <div class="row">
                        <label for="" class="fw-bold">Drop Down Field</label>
                    </div>
                    <button class="btn btn-primary btn-sm mt-2" id="btnCreateDropDown">Add Field</button>
                    <div id="showAllDropDownField"></div>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" id="closeModalButton">Close</button>
                <button type="button" class="btn btn-primary btn-theme" id="createDiagnosticDefaultField">Add Field</button>
            </div>
        </div>
    </div>
</div>
<!-- Add Custom Form Modal -->


<!-- Custom JS -->
<script src='js/custom/diagnostic-settings.js?v=<?= $cashClear ?>'></script>
<!-- Custom JS -->