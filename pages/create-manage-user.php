<div class="card shadow">
    <div class="card-header">
        <i class="fas fa-user-plus"></i> Create User
    </div>
    <div class="card-body pt-4">
        <div class="row">
            <div class="col">
                <div class="row">
                    <div class="col">
                        <label for="txtFName" class="col-md-12 pl-0 pt-2 strong">
                            First Name: <span class="text-danger">*</span>
                        </label>
                    </div>
                    <div class="col">
                        <input type='text' id='txtFName' class='form-control' autocomplete='off' placeholder='First Name'>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="row">
                    <div class="col">
                        <label for="txtLastName" class="col-md-12 pl-0 pt-2 strong">
                            Last Name: <span class="text-danger">*</span>
                        </label>
                    </div>
                    <div class="col">
                        <input type='text' id='txtLastName' class='form-control' autocomplete='off' placeholder='Last Name'>
                    </div>
                </div>
            </div>
        </div>

        <div class="row pt-4">
            <div class="col">
                <div class="row">
                    <div class="col">
                        <label for="txtEmail" class="col-md-12 pl-0 pt-2 strong">
                            Email <span class="text-danger">*</span>
                        </label>
                    </div>
                    <div class="col">
                        <input type="email" id="txtEmail" class="form-control no-space" autocomplete="off" placeholder="Email">
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="row">
                    <div class="col">
                        <label for="txtPhone" class="col-md-12 pl-0 pt-2 strong">
                            Phone
                        </label>
                    </div>
                    <div class="col">
                        <input type="text" id="txtPhone" class="form-control teleSelector" autocomplete="off">
                    </div>
                </div>
            </div>
        </div>

        <div class="row pt-4">
            <div class="col">
                <div class="row">
                    <div class="col">
                        <label for="txtCountry" class="col-md-12 pl-0 pt-2 strong">
                            Country
                        </label>
                    </div>
                    <div class="col">
                        <input type="text" id="txtCountry" class="form-control countrySelector" autocomplete="off">
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="row">
                    <div class="col">
                        <label for="txtFName" class="col-md-12 pl-0 pt-2 strong">
                            City / Location
                        </label>
                    </div>
                    <div class="col">
                        <select type="text" id="txtCity" class="form-control">
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="row pt-4">
            <div class="col">
                <div class="row">
                    <div class="col">
                        <label for="" class="col-md-12 pl-0 pt-2 strong">
                            Address
                        </label>
                    </div>
                    <div class="col">
                        <input type="text" id="txtAddress" class="form-control" autocomplete="off" placeholder="Address">
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="row">
                    <div class="col">
                        <label for="" class="col-md-12 pl-0 pt-2 strong">
                            Type
                        </label>
                    </div>
                    <div class="col">
                        <select name="" id="accounttype" class="form-control">
                            <option value="superAdmin">superAdmin</option>
                            <option value="staffAdmin">staffAdmin</option>
                            <!-- <option value="associateAdmin">associateAdmin</option> -->
                        </select>
                    </div>
                </div>

            </div>
        </div>

        <div class="row pt-4">
            <div class="col">
                <div class="row">
                    <div class="col">
                        <label for="" class="col-md-12 pl-0 pt-2 strong">
                            Password
                        </label>
                    </div>
                    <div class="col input-group">
                        <input type="password" id="txtPassword" class="form-control" autocomplete="off" placeholder="Password">
                        <span class="input-group-text passwordVisibility" data-visibility='0' data-target='#txtPassword'>
                            <i class="material-icons fas fa-eye-slash"></i>
                        </span>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="row">
                    <div class="col">
                        <label for="" class="col-md-12 pl-0 pt-2 strong">
                            Retype Password
                        </label>
                    </div>
                    <div class="col input-group">
                        <input type="password" id="txtRePassword" class="form-control" autocomplete="off" placeholder="Password">
                        <span class="input-group-text passwordVisibility" data-visibility='0' data-target='#txtRePassword'>
                            <i class="material-icons fas fa-eye-slash"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row pt-4">

            <div class="col">
                <div class="row">
                    <div class="d-flex justify-content-end">
                        <button class="btn btn-primary btn-theme" id="usercreate"><i class="fa fa-plus"></i> Create</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Custom JS -->
<script src='js/custom/manage-user.js?v=<?= $cashClear ?>'></script>
<!-- Custom JS -->