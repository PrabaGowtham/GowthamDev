

<div class="row">
    <!-- practice name -->
    <div class="mb-2 col-md-6">
        <label for="txtName" class="col-md-12 pl-0 pt-2 strong">
            Name:
        </label>
        <input type="text" id="txtName" class="form-control" autocomplete="off" placeholder="Name">
    </div>

    <!-- practice address -->
    <div class="mb-2 col-md-6">
        <label for="txtAddress" class="col-md-12 pl-0 pt-2 strong">
            Full address:
        </label>
        <input type="text" id="txtAddress" class="form-control" autocomplete="off" placeholder="Address">
    </div>

    <!-- practice city -->
    <div class="mb-2 col-md-6">
        <label for="txtCity" class="col-md-12 pl-0 pt-2 strong">
            City:
        </label>
        <select type="text" id="txtCity" class="form-control">
        </select>
    </div>

    <!-- practice country -->
    <div class="mb-2 col-md-6">
        <label for="txtCountry" class="col-md-12 pl-0 pt-2 strong">
            Country:
        </label>
        <input type="text" id="txtCountry" class="form-control countrySelector" autocomplete="off" placeholder="Country">
    </div>

    <!-- practice postal code -->
    <div class="mb-2 col-md-6">
        <label for="txtPostalCode" class="col-md-12 pl-0 pt-2 strong">
            Postal code:
        </label>
        <input type="text" id="txtPostalCode" class="form-control" autocomplete="off" placeholder="Postal Code">
    </div>

    <!-- practice latitude -->
    <div class="mb-2 col-md-6">
        <label for="txtLatitude" class="col-md-12 pl-0 pt-2 strong">
            Latitude:
        </label>
        <input type="text" id="txtLatitude" class="form-control" autocomplete="off" placeholder="Latitude">
    </div>

    <!-- practice longitude -->
    <div class="mb-2 col-md-6">
        <label for="txtLongitude" class="col-md-12 pl-0 pt-2 strong">
            Longitude:
        </label>
        <input type="text" id="txtLongitude" class="form-control" autocomplete="off" placeholder="Longitude">
    </div>
</div>
</div>
<div class="modal-footer">

    <!-- add button -->
    <a href="#">
        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
            <button class="btn btn-primary me-md-2" id="btnClinicSubmit" type="button">Add practice location</button>
        </div>



        <!-- Custom JS -->
        <script src='js/custom/manage-clinic.js?v=<?= $cashClear ?>'></script>
        <!-- Custom JS -->