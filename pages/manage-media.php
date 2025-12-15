<!-- left side column -->
<!-- style -->
<style>
    img {
        display: block;
        max-width: 100%;
    }
    .preview {
        overflow: hidden;
        width: 160px; 
        height: 160px;
        margin: 10px;
        border: 1px solid red;
    }
    .modal-lg{
        max-width: 1000px !important;
    }
</style>
<!--style end -->
<div class="container">
    <div class="row">
        <div class="col-5">
            <div class="mb-3">
                <!-- <form method="post" enctype="multipart/form-data"> -->
                    <label for="formFile" class="form-label">Select file</label>
                    <input type="file" class="form-control" id="txCategoryImage" accept=".png,.jpeg,.jpg">

            </div>

            <!-- Modal -->
            <div class="modal fade" id="modal_crop" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Crop Image</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="img-container">
                                <div class="row">
                                    <div class="col-md-8">
                                        <img src="" id="sample_image" />
                                    </div>
                                    <div class="col-md-4">
                                        <div class="preview"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" id="crop_and_upload" class="btn btn-primary">Crop</button>
                            <button type="button" class="btn btn-secondary"  data-bs-toggle="modal" data-dismiss="modal_crop" href="#modal_crop">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>       
            <!-- Modal -->

            <div>
                <div>
                    <label for="formFile" class="form-label">File Type</label>
                    <select class="form-select" id="option">
                        <!-- <option selected value="">---select---</option> -->
                        <option value="image">Image</option>
                        <!-- <option value="pdf">PDF</option> -->
                    </select>
                </div>
                <br>
                <div>
                    <label for="header">
                        File name
                    </label>
                    <input type="text" id="filename" class="form-control" autocomplete="off" placeholder="Name">
                </div>
            </div>
            <br>
            <div>
                <div>
                    <label for="header">
                        Description
                    </label>
                    <textarea type="text" id="description" class="form-control" autocomplete="off" placeholder="Name" style="height: 150px;"></textarea>
                </div>
            </div>
            <br>
            <!-- <a href="#">
                <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                    <button class="btn btn-primary me-md-2" id="uploadbtn" type="button">Upload</button>
                </div>
            </a> -->
            <a href="#">
                <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                    <button class="btn btn-primary me-md-2"  id="uploadbtn">Upload</button>
                </div>
            </a>

            <!-- </form> -->

        </div>
        <div class="col-2">

        </div>
        <?php
        echo '<div class="col-5">';
        $s3 = new Aws\S3\S3Client([
            'version' => 'latest',
            'region' => 'ap-southeast-1',
            'credentials' => [
                'key' => DB_KEY,
                'secret' => DB_SC_KEY,
            ],
        ]);
        $bucket = 'static.medicalprosoftware.com';
        $prefix = 'admin-media/';

        // List objects in the bucket with the specified prefix
        $objects = $s3->getIterator('ListObjects', [
            'Bucket' => $bucket,
            'Prefix' => $prefix,
        ]);

        // Display each image as a HTML image element
        foreach ($objects as $object) {

            $image =  $s3->getObjectUrl($bucket, $object['Key']);
            if ($image == "https://s3.ap-southeast-1.amazonaws.com/static.medicalprosoftware.com/admin-media/") {
            } else {
                echo '<img  src="' . $s3->getObjectUrl($bucket, $object['Key']) . '"/>';
                $imageurl = $s3->getObjectUrl($bucket, $object['Key']);
              //  echo '<input type="text" value=' . $s3->getObjectUrl($bucket, $object['Key']) . ' id="myInput" readonly>';
              echo '<br>';
                echo '<div class="row">';
                echo '<button type="button" class="btn btn-primary" onclick="copyToClipboard(\'' . $imageurl . '\')">Copy</button><span id="msg"></span>';
                echo '<br>';
                echo "<button type='button' class='btn btn-danger' id='deletebtn' image='$imageurl'>Delete</button>";          
                echo '<div>';
                echo '<br>';
            }
        }

        echo '</div>';
        ?>

        <!-- Modal -->
<div class="modal fade" id="cropCatImageModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="cropImageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">Crop Image</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <img src="" id="catImgCropable" class="img-fluid" />
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="btnImageCrop">Crop</button>
            </div>
        </div>
    </div>
</div>



        <!-- Custom JS -->
        <script src='js/custom/manage-media.js?v=<?= $cashClear ?>'></script>