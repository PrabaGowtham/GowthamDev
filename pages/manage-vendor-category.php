<div class="row">
    <div class="container">
        <div class="card card-raised shadow-10 mt-5 mt-xl-10 mb-5">
            <div class="card-header background-primary fw-bold">
                <i class="fa fa-tasks"></i> Manage Vendor Category
            </div>
            <div class="card-body p-5">
                <div class="row">
                    <div class="col-5">
                        <label for="">Vendor Category Name</label>

                    </div>
                    <div class="col-7">
                        <div class="card card-raised shadow-10 ">
                            <input type="text" placeholder="Vendor Category name" id="categoryname" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-5">
                        <label for="">select icon</label>
                    </div>
                    <div class="col-7">
                        <select class="form-select fa" id="icons">
                            <option value="" readonly>-- Select --</option>
                            <option class="fa" value="fa-solid fa-user">&#xf007 </option>
                            <option class="fa" value="fa-solid fa-image">&#xf03e </option>
                            <option class="fa" value="fa-solid fa-envelope">&#xf0e0 </option>
                            <option class="fa" value="fa-solid fa-file">&#xf15b </option>
                        </select>
                    </div>
                </div>
                <div class="pt-5 text-center">
                    <button id="savecat" class="btn btn-primary">Save</button>
                </div>
            </div>
        </div>

    </div>

</div>

<div class="row">
    <?php
    $tableName = 'medpro-vendor-category';
    $result = $dynamoDb->scan([
        'TableName' => $tableName,
    ]);

    foreach ($result['Items'] as $item) {
        $catName = $item['catName']['S'];
        $catId = $item['catId']['S'];
    ?>
        <div class="col-sm-12 col-md-6">
            <div class="card card-raised shadow-10  mt-xl-10 mb-5">
                <div class="card-header background-primary fw-bold">
                    <div class="row">
                        <div class="col">
                            <?= $catName ?>
                        </div>
                        <div class="col ">
                            <a class='dropdown-item btn getCategoryId d-flex justify-content-end mt-1' data-bs-toggle='modal' data-bs-target='#addSubCategoryModal' id="<?= $catId ?>"><i class="fa fa-plus-circle" aria-hidden="true"></i> </a>
                        </div>
                    </div>
                </div>
                <div class="card-body pt-3">
                    <?php
                    $subTableName = 'medpro-vendor-subcategory';
                    $searchparams =
                        [
                            'TableName' => $subTableName,
                            'IndexName' => 'categoryId-index',
                            'KeyConditionExpression' => '#column = :value ',
                            'ExpressionAttributeNames' => [
                                '#column' => 'categoryId'
                            ],
                            'ExpressionAttributeValues' => [
                                ':value' => ['S' => $catId],
                            ]

                        ];
                    $searchresult = $dynamoDb->query($searchparams);

                    foreach ($searchresult['Items'] as $items) {
                        $subCatName = $items['subCatName']['S'];
                        $id = $items['id']['S'];
                    ?>
                        <div class="row">
                            <div class="col-sm-6 col-md-6 mt-1">
                                <label for=""><?= $subCatName ?></label>
                            </div>
                            <div class="col-sm-6 col-md-6 d-flex justify-content-end mt-1">
                               <i class="fa fa-trash icons-color btnSubCatDelete" aria-hidden="true"  subcat-id="<?= $id ?>"></i>
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    <?php } ?>
</div>


<!-- Add Sub Category -->
<div class="modal fade" id="addSubCategoryModal" aria-hidden="true" aria-labelledby="subCategory" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="subCategory">Add Sub Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="categoryId" class="form-control">
                <div class="row mt-1">
                    <div class="col-sm-6 col-sm-6">
                        <label for="" class="col-md-12 pl-0  strong">
                            Category Name
                        </label>
                    </div>
                    <div class="col-sm-6 col-sm-6 input-group">
                        <input type="text" class="form-control" id="subCategoryName">
                    </div>
                </div>
            </div>
            <div class="modal-footer">

                <!-- add button -->
                <a href="#">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button class="btn btn-primary me-md-2" id="btnAddSubCategory" type="button">Add Category</button>
                    </div>
                </a>
                <a class="btn btn-secondary" data-bs-toggle="modal" href="#practicelocation" role="button">Cancel</a>
            </div>

        </div>

    </div>
</div>



<!-- Custom JS -->
<script src='js/custom/manage-vendor-category.js?v=<?= $cashClear ?>'></script>
<!-- Custom JS -->