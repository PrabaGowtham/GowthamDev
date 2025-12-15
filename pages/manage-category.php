<div class="row">
    <div id="gbsfd-body-wrap" class="nav-fixed bg-light page-5 gbsfd-bg-main gbsfd-dashboard-wrap gbsfd-bg-main gbsfd-have-bg gbsfd_dashboard" data-new-gr-c-s-check-loaded="14.1098.0" data-gr-ext-installed="">
        <div class="container">
            <div class="row justify-content-center">
                <div class="">
                    <div class="card card-raised shadow-10 mt-5 mt-xl-10 mb-5">
                        <div class="card-header background-primary fw-bold">
                            <i class="fa fa-tasks"></i> Manage Doctor Category
                        </div>
                        <div class="card-body p-5">
                            <div class="row">
                                <div class="col-5">
                                    <label for="">Doctor Category Name</label>

                                </div>
                                <div class="col-7">
                                    <div class="card card-raised shadow-10 ">
                                        <input type="text" placeholder="Doctor Category name" id="categoryname" class="form-control">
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
        </div>
    </div>
</div>

<div class="row">
    <div id="gbsfd-body-wrap" class="nav-fixed bg-light page-5 gbsfd-bg-main gbsfd-dashboard-wrap gbsfd-bg-main gbsfd-have-bg gbsfd_dashboard" data-new-gr-c-s-check-loaded="14.1098.0" data-gr-ext-installed="">
        <div class="container">
            <div class="row justify-content-center">
                <div class="">

                    <div class="card-body">
                        <div class="row">
                            <?php

                            $stmt = $db->query("SELECT id, catName, faIcon FROM tbl_categories ORDER BY catName ASC");
                            $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

                            foreach ($categories as $item):
                                $icon  = htmlspecialchars($item['faIcon']);
                                $id    = htmlspecialchars($item['id']);
                                $cname = htmlspecialchars($item['catName']);
                            ?>
                                <div class="col-6">
                                    <div class="row justify-content-center">
                                        <div class="card card-raised shadow-10 mt-xl-10 mb-2">
                                            <div class="card-body p-2">
                                                <div class="row">
                                                    <div class="col-6">
                                                        <div class="col-11">
                                                            <p><strong><?= $cname ?></strong></p>
                                                        </div>
                                                        <div class="col-1">
                                                            <i class="<?= $icon ?> fa" style="font-size:30px"></i>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="col-10">
                                                            <a href="index.php?page=category-edit&icon=<?= urlencode($icon) ?>&id=<?= urlencode($id) ?>&cname=<?= urlencode($cname) ?>">
                                                                <div class="d-grid gap-2">
                                                                    <button class="btn"><i class="fas fa-edit"></i></button>
                                                                </div>
                                                            </a>
                                                        </div>
                                                        <div class="col-10">
                                                            <div class="d-grid gap-2">
                                                                <br>
                                                                <button class="btn deletecat" id="<?= $id ?>">
                                                                    <i class="fa fa-trash" aria-hidden="true" style="color:#FF0000;"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>


</div>


<!-- <div id="gbsfd-body-wrap" class="nav-fixed bg-light page-5 gbsfd-bg-main gbsfd-dashboard-wrap gbsfd-bg-main gbsfd-have-bg gbsfd_dashboard" data-new-gr-c-s-check-loaded="14.1098.0" data-gr-ext-installed="">
    <div class="container">
        <div class="row justify-content-center">
            <div class="">
                <div class="card card-raised shadow-10 mt-5 mt-xl-10 mb-5">
                    <div class="card-body p-5">
                        <div class="row">
                            <div class="col-6">
                                <div class="row">
                                    <div class="col-5">
                                        <label for="">Category Name</label>
                                    </div>
                                    <div class="col-7">
                                        <div class="card card-raised shadow-10 ">
                                            <input type="text" placeholder="Category name" id="categoryname" class="form-control">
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
                                            <option class="fa" value="fa-solid fa-user">&#xf007 user</option>
                                            <option class="fa" value="fa-solid fa-image">&#xf03e image</option>
                                            <option class="fa" value="fa-solid fa-envelope">&#xf0e0 email</option>
                                            <option class="fa" value="fa-solid fa-file">&#xf15b file</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="pt-5 text-center">
                                    <button id="savecat" class="btn btn-primary">Save</button>
                                </div>
                            </div>

                            <div class="col-6">
                                <?php
                                //     $tableName = 'medpro-category';
                                //     $a = 1;
                                //     $result = $dynamoDb->scan([
                                //         'TableName' => $tableName,
                                //     ]);

                                //     foreach ($result['Items'] as $item) {
                                //         $icon = $item['faIcon']['S'];
                                //         $id = $item['catId']['S'];
                                //         $cname =  $item['catName']['S'];
                                //         echo '<div class="col">';
                                //         echo '<div class="row justify-content-center">';
                                //         echo            '<div class="card card-raised shadow-10  mt-xl-10 mb-2">';
                                //         echo                '<div class="card-body p-2">';
                                //         echo    '<div class="row">';
                                //         echo    '<div class="col-6">';

                                //         echo    '<div class="col-6">';
                                //         echo    "<p>" . $item['catName']['S'] . "</p>";
                                //         echo                '</div>';
                                //         echo    '<div class="col-6">';
                                //         echo    "<i class= '$icon fa' style='font-size:30px'> </i>";
                                //         echo                '</div>';
                                //         echo                '</div>';

                                //         echo    '<div class="col-6">';
                                //         echo    '<div class="col-10">';
                                //         echo                    "<a href='index.php?page=category-edit&icon=$icon&id=$id&cname=$cname'>";
                                //         echo '<div class="d-grid gap-2">';

                                //         echo    "<button id='edittemplate' class='btn btn-primary'>Edit</button>";

                                //         echo                '</div>';
                                //         echo '</a>';
                                //         echo                '</div>';

                                //         echo    '<div class="col-10">';

                                //         echo '<div class="d-grid gap-2">';
                                //         echo '<br>';
                                //         echo    "<button class='btn btn-danger deletecat' id=$id>Delete</button>";
                                //         echo                '</div>';
                                //         echo                '</div>';
                                //         echo                '</div>';
                                //         echo                '</div>';
                                //         echo                '</div>
                                //             </div>

                                //     </div>
                                // </div>';
                                //     };
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> -->

<!-- Custom JS -->
<script src='js/custom/manage-category.js?v=<?= $cashClear ?>'></script>
<!-- Custom JS -->