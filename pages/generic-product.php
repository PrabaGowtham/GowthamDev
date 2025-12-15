<?php
$stmt = $db->prepare("SELECT * FROM tbl_default_diagnostic WHERE fieldType = ? ORDER BY orderNo ASC");
$stmt->execute(['genericProducts']);
$genericAllData = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>
<div class="card shadow">
    <div class="card-header">
        <i class="fa fa-medkit"></i> Generic Product List
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col text-end mt-3">
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createDefaultSettingsFormModal">Add</button>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-striped" id="manageGenericProduct" style="width: 100%;">
                <thead>
                    <tr>
                        <th class="col-10 " style="margin-right: 10px;">Field Name</th>
                        <th class="text-center align-middle col-2 text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($genericAllData as $item) {
                        $fieldName = $item['fieldName'];
                        $fieldType = $item['fieldType'];
                        $orderNo = $item['orderNo'];
                        $id = $item['id'];
           
                            echo "<tr class='my-1'>";
                            echo "<td class='mx-1'>$fieldName</td>";
                            echo "<td class='ms-1 text-center align-middle text-end'>
                                <button class='btn btn-danger btn-sm btnDeleteGenericProduct' data-id='$id'><i class='fa fa-trash' aria-hidden='true'></i></button>
                            </td>";
                            echo "</tr>";
                        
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
                    <i class="fas fa-file-medical"></i> Create Generic Product List
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="form-group mb-3">
                    <label class="form-label strong">Field Name</label>
                    <input type="text" class="form-control" id="txtGenericProductFieldName" value="">
                </div>
                <div class="row mb-3 hidden">
                    <div class="col-10">
                        <label class="form-label strong"> Default </label>
                    </div>
                    <div class="col-1 form-check form-switch">

                        <input class='form-check-input' type='checkbox' id='checkDefault'>
                    </div>
                </div>



            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" id="closeModalButton">Close</button>
                <button type="button" class="btn btn-primary btn-theme" id="createGenericProduct">Add Field</button>
            </div>
        </div>
    </div>
</div>
<!-- Add Custom Form Modal -->


<!-- Custom JS -->
<script src='js/custom/manage-generic-product.js?v=<?= $cashClear ?>'></script>
<!-- Custom JS -->