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
                                            <div class="col">

                                                <input type='text' id='txtCountry' class='form-control countrySelector' autocomplete='off' placeholder='Country'>

                                            </div>
                                        </div>
                                        <br>
                                        <!-- city -->
                                        <div class="row">
                                            <div class="col">
                                                <label for="txtCity" class="col-md-12 pl-0 pt-2 strong">
                                                    City:
                                                </label>
                                            </div>
                                            <div class="col">
                                                <input type='text' id='txtCity' class='form-control ' autocomplete='off' placeholder='City'>
                                            </div>
                                        </div>
                                        <br>
                                        <!-- add button -->
                                        <div class="card-footer d-flex justify-content-end">
                                            <button class="btn btn-primary" id="addcountrycity" type="button">ADD</button>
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
    <div class="row">
        <div class="col">
            <div id="gbsfd-body-wrap" class="nav-fixed bg-light page-5 gbsfd-bg-main gbsfd-dashboard-wrap gbsfd-bg-main gbsfd-have-bg gbsfd_dashboard" data-new-gr-c-s-check-loaded="14.1098.0" data-gr-ext-installed="">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="">

                            <div class="card-body p-4">
                                <div class="row">
                                    <div class="col">
                                        <div class="col">

                                            <?php
                                            $sql = "SELECT country, city FROM tbl_country_city";
                                            $stmt = $db->query($sql);
                                            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                            foreach ($rows as $row) {
                                                $country  = htmlspecialchars($row['country']);
                                                $cityJson = $row['city'];
                                                $cityList = json_decode($cityJson, true);

                                                if (empty($cityList)) {
                                                    echo '<div class="col-12 p-1"><div class="row"></div></div>';
                                                    continue;
                                                }

                                                echo '<div class="col-12 p-1">';
                                                echo '<div class="card card-raised shadow-10 mt-xl-10 mb-2" style="width:auto;">';
                                                echo '<div class="card-body p-1">';
                                                echo "<p class='mb-0'><strong>{$country}</strong></p>";
                                                echo '</div>';
                                                echo '<div class="col-12 p-1"><div class="row">';

                                                foreach ($cityList as $cityName) {
                                                    $safeCity = htmlspecialchars($cityName);
                                                    echo "<div class='col-4 ps-5'>{$safeCity} 
                <button class='btn float-end deletecity' 
                        data-city='{$safeCity}' 
                        data-country='{$country}'>
                    <i class='fa fa-trash' aria-hidden='true' style='color:#FF0000;'></i>
                </button>
              </div>";
                                                }

                                                echo '</div></div></div></div>';
                                            }



                                            // echo    '<div class="col-6">';
                                            // echo    '<div class="col-10">';
                                            // echo                    "<a href='index.php?page=edit-country-city&country=$country&city=$newdata'>";
                                            // echo '<div class="d-grid gap-2">';

                                            // echo    "<button id='edittemplate' class='btn btn-primary'>Edit</button>";

                                            // echo                '</div>';
                                            // echo '</a>';
                                            // echo                '</div>';

                                            // echo    '<div class="col-10">';

                                            // '<div class="d-grid gap-2">';
                                            // '<br>';
                                            //     "<button class='btn btn-danger deletecountrycity' country=$country city=$city>Delete</button>";
                                            // echo                '</div>';
                                            // echo                '</div>';
                                            // echo                '</div>';
                                            // echo                '</div>';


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



        <!-- <script>
        $(document).ready(function() {
            $('#btnGetCountry').click(function() {
                var country = $('#txtCountry').val();
                console.log(country);
                $.ajax({
                    type: 'POST',
                    url: 'index.php?page=add-country-city',
                    data: {
                        country: country
                    },
                    success: function(response) {
                        // Handle the response from the server
                    }
                });
            });
        });
    </script> -->


        <!-- Custom JS -->
        <!-- <script src='js/custom/manage-doctors.js?v=<?= $cashClear ?>'></script> -->
        <script src='js/custom/add-country-city.js?v=<?= $cashClear ?>'></script>
        <!-- <script>