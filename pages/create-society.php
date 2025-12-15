<div class="card card-raised shadow-10 mt-5 mt-xl-10 mb-5">
    <div class="card-header background-primary">
        <i class="fa fa-plus" aria-hidden="true"></i> Create Society
    </div>
    <div class="card-body">
        <div class="row" style="margin-top: 20px;">
            <!-- add association -->
            <div class="col">
                <div class="row">
                    <div class="col-5">
                        <label for="txtCountry" class="col-md-12 pl-0 pt-2 strong">
                            Country
                        </label>
                    </div>
                    <div class="col-7">
                        <div>
                            <input type="text" id="txtCountry" class="form-control countrySelector" autocomplete="off" placeholder="Country">
                        </div>
                    </div>
                </div>
                <br>
                    <div class="row">
                    <div class="col-5">
                        <label for="" class="col-md-12 pl-0 pt-2 strong">Association Name </label>
                    </div>
                    <div class="col-7">
                        <div class="card card-raised shadow-10 ">
                            <select type="text" id="associationname" class="form-control">
                                <option value="" readonly>--select--</option>
                                <?php
                                $stmt = $db->prepare("SELECT * FROM tbl_associations");
                                $stmt->execute();
                                $association = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                foreach ($association as $item) {
                                    $associationName = $item['associationName'];
                                    $assId = $item['id'];
                                    echo "<option value='$assId'>$associationName</option>";
                                };
                                ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-5">
                        <label for="" class="col-md-12 pl-0 pt-2 strong">Region Name </label>
                    </div>
                    <div class="col-7">
                        <div class="card card-raised shadow-10 ">
                            <select type="text" id="regionname" class="form-control">
                                <option value="" readonly>--select--</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-5">
                        <label for="" class="col-md-12 pl-0 pt-2 strong">Society Name </label>
                    </div>
                    <div class="col-7">
                        <div class="card card-raised shadow-10 ">
                            <input type="text" placeholder="Society Name" id="societyName" class="form-control">
                        </div>
                    </div>
                </div>

                <div class="row" hidden>
                    <div class="col-5">
                        <label for="" class="col-md-12 pl-0 pt-2 strong">Address</label>
                    </div>
                    <div class="col-7">
                        <div class="card card-raised shadow-10 ">
                            <textarea type="text" placeholder="Address" id="address" class="form-control"></textarea>
                        </div>
                    </div>
                </div>

                <div class="row" hidden>
                    <div class="col-5">
                        <label for="" class="col-md-12 pl-0 pt-2 strong">Email</label>
                    </div>
                    <div class="col-7">
                        <div class="card card-raised shadow-10 ">
                            <input type="email" placeholder="Email" id="email" class="form-control">
                        </div>
                    </div>
                </div>

                <div class="row" hidden>
                    <label class="fw-bold">Contact Person</label>
                </div>

                <div class="row" hidden>
                    <div class="col-sm-12 col-md-12">
                        <div class="row">
                            <div class="col-sm-5 col-md-5">
                                <label for="" class="col-md-12 pl-0 pt-2 strong">First Name</label>
                            </div>
                            <div class="col-sm-7 col-md-7">
                                <div class="card card-raised shadow-10 ">
                                    <input type="text" placeholder="First Name" id="contactFirstName" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-12" hidden>
                        <div class="row">
                            <div class="col-sm-5 col-md-5">
                                <label for="" class="col-md-12 pl-0 pt-2 strong">Last Name</label>
                            </div>
                            <div class="col-sm-7 col-md-7">
                                <div class="card card-raised shadow-10 ">
                                    <input type="text" placeholder="Last Name" id="contactLastName" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-12" hidden>
                        <div class="row">
                            <div class="col-sm-5 col-md-5">
                                <label for="" class="col-md-12 pl-0 pt-2 strong">Phone Number</label>
                            </div>
                            <div class="col-sm-7 col-md-7">
                                <div class="card card-raised shadow-10 ">
                                    <input type="text" placeholder="Contact Phone Number" id="contactphonenumber" class="form-control teleSelector">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

          

            <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                <button class="btn btn-primary me-md-2" id="btnAddSociety" type="button">Add Society</button>
            </div>

        </div>
    </div>
</div>
</div>


<!-- Custom JS -->
<script src='js/custom/manage-society.js?v=<?= $cashClear ?>'></script>
<!-- Custom JS -->