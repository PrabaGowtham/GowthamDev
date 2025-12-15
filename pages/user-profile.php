<?php
$userId = $SESS_USER_ID;

// $proPic = "upload/userImg/$userId.png";
// if (!file_exists("upload/userImg/$userId.png")) {
//     $proPic = "upload/userImg/default.png";
// }

$proPic = "https://medproasia-public.s3.ap-southeast-1.amazonaws.com/admin-profile-pictures/$userId.png";
$file_headers = @get_headers($proPic);
if ($file_headers[0] == 'HTTP/1.1 404 Not Found' || $file_headers[0] == 'HTTP/1.1 403 Forbidden') {
    $proPic = "upload/userImg/default.png";
}
?>

<section class="user-info">
    <div class="card mb-2">
        <div class="card-body pt-3">
            <div class="text-center mb-3">
                <img src="<?= $proPic ?>" id="imgDocPictureUpload" class="img-fluid img-thumbnail rounded-circle user-picture" />
                <input type="file" id="fileDocPictureUpload" class="hidden" accept="image/*">
                <br>
                <button class="btn btn-light btn-sm mt-2 mb-2" id="btnUploadDocProPicture"><i class="fas fa-camera"></i> Change Image</button>
                <br>
                <h2><?= $SESS_USER_NAME . ' ' . $SESS_USER_LAST_NAME ?></h2>
                <h5 class='text-uppercase'><?= $SESS_USER_TYPE ?></h5>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body pt-3">

            <div class="row">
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
                    <label for="txtWebsite" class="col-md-12 pl-0 pt-2 strong">
                        Website
                    </label>
                    <input type="text" id="txtWebsite" class="form-control no-space" autocomplete="off">
                </div>
                <div class="mb-2 col-md-6">
                    <label for="txtPhone" class="col-md-12 pl-0 pt-2 strong">
                        Phone
                    </label>
                    <input type="text" id="txtPhone" class="form-control teleSelector" autocomplete="off">
                </div>
                <div class="mb-2 col-md-6">
                    <label for="txtCountry" class="col-md-12 pl-0 pt-2 strong">
                        Country
                    </label>
                    <input type="text" id="txtCountry" class="form-control countrySelector assSelector" autocomplete="off">
                </div>
                <div class="mb-2 col-md-6">
                    <label for="txtCity" class="col-md-12 pl-0 pt-2 strong">
                        City / Location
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
                <div class="mb-2 col-md-6 hidden">
                    <label for="txtMainSpec" class="col-md-12 pl-0 pt-2 strong">
                        Main Specialization <span class="text-danger">*</span>
                    </label>
                    <select type="text" id="txtMainSpec" class="form-control">
                        <option value="" readonly>-- Select --</option>
                        <?php
                        $dirCatPath = 'json/dircat.json';
                        $dirCatFile = fopen($dirCatPath, 'r');
                        $dirCat = fread($dirCatFile, filesize($dirCatPath));
                        fclose($dirCatFile);
                        $dirCatJson = json_decode($dirCat, true);

                        foreach ($dirCatJson as $cat) {
                            $catogery = $cat['catName'];
                            echo "<option value='$catogery'>$catogery</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="mb-2 col-md-6 hidden">
                    <label for="txtSubSpec" class="col-md-12 pl-0 pt-2 strong">
                        Sub Specialization
                    </label>
                    <input type="text" id="txtSubSpec" class="form-control" autocomplete="off">
                </div>
                <div class="mb-2 col-md-12 hidden">
                    <label for="txtPracticeLocation" class="col-md-12 pl-0 pt-2 strong">
                        Practice location <span class="badge rounded-pill bg-primary pointer" data-bs-toggle="modal" data-bs-target="#addPracticelocationModal"><i class="fas fa-plus"></i></span>
                    </label>
                    <select type="text" id="txtPracticeLocation" class="form-control">
                    </select>
                </div>
                <div class="mb-2 col-md-12 hidden">
                    <label for="txtAssociations" class="col-md-12 pl-0 pt-2 strong">
                        Associations
                    </label>
                    <select type="text" id="txtAssociations" class="form-control">
                    </select>
                </div>
                <div class="mb-2 col-md-12">
                    <label for="txtOverview" class="col-md-12 pl-0 pt-2 strong">
                        Overview
                    </label>
                    <textarea id="txtOverview" class="form-control" autocomplete="off"></textarea>
                </div>
            </div>
        </div>

        <div class="accordion hidden">
            <div class="accordion-item">
                <h2 class="accordion-header" id="setupSocialMedia">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#setupSocialMediaPanel" aria-expanded="true" aria-controls="setupSocialMediaPanel">
                        <i class="bi bi-sliders2"></i> &nbsp; Social Media
                    </button>
                </h2>
                <div id="setupSocialMediaPanel" class="accordion-collapse collapse show" aria-labelledby="setupSocialMedia">
                    <div class="accordion-body">
                        <div class="input-group mb-3">
                            <span class="input-group-text sm-facebook"><i class="fab fa-facebook"></i></span>
                            <input type="text" class="form-control" id="txtFacebookUrl" placeholder="Enter Facebook URL">
                        </div>
                        <div class="input-group mb-3">
                            <span class="input-group-text sm-twitter"><i class="fab fa-twitter"></i></span>
                            <input type="text" class="form-control" id="txtTwitterUrl" placeholder="Enter Twitter URL">
                        </div>
                        <div class="input-group mb-3">
                            <span class="input-group-text sm-instagram"><i class="fab fa-instagram"></i></span>
                            <input type="text" class="form-control" id="txtInstagramUrl" placeholder="Enter Instagram URL">
                        </div>
                        <div class="input-group mb-3">
                            <span class="input-group-text sm-linkedin"><i class="fab fa-linkedin"></i></span>
                            <input type="text" class="form-control" id="txtLinkedinUrl" placeholder="Enter Linkedin URL">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="float-end">
        <a href="index.php?page=manage-settings&subpage=slide-show-images" class="btn btn-secondary mb-1">Slideshow</a>
        <a href="index.php?page=change-password" class="btn btn-secondary mb-1">Change Password</a>
        <button class="btn btn-primary mb-1" id="btnUpdateDoctorProfile">Save Changes</button>
    </div>
</section>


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
<!-- Modal -->


<div class="modal fade" id="addPracticelocationModal" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="practicelocationLabel" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Practice Location</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="mb-2 col-md-12">
                        <label for="txtClinicName" class="col-md-12 pl-0 pt-2 strong">
                            Practice location name:
                        </label>
                        <input type="text" id="txtClinicName" class="form-control" autocomplete="off" placeholder="Name">
                    </div>
                    <div class="mb-2 col-md-6">
                        <label for="txtClinicPostalCode" class="col-md-12 pl-0 pt-2 strong">
                            Postal Code:
                        </label>

                        <div class="input-group">
                            <input type="text" id="txtClinicPostalCode" class="form-control" autocomplete="off" placeholder="Postal Code">
                            <span class="input-group-text pointer" id="btnSyncSglocateClinic">
                                <i class="fas fa-sync-alt"></i>
                            </span>
                        </div>
                    </div>
                    <div class="mb-2 col-md-6">
                        <label for="txtClinicCity" class="col-md-12 pl-0 pt-2 strong">
                            City / Location:
                        </label>
                        <select id="txtClinicCity" class="form-control" autocomplete="off" placeholder="City"></select>
                    </div>
                    <div class="mb-2 col-md-12">
                        <label for="txtClinicAddress" class="col-md-12 pl-0 pt-2 strong">
                            Address:
                        </label>
                        <input type="text" id="txtClinicAddress" class="form-control" autocomplete="off" placeholder="Address">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button class="btn btn-primary" id="btnAddClinicSubmit">Add practice location</button>
            </div>
        </div>
    </div>
</div>


<!-- Custom JS -->
<script src='js/custom/user-profile.js?v=<?= $cashClear ?>'></script>

<!-- Custom JS -->