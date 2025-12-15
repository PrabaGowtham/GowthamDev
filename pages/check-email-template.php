
<div id="gbsfd-body-wrap" class="nav-fixed bg-light page-5 gbsfd-bg-main gbsfd-dashboard-wrap gbsfd-bg-main gbsfd-have-bg gbsfd_dashboard" data-new-gr-c-s-check-loaded="14.1098.0" data-gr-ext-installed="">
    <div class="container">
        <div class="row justify-content-center">
            <div class="">
                <div class="card card-raised shadow-10 mt-5 mt-xl-10 mb-5">
                    <div class="card-body p-5">
                        <div class="row">
                            <div class="col">
                                <div class="row">
                                    <div class="col-5">
                                        <label for="">Select Template Name </label>
                                    </div>
                                    <div class="col-7">
                                        <select class="form-select" id="signupemail">
                                            <option value="" readonly>-- Select --</option>
                                            <option value="Doctor signup email">Doctor Signup Email</option>
                                            <option value="Patient signup email">Patient Signup Email</option>
                                            <option value="Association signup email">Association Signup Email</option>
                                            <option value="patient activation email">Patient Activation Email</option>
                                            <option value="doctor activation email">Doctor Activation Email</option>
                                        </select>
                                    </div>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col-5">
                                        <label for="">Email Subject </label>
                                    </div>
                                    <div class="col-7">
                                        <div class="card card-raised shadow-10 ">
                                            <input type="text" placeholder="subject here" id="emailsubject" class="form-control">
                                        </div>
                                    </div>
                                </div>
                                <div id="emailbody" style="color: black;"></div>
                                <div class="pt-5 text-center">
                                    <button id="addtemplate" class="btn btn-primary ">Add Template</button>
                                </div>
                            </div>
                            <div class="col">
                                <?php
                                $tableName = 'medpro-email-template';
                                $a = 1;
                                $result = $dynamoDb->scan([
                                    'TableName' => $tableName,
                                ]);

                                foreach ($result['Items'] as $item) {
                                    $tname = $item['templateName']['S'];
                                    $temname = $item['templateName']['S'];
                                    $subject = $item['subject']['S'];
                                    $body = $item['body']['S'];

                                    echo '<div class="col">';
                                    echo '<div class="row justify-content-center">';
                                    echo            '<div class="card card-raised shadow-10  mt-xl-10 mb-2">';
                                    echo                '<div class="card-body p-2">';
                                    echo    '<div class="row">';
                                    echo    '<div class="col-6">';

                                    echo    '<div class="col">';
                                    echo                    "<p>" . $item['templateName']['S'] . "</p>";
                                    echo                '</div>';
                                    echo    '<div class="col">';
                                    echo                    "<p>" . $item['subject']['S'] . "</p>";
                                    echo                '</div>';
                                    echo                '</div>';

                                    echo    '<div class="col-6">';
                                    echo    '<div class="col-10">';
                                    echo                    "<a href='index.php?page=email-template-edit&tname=$tname&subject=$subject&body=$body'>";
                                    echo '<div class="d-grid gap-2">';

                                    echo                        "<button id='edittemplate' class='btn btn-primary'>Edit</button>";

                                    echo                '</div>';
                                    echo '</a>';
                                    echo                '</div>';

                                    echo    '<div class="col-10">';

                                    echo '<div class="d-grid gap-2">';
                                    echo '<br>';
                                    echo    "<button class='btn btn-danger deletetemplate' temname='$temname'>Delete</button>";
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

    <style>
        .no-border {
            border: 0;
            box-shadow: none;

        }
    </style>

    <script>
        $('#emailbody').summernote({
            placeholder: 'Body',
            tabsize: 2,
            height: 200

        });
    </script>



    <!-- Custom JS -->
    <script src='js/custom/email-template.js?v=<?= $cashClear ?>'></script>
    <!-- Custom JS -->