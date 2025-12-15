<div class="row">
        <div id="gbsfd-body-wrap" class="nav-fixed bg-light page-5 gbsfd-bg-main gbsfd-dashboard-wrap gbsfd-bg-main gbsfd-have-bg gbsfd_dashboard" data-new-gr-c-s-check-loaded="14.1098.0" data-gr-ext-installed="">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="">
                        <div class="card card-raised shadow-10 mt-5 mt-xl-10 mb-5">
                        <div class="card-header background-primary fw-bold">
                            <i class="fa fa-tasks"></i> Manage Vendor Category 
                        </div>
                            <div class="card-body p-5">
                                <div class="row">
                                    <div class="col">
                                        <?php
                                        $icon = $_GET['icon'];
                                        $cid = $_GET['id'];
                                        $cname = $_GET['cname'];

                                        echo '<div class="row">
                                <div class="col-5">
                                    <label for="">Category Name</label>
                                </div>';
                                        echo    '<div class="col-7">
                                    <div class="card card-raised shadow-10">';
                                        echo            "<input type='text' placeholder='Category name' id='categoryname' class='form-control' value='$cname'>";
                                        echo            "<input type='hidden' placeholder='Category name' id='catid' class='form-control' value='$cid'>";
                                        echo       '</div>
                                </div>
                            </div>';

                                        if ($icon == 'fa-solid fa-user') {
                                            echo  '<div class="row">
                                <div class="col-5">
                                    <label for="">select icon</label>
                                </div>
                                <div class="col-7">
                                    <select class="form-select fa" id="icons">
                                        <option value="" readonly>-- Select --</option>
                                        <option class="fa" value="fa-solid fa-user" selected>&#xf007 </option>
                                        <option class="fa" value="fa-solid fa-image">&#xf03e </option>
                                        <option class="fa" value="fa-solid fa-envelope">&#xf0e0 </option>
                                        <option class="fa" value="fa-solid fa-file">&#xf15b </option>
                                    </select>
                                </div>
                            </div>';
                                        } else if ($icon == 'fa-solid fa-image') {
                                            echo  '<div class="row">
                                <div class="col-5">
                                    <label for="">select icon</label>
                                </div>
                                <div class="col-7">
                                    <select class="form-select fa" id="icons">
                                        <option value="" readonly>-- Select --</option>
                                        <option class="fa" value="fa-solid fa-user" >&#xf007 </option>
                                        <option class="fa" value="fa-solid fa-image" selected>&#xf03e </option>
                                        <option class="fa" value="fa-solid fa-envelope">&#xf0e0 </option>
                                        <option class="fa" value="fa-solid fa-file">&#xf15b </option>
                                    </select>
                                </div>
                            </div>';
                                        } else if ($icon == 'fa-solid fa-envelope') {
                                            echo  '<div class="row">
                                <div class="col-5">
                                    <label for="">select icon</label>
                                </div>
                                <div class="col-7">
                                    <select class="form-select fa" id="icons">
                                        <option value="" readonly>-- Select --</option>
                                        <option class="fa" value="fa-solid fa-user" >&#xf007 </option>
                                        <option class="fa" value="fa-solid fa-image" >&#xf03e </option>
                                        <option class="fa" value="fa-solid fa-envelope" selected>&#xf0e0 email</option>
                                        <option class="fa" value="fa-solid fa-file">&#xf15b </option>
                                    </select>
                                </div>
                            </div>';
                                        } else {
                                            echo  '<div class="row">
                                <div class="col-5">
                                    <label for="">select icon</label>
                                </div>
                                <div class="col-7">
                                    <select class="form-select fa" id="icons">
                                        <option value="" readonly>-- Select --</option>
                                        <option class="fa" value="fa-solid fa-user" >&#xf007 </option>
                                        <option class="fa" value="fa-solid fa-image" >&#xf03e </option>
                                        <option class="fa" value="fa-solid fa-envelope" >&#xf0e0 </option>
                                        <option class="fa" value="fa-solid fa-file" selected>&#xf15b </option>
                                    </select>
                                </div>
                            </div>';
                                        }


                                        echo '<div class="pt-5 text-center">';
                                        echo  "<button id='$cid' class='btn btn-primary updatecat'>Save</button>
                        </div>";
                                        ?>


                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div id="gbsfd-body-wrap" class="nav-fixed bg-light page-5 gbsfd-bg-main gbsfd-dashboard-wrap gbsfd-bg-main gbsfd-have-bg gbsfd_dashboard" data-new-gr-c-s-check-loaded="14.1098.0" data-gr-ext-installed="">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="">
                        <div class="card-body ">
                            <div class="row">
                       
                                    <?php
                                    $tableName = 'medpro-vendor-category';
                                    $a = 1;
                                    $result = $dynamoDb->scan([
                                        'TableName' => $tableName,
                                    ]);

                                    foreach ($result['Items'] as $item) {
                                        $icon = $item['faIcon']['S'];
                                        $id = $item['catId']['S'];
                                        $cname =  $item['catName']['S'];
                                        echo '<div class="col-6">';
                                        echo '<div class="row justify-content-center">';
                                        echo            '<div class="card card-raised shadow-10  mt-xl-10 mb-2">';
                                        echo                '<div class="card-body p-2">';
                                        echo    '<div class="row">';
                                        echo    '<div class="col-6">';

                                        echo    '<div class="col-11">';
                                        echo    "<p><strong>" . $item['catName']['S'] . "</strong></p>";
                                        echo                '</div>';
                                        echo    '<div class="col-1">';
                                        echo    "<i class= '$icon fa' style='font-size:30px'> </i>";
                                        echo                '</div>';
                                        echo                '</div>';

                                        echo    '<div class="col-6">';
                                        echo    '<div class="col-10">';

                                        echo  "<a href='index.php?page=vendor-category-edit&icon=$icon&id=$id&cname=$cname'>";
                                        echo '<div class="d-grid gap-2">';
                                        echo "<button class='btn'><i class='fas fa-edit'></i></button>";
                                        echo                '</div>';
                                        echo '</a>';
                                        echo                '</div>';

                                        echo    '<div class="col-10">';

                                        echo '<div class="d-grid gap-2">';
                                        echo '<br>';
                                        echo "<button class='btn  deletecat'id=$id><i class='fa fa-trash '  aria-hidden='true' style='color:#FF0000;'></i></button>";
                                        echo                '</div>';
                                        echo                '</div>';
                                        echo                '</div>';
                                        echo                '</div>';
                                        echo                '</div>
                                        </div>
                              
                                </div>
                            </div>';
                                    };
                                    ?>
                          
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>







<!-- Custom JS -->
<script src='js/custom/manage-vendor-category.js?v=<?= $cashClear ?>'></script>
<!-- Custom JS -->