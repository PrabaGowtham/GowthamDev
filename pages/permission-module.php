<div class="container">
    <div class="row">
        <!-- add permission function -->
        <div class="col-xxl-6 col-md-4">
            <div class="card info-card system-card pt-3 pb-0 ">
                <div class="card-body">
                    <div class="row">
               
                            <?php

                            $tableName = 'medpro-users';
                            $result = $dynamoDb->scan([
                                'TableName' => $tableName,
                                'FilterExpression' => '#attr = :val2', // filter expression
                                'ExpressionAttributeNames' => ['#attr' => 'userType'], // attribute name placeholders
                                'ExpressionAttributeValues' => [':val2' => ['S' => 'staffAdmin']],
                            ]);

                            echo '<div>';
                            echo '<p>Select User</p>';
                            echo '<select id="userid" class="form-control" >';
                            echo  '<option value=""readonly>-- Select --</option>';
                            foreach ($result['Items'] as $item) {
                                echo   "<option value=" . $item['id']['S'] .  ">" . $item['firstName']['S'] . "</option>";
                            }
                            echo '</select>';
                            echo '</div>';

                            echo '<br>';

                            ?>
                      
                    </div>


                </div>


            </div>
        </div>

        <!-- view user permission -->
        <div class="col-xxl-6 col" id="testing">
            <div class="card info-card system-card pt-3 pb-0 " id="">
                <div class="card-body">
                    <div>
                        <p>User Permissions</p>
                        <div style="border: solid black 1px;">
                        </div>
                        <br>
                        <p>Select Modules</p>
                        <div style="border: solid black 1px; height:300px">
                            <div class="container">
                                <div class="row">
                                    <!-- module data -->
                                    <div class="col-6">
                                        <br>
                                        <p>Module</p>
                                        <div class="form-check">               
                                            <input class="form-check-input" type="checkbox" value="doctor" id="managedoctor" >
                                            <label class="form-check-label" for="managedoctor">
                                                Manage Doctor
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="practice" id="practicelocation">
                                            <label class="form-check-label" for="practicelocation">
                                                Manage Practice location
                                            </label>
                                        </div>
                                        <br>
                                    </div>
                                    <!-- permissions -->
                                    <div class="col-6">
                                        <br>
                                        <p>Permissions</p>
                                        <div id="multiselectionpermission"></div>
                                        <select id="multi-select" name="select" multiple="multiple">
                                            <option value="View">View</option>
                                            <option value="Edit">Edit</option>
                                            <option value="Delete">Delete</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid gap-5 d-md-flex justify-content-md-center" style="margin: 70px;">
                                <a href="#">
                                    <button id="permisionstart" class="btn btn-primary me-md-2" type="button"><i class="fas fa-user-secret" style="font-size:18px"></i> Permission</button>
                                </a>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>



    </div>
</div>



<!-- customjs -->
<script src='js/custom/permission-module.js?v=<?= $cashClear ?>'></script>
<!-- customjs -->