<div class="card shadow">
    <div class="card-header background-primary fw-bold">
        <i class="fas fa-newspaper"></i> Create Content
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
                <div class="col-sm-12 col-md-2">
                    <div class="row">
                        <div class="col-1">
                            <input type="checkbox" id="checkall">
                        </div>
                        <div class="col">
                            <label for="">All</label>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-2">
                    <div class="row">
                        <div class="col-1">
                            <input type="checkbox" id="association" value="Association">
                        </div>
                        <div class="col">
                            <label for="">Association</label>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-2">
                    <div class="row">
                        <div class="col-1">
                            <input type="checkbox" id="doctor" value="Doctor">
                        </div>
                        <div class="col">
                            <label for="">Doctor</label>
                        </div>
                    </div>
                </div>

                <div class="col-sm-12 col-md-2">
                    <div class="row">
                        <div class="col-1">
                            <input type="checkbox" id="patient" value="Patient">
                        </div>
                        <div class="col">
                            <label for="">Patient</label>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-2">
                    <div class="row">
                        <div class="col-1">
                            <input type="checkbox" id="vendors" value="Vendors">
                        </div>
                        <div class="col">
                            <label for="">Vendors</label>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-2">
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



        </div>
        <br>
        <div>
            <label for="header" class="strong">
                <Strong>Category:</Strong>
            </label>
            <div class="row">
                <div class="col-sm-12 col-md-2">
                    <div class="row">
                        <div class="col-1">
                            <input type="checkbox" id="updates" value="Updates">
                        </div>
                        <div class="col">
                            <label for="">Updates</label>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-2">
                    <div class="row">
                        <div class="col-1">
                            <input type="checkbox" id="articles" value="Articles">
                        </div>
                        <div class="col">
                            <label for="">Articles</label>
                        </div>
                    </div>
                </div>

                <div class="col-sm-12 col-md-3">
                    <div class="row">
                        <div class="col-1">
                            <input type="checkbox" id="sponsoredArticles" value="sponsoredArticles">
                        </div>
                        <div class="col">
                            <label for="">Sponsored Articles</label>
                        </div>
                    </div>
                </div>

            </div>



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
    toolbar: [
      ["style", ["bold", "italic", "underline", "clear"]],
      ["font", ["strikethrough", "superscript", "subscript"]],
      ["insert", ["fontname"]],
      ["fontsize", ["fontsize"]],
      ["color", ["color"]],
      ["para", ["ul", "ol", "paragraph"]],
      ["height", ["height"]],
      ["insert", ["picture", "video"]],
      ["insert", ["link"]],
      ["view", ["codeview", "fullscreen"]],
    ],
    callbacks: {
      onImageUpload: function (files) {
        uploadDescriptionImage(files[0]);
      },
    },
    placeholder: "Description",
    tabsize: 2,
    height: 200,
    disableResizeImage: true,
    fullscreen: true,
  });

  function uploadDescriptionImage(file) {
  var formData = new FormData();
  formData.append("image", file);

  $.ajax({
    url: "ajax/summernote-Image-upload-description.php",
    type: "POST",
    cache: false,
    processData: false,
    contentType: false,
    data: formData,
    beforeSend: function () {
      $("#mainloader").show();
    },
    success: function (data) {
      const responceData = JSON.parse(data);
      var imageUrl = responceData["imageUrl"];
      $("#mainloader").hide();
      $("#bloggerbody").summernote(
        "pasteHTML",
        "<img src='" + imageUrl + "' style='width:100%'>"
      );
    },
    error: function (data) {
      console.log(data);
      $("#mainloader").hide();
    },
  });
}
        </script>
        <br>


        <div class="d-grid gap-2 d-md-flex justify-content-md-center">
            <button class="btn btn-primary me-md-2" id="addContent" type="button">Add Content</button>
        </div>
    </div>
</div>


<!-- Modal -->
<div class="modal fade" id="cropImageModalUpdate" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="cropImageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                        <div class="modal-header">
                                <h5 class="modal-title" id="staticBackdropLabel">Crop Image</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-0">
                                <img src="" id="imgCropableUpdate" class="img-fluid" />
                        </div>
                        <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="button" class="btn btn-primary" id="btnImageCropUpdate">Crop</button>
                        </div>
                </div>
        </div>
</div>

<script src='js/custom/create-content.js?v=<?= $cashClear ?>'></script>