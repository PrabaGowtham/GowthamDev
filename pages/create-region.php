<div class="card card-raised shadow-10 mt-5 mt-xl-10 mb-5">
    <div class="card-header background-primary">
        <i class="fa fa-plus" aria-hidden="true"></i> Create Region
    </div>
    <div class="card-body">
        <div class="row" style="margin-top: 20px;">
            <!-- add association -->

                        <div class="mb-2 col-md-6">
                <label for="txtCountry" class="col-md-12 pl-0 pt-2 strong">
                    Country <span class="text-danger">*</span>
                </label>
              <input type="text" id="txtCountry" class="form-control countrySelector" autocomplete="off" placeholder="Country">
            </div>

            <div class="mb-2 col-md-6">
                <label for="txtAssociation" class="col-md-12 pl-0 pt-2 strong">
                    Association <span class="text-danger">*</span>
                </label>
                <select type="text" id="txtAssociation" class="form-control">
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

             <div class="mb-2 col-md-6">
                <label for="txtRegion" class="col-md-12 pl-0 pt-2 strong">
                    Region Name <span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control" id="txtRegion">
            </div>

            <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                <button class="btn btn-primary me-md-2" id="createRegionBtn" type="button">Add Region</button>
            </div>


        </div>
    </div>
</div>


<!-- Custom JS -->
<script src='js/custom/manage-region.js?v=<?= $cashClear ?>'></script>
<!-- <script src='js/custom/manage-clinic.js?v=<?= $cashClear ?>'></script> -->
<!-- Custom JS -->