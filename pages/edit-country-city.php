<div class="row">
    <div class="col">
        <div id="gbsfd-body-wrap" class="nav-fixed bg-light page-5 gbsfd-bg-main gbsfd-dashboard-wrap gbsfd-bg-main gbsfd-have-bg gbsfd_dashboard" data-new-gr-c-s-check-loaded="14.1098.0" data-gr-ext-installed="">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="">
                        <div class="card card-raised shadow-10 mt-5 mt-xl-10 mb-5">
                            <div class="card-body p-5">

                                <div class="row">
                                    <div class="col">
                                        <div class="row">
                                            <!-- country -->
                                            <div class="col">
                                                <label for="txtCountry" class="col-md-12 pl-0 pt-2 strong">
                                                    Country:
                                                </label>
                                            </div>
                                            <?php
                                            $country = $_GET['country'];
                                            $city = $_GET['city'];
                                            echo '<div class="col">';
                                            echo    "<input type='text' id='txtCountry' class='form-control countrySelector' autocomplete='off' placeholder='Country' value='$country'>";
                                            echo '</div>';
                                            ?>
                                        </div>
                                        <br>
                                        <!-- city -->
                                        <div class="row">
                                            <div class="col">
                                                <label for="txtCity" class="col-md-12 pl-0 pt-2 strong">
                                                    City:
                                                </label>
                                            </div>
                                            <?php
                                            $country = $_GET['country'];
                                            $city = $_GET['city'];
                                            echo '<div class="col">';
                                            echo "<input type='text' id='txtCity' class='form-control ' autocomplete='off' placeholder='City' value ='$city'>
                                            </div>";

                                            echo '</div>
                                        <br>';
                                            // <!-- add button -->

                                            echo '<div class="d-grid gap-2 d-md-flex justify-content-md-center">';
                                            echo "<button class='btn btn-primary me-md-2 updateaddcountrycity' country='$country' city='$city' type='button'>Update</button>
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
        <div class="col">
            <div id="gbsfd-body-wrap" class="nav-fixed bg-light page-5 gbsfd-bg-main gbsfd-dashboard-wrap gbsfd-bg-main gbsfd-have-bg gbsfd_dashboard" data-new-gr-c-s-check-loaded="14.1098.0" data-gr-ext-installed="">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="">
                            <div class="card card-raised shadow-10 mt-5 mt-xl-10 mb-5">
                                <div class="card-body p-5">

                                    <div class="row">
                                        <div class="col">
                                            <div class="col">
                                                <?php

                                                $tableName = 'medpro-country-city';

                                                $result = $dynamoDb->scan([
                                                    'TableName' => $tableName,
                                                ]);

                                                foreach ($result['Items'] as $item) {
                                                    $country = $item['country']['S'];
                                                    $city = $item['city']['S'];

                                                    echo '<div class="col">';
                                                    echo '<div class="row justify-content-center">';
                                                    echo            '<div class="card card-raised shadow-10  mt-xl-10 mb-2">';
                                                    echo                '<div class="card-body p-2">';
                                                    echo    '<div class="row">';
                                                    echo    '<div class="col-6">';
                                                    $data = str_replace(array('["', '"]'), '', $city);
                                                    $datan = str_replace(array('"', '"'), '', $data);
                                                    $newdata = str_replace('","', '', $datan);
                                                    echo    '<div class="col-6">';
                                                    echo    "<p>" . $item['country']['S'] . "</p>";
                                                    echo                '</div>';
                                                    echo    '<div class="col-6">';
                                                    echo    "<p>" .  $newdata . "</p>";
                                                    echo                '</div>';
                                                    echo                '</div>';

                                                    echo    '<div class="col-6">';
                                                    echo    '<div class="col-10">';
                                                    echo                    "<a href='index.php?page=edit-country-city&country=$country&city=$city'>";
                                                    echo '<div class="d-grid gap-2">';

                                                    echo    "<button id='edittemplate' class='btn btn-primary'>Edit</button>";

                                                    echo                '</div>';
                                                    echo '</a>';
                                                    echo                '</div>';

                                                    echo    '<div class="col-10">';

                                                    echo '<div class="d-grid gap-2">';
                                                    echo '<br>';
                                                    echo    "<button class='btn btn-danger deletecountrycity' country=$country city=$city>Delete</button>";
                                                    echo                '</div>';
                                                    echo                '</div>';
                                                    echo                '</div>';
                                                    echo                '</div>';
                                                    echo                '</div>
                                        </div>
                              
                                </div>
                            </div>';
                                                }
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
        </div>



        <!-- Custom JS -->
        <!-- <script src='js/custom/manage-doctors.js?v=<?= $cashClear ?>'></script> -->
        <script src='js/custom/add-country-city.js?v=<?= $cashClear ?>'></script>
        <!-- <script>