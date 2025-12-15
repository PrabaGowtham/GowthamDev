<div class="card shadow">
        <div class="card-header background-primary fw-bold">
                <i class="fas fa-newspaper"></i> Create Updates
        </div>
        <div class="card-body">
                <br>
                <div>
                        <label for="header" class="strong">
                                <strong>Article Title:</strong>
                        </label>
                        <input type="text" id="bloggerhead" class="form-control" autocomplete="off" placeholder=" Article Title">
                </div>
                <br>
                <div>
                        <label for="header" class="strong">
                                <Strong>Recipient:</Strong>
                        </label>
                        <div class="row">
                                <div class="col">
                                        <div class="row">
                                                <div class="col-1">
                                                        <input type="checkbox" id="checkall">
                                                </div>
                                                <div class="col">
                                                        <label for="">All</label>
                                                </div>
                                        </div>
                                </div>
                                <div class="col">
                                        <div class="row">
                                                <div class="col-1">
                                                        <input type="checkbox" id="association" value="Association">
                                                </div>
                                                <div class="col">
                                                        <label for="">Association</label>
                                                </div>
                                        </div>
                                </div>
                                <div class="col">
                                        <div class="row">
                                                <div class="col-1">
                                                        <input type="checkbox" id="doctor" value="Doctor">
                                                </div>
                                                <div class="col">
                                                        <label for="">Doctor</label>
                                                </div>
                                        </div>
                                </div>

                                <div class="col">
                                        <div class="row">
                                                <div class="col-1">
                                                        <input type="checkbox" id="patient" value="Patient">
                                                </div>
                                                <div class="col">
                                                        <label for="">Patient</label>
                                                </div>
                                        </div>
                                </div>
                                <div class="col">
                                        <div class="row">
                                                <div class="col-1">
                                                        <input type="checkbox" id="vendors" value="Vendors">
                                                </div>
                                                <div class="col">
                                                        <label for="">Vendors</label>
                                                </div>
                                        </div>
                                </div>
                                <div class="col">
                                        <div class="row">
                                                <div class="col-1">
                                                        <input type="checkbox" id="directory" value="Directory">
                                                </div>
                                                <div class="col">
                                                        <label for="">Directory</label>
                                                </div>
                                        </div>
                                </div>
                        </div>
                        <div>
                                <input type="checkbox" id="chapters" value="Chapters">
                                <label for="">Chapters/Society</label>
                        </div>


                        <!-- <input type="text" id="Category" class="form-control" autocomplete="off" placeholder="Category"> -->
                </div>
                <br>
                <div>
                        <label for="header" class="strong">
                                <Strong>Article Banner:</Strong>
                        </label>
                        <div class="row">
                                <div class="col">
                                        <input class="form-control" type="file" name="file" id="fileupload" accept=".png,.jpeg,.jpg">
                                </div>

                        </div>
                </div>
                <br>
                <div id="bloggerbody"></div>
                <script>
                        $('#bloggerbody').summernote({
                                placeholder: 'Body',
                                tabsize: 2,
                                height: 200

                        });
                </script>
                <br>


                <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                        <button class="btn btn-primary me-md-2" id="addarticle" type="button">Add Update</button>
                </div>
        </div>
</div>


<!-- Modal -->
<div class="modal fade" id="modal_crop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="cropImageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                        <div class="modal-header">
                                <h5 class="modal-title" id="staticBackdropLabel">Crop Image</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-0">
                                <img src="" id="imgCropable" class="img-fluid" />
                        </div>
                        <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="button" class="btn btn-primary" id="crop_and_upload">Crop</button>
                        </div>
                </div>
        </div>
</div>
<!-- Modal -->


<!-- Modal -->
<div class="modal fade" id="cropImageModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="cropImageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">Crop Image</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <img src="" id="imgCropable" class="img-fluid" />
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="btnImageCrop">Crop</button>
            </div>
        </div>
    </div>
</div>

<!-- Custom JS -->
<!-- <script src='js/custom/manage-clinic.js?v=<?= $cashClear ?>'></script> -->
<script src='js/custom/blogger-tools.js?v=<?= $cashClear ?>'></script>
<!-- Custom JS -->