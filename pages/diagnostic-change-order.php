<?php
$stmt = $db->prepare("SELECT * FROM tbl_default_diagnostic ORDER BY orderNo ASC");
$stmt->execute();
$defaultAllData = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>

<div class="card shadow">
    <div class="card-header">
        <i class="fa fa-columns" aria-hidden="true"></i> Change Field Order
    </div>
    <div class="card-body">
        <table class="table table-striped mt-3" id="changeOrder">
            <thead>
                <tr>
                    <th>Field Name</th>
                    <th>Order</th>
                </tr>
            </thead>
            <?php
            foreach ($defaultAllData as $default) {
                $id = $default['id'];
                $fieldName = $default['fieldName'];
                $fieldType = $default['fieldType'];
                $orderNo = $default['orderNo'];
                echo "<tr>";
                echo "<td>$fieldName</td>";
                echo "<td><input type='number' class='form-control changeOrderField' value='$orderNo' id='$id'></td>";
                echo "</tr>";
            }
            ?>

        </table>
        <div class="row-2 d-flex justify-content-end">
            <button class="btn btn-info" id="btnUpdateDiagnosticOrder">Change Order</button>
        </div>
    </div>
</div>

<!-- Custom JS -->
<script src='js/custom/diagnostic-settings.js?v=<?= $cashClear ?>'></script>
<!-- Custom JS -->