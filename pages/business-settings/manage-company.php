<?php
try {
    $sql = "SELECT * FROM `tbl_company` ORDER BY `companyId` DESC LIMIT 1";
    $stmt = $db->prepare($sql);
    $stmt->execute();
    $cmData = $stmt->fetch();
} catch (PDOException $e) {
    echo $e->getMessage();
    $cmData = [];
}

if (count($cmData) > 0) {
    $cmId = dataValue($cmData, 'companyId');
} else {
    $cmId = 0;
}
?>
<input type="hidden" id='txtCmId' class="form-control" value="<?= $cmId ?>">

<div class="card">
    <div class="card-body pt-3 company-info">

        <div class="text-center mb-3">
            <img src="upload/system/logo.png" id="imgCompanyLogoUpload" class="img-fluid img-thumbnail company-logo" />
            <input type="file" id="fileCompanyLogoUpload" class="hidden" accept="image/*">
            <br>
            <button class="btn btn-success mt-2" id="btnUploadCompanyLogo">Upload <i class="fas fa-upload"></i></button>
        </div>

        <div class="form-group mb-3">
            <label for="txtCmName" class="form-label">Company Name:</label>
            <input type="text" id='txtCmName' class="form-control" value="<?= dataValue($cmData, 'companyName') ?>">
        </div>

        <div class="form-group mb-3">
            <label for="txtCmUenNo" class="form-label">UEN No:</label>
            <input type="text" id='txtCmUenNo' class="form-control" value="<?= dataValue($cmData, 'UENNo') ?>">
        </div>

        <div class="form-group mb-3">
            <label for="txtCmCusContract" class="form-label">Customer Contract:</label>
            <textarea id='txtCmCusContract' class="form-control"><?= dataValue($cmData, 'customerContract') ?></textarea>
        </div>

        <div class="form-group mb-3">
            <label for="txtCmCountry" class="form-label">Country:</label>
            <input type="text" id='txtCmCountry' class="form-control" value="<?= dataValue($cmData, 'country') ?>">
        </div>

        <div class="form-group mb-3">
            <label for="txtCmAddress" class="form-label">Address:</label>
            <input type="text" id='txtCmAddress' class="form-control" value="<?= dataValue($cmData, 'address') ?>">
        </div>

        <div class="form-group mb-3">
            <label for="txtCmEmail" class="form-label">Email Address:</label>
            <input type="email" id='txtCmEmail' class="form-control" value="<?= dataValue($cmData, 'email') ?>">
        </div>

        <div class="form-group mb-3">
            <label for="txtCmContact" class="form-label">Contact Mobile:</label>
            <input type="text" id='txtCmContact' class="form-control" value="<?= dataValue($cmData, 'contactMobile') ?>">
        </div>

        <div class="form-group mb-3">
            <label for="txtCmContactDir" class="form-label">Contact Direct:</label>
            <input type="text" id='txtCmContactDir' class="form-control" value="<?= dataValue($cmData, 'contactLandLine') ?>">
        </div>

        <div class="form-group mb-3">
            <label for="txtCmWebsite" class="form-label">Website:</label>
            <input type="text" id='txtCmWebsite' class="form-control" value="<?= dataValue($cmData, 'website') ?>">
        </div>

        <div class="form-group mb-3">
            <label for="txtCmGst" class="form-label">GST Registered:</label>
            <select class="form-select" id="txtCmGst">
                <?php
                if (dataValue($cmData, 'gstRegistered') == 0) {
                    echo "<option value='0' hidden>No</option>";
                } else {
                    echo "<option value='1' hidden>Yes</option>";
                }
                ?>
                <option value="1">Yes</option>
                <option value="0">No</option>
            </select>
        </div>

        <div class="text-end">
            <button id="btnUpdateCmInfo" class="btn btn-success mt-2">Update <i class="fas fa-check-circle"></i></button>
        </div>

    </div>
</div>

<!-- Custom JS -->
<script src='js/custom/manage-company.js?v=<?= date('s'); ?>'></script>
<!-- Custom JS -->