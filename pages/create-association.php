<div class="card card-raised shadow-10 mt-5 mt-xl-10 mb-5">
    <div class="card-header background-primary">
        <i class="fa fa-plus" aria-hidden="true"></i> Create Association
    </div>
    <div class="card-body">
        <div class="row" style="margin-top: 20px;">
            <!-- add association -->
            <div class="mb-2 col-md-6">
                <label for="txtFirstName" class="col-md-12 pl-0 pt-2 strong">
                    First Name <span class="text-danger">*</span>
                </label>
                <input type="text" id="txtFirstName" class="form-control" autocomplete="off">
            </div>
            <div class="mb-2 col-md-6">
                <label for="txtLastName" class="col-md-12 pl-0 pt-2 strong">
                    Last Name <span class="text-danger">*</span>
                </label>
                <input type="text" id="txtLastName" class="form-control" autocomplete="off">
            </div>
            <div class="mb-2 col-md-6">
                <label for="txtEmail" class="col-md-12 pl-0 pt-2 strong">
                    Email <span class="text-danger">*</span>
                </label>
                <input type="email" id="txtEmail" class="form-control no-space" autocomplete="off">
            </div>
            <div class="mb-2 col-md-6">
                <label for="txtPhone" class="col-md-12 pl-0 pt-2 strong">
                    Phone
                </label>
                <input type="text" id="txtPhone" class="form-control teleSelector" autocomplete="off">
            </div>
            <div class="mb-2 col-md-6">
                <label for="txtCountry" class="col-md-12 pl-0 pt-2 strong">
                    Country <span class="text-danger">*</span>
                </label>
                <input type="text" id="txtCountry" class="form-control countrySelector" autocomplete="off" placeholder="Country">
            </div>
            <div class="mb-2 col-md-6">
                <label for="txtCity" class="col-md-12 pl-0 pt-2 strong">
                    City
                </label>
                <select type="text" id="txtCity" class="form-control">
                </select>
            </div>
            <div class="mb-2 col-md-6">
                <label for="txtPostCode" class="col-md-12 pl-0 pt-2 strong">
                    Postal Code
                </label>

                <div class="input-group">
                    <input type="number" id="txtPostCode" class="form-control" autocomplete="off">
                    <span class="input-group-text pointer" id="btnSyncSglocate">
                        <i class="fas fa-sync-alt"></i>
                    </span>
                </div>
            </div>
            <div class="mb-2 col-md-6">
                <label for="txtAddress" class="col-md-12 pl-0 pt-2 strong">
                    Address
                </label>
                <input type="text" id="txtAddress" class="form-control" autocomplete="off">
            </div>
            <div class="mb-2 col-md-6">
                <label for="txtFirstName" class="col-md-12 pl-0 pt-2 strong">
                    Association Name <span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control associationname" autocomplete="off">
            </div>



            <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                <button class="btn btn-primary me-md-2" id="adminbtn" type="button">Add Association</button>
            </div>


        </div>
    </div>
</div>


<!-- Custom JS -->
<script src='js/custom/manage-association.js?v=<?= $cashClear ?>'></script>
<!-- <script src='js/custom/manage-clinic.js?v=<?= $cashClear ?>'></script> -->
<!-- Custom JS -->