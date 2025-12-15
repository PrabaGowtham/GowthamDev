  <?php
    $id = $_GET['id'];

    $result = $dynamoDb->query([
        'TableName' => 'medpro-blogger',
        'KeyConditionExpression' => 'id = :value',
        'ExpressionAttributeValues' => [
            ':value' => ['S' => $id],
        ],
    ]);

    $items = $result['Items'];

    foreach ($items as $item) {
        // Process the item data
        $category = $item['category']['S'];
        $title = $item['title']['S'];
        $body = $item['body']['S'];
    }
    ?>
  <div class="card shadow">
      <div class="card-header background-primary fw-bold">
          <i class="fas fa-newspaper"></i> Update 
      </div>
      <div class="card-body">
          <br>
          <div>
              <label for="header" class="strong">
                  <strong>Article Title:</strong>
              </label>
              <?php
                echo "<input type='text' id='bloggerhead' class='form-control' autocomplete='off' placeholder='Article Title' value='$title'>";
                ?>

          </div>
          <br>
          <div>
              <label for="header" class="strong">
                  <Strong>Category:</Strong>
              </label>
              <?php
                $catarray = str_replace('[', '', $category);
                $catarray = str_replace(']', '', $catarray);
                $catarray = str_replace('"', '', $catarray);

                $newarray = explode(',', $catarray);

                ?>
              <div class="row">
                  <div class="col-sm-12 col-md-2">
                      <div class="row">
                          <div class="col-1">
                              <?php
                                if (in_array('Association', $newarray) && in_array('Doctor', $newarray) && in_array('Vendors', $newarray) && in_array('Chapters', $newarray) && in_array('Directory', $newarray) && in_array('Patient', $newarray)) {
                                    echo " <input type='checkbox' id='checkall' checked>";
                                } else {
                                    echo "<input type='checkbox' id='checkall'>";
                                }
                                ?>

                          </div>
                          <div class="col">
                              <label for="">All</label>
                          </div>
                      </div>
                  </div>
                  <div class="col-sm-12 col-md-2">
                      <div class="row">
                          <div class="col-1">
                              <?php
                                if (in_array('Association', $newarray)) {
                                    echo "<input type='checkbox' id='association' value='Association' checked>";
                                } else {
                                    echo "<input type='checkbox' id='association' value='Association' >";
                                }
                                ?>
                          </div>
                          <div class="col">
                              <label for="">Association</label>
                          </div>
                      </div>
                  </div>
                  <div class="col-sm-12 col-md-2">
                      <div class="row">
                          <div class="col-1">
                              <?php
                                if (in_array('Doctor', $newarray)) {
                                    echo "<input type='checkbox' id='doctor' value='Doctor' checked>";
                                } else {
                                    echo "<input type='checkbox' id='doctor' value='Doctor'>";
                                }
                                ?>
                          </div>
                          <div class="col">
                              <label for="">Doctor</label>
                          </div>
                      </div>
                  </div>
                  <div class="col-sm-12 col-md-2">
                      <div class="row">
                          <div class="col-1">
                              <?php
                                if (in_array('Patient', $newarray)) {
                                    echo "<input type='checkbox' id='patient' value='Patient' checked>";
                                } else {
                                    echo "<input type='checkbox' id='patient' value='Patient'>";
                                }
                                ?>
                          </div>
                          <div class="col">
                              <label for="">Patient</label>
                          </div>
                      </div>
                  </div>
                  <div class="col-sm-12 col-md-2">
                      <div class="row">
                          <div class="col-1">
                              <?php
                                if (in_array('Vendors', $newarray)) {
                                    echo " <input type='checkbox' id='vendors' value='Vendors' checked>";
                                } else {
                                    echo "<input type='checkbox' id='vendors' value='Vendors'>";
                                }
                                ?>
                          </div>
                          <div class="col">
                              <label for="">Vendors</label>
                          </div>
                      </div>
                  </div>
                  <div class="col-sm-12 col-md-2">
                      <div class="row">
                          <div class="col-1">
                              <?php
                                if (in_array('Directory', $newarray)) {
                                    echo "<input type='checkbox' id='directory' value='Directory' checked>";
                                } else {
                                    echo "<input type='checkbox' id='directory' value='Directory'>";
                                }
                                ?>

                          </div>
                          <div class="col">
                              <label for="">Directory</label>
                          </div>
                      </div>
                  </div>

              </div>
              <?php
                if (in_array('Chapters', $newarray)) {
                    echo " <input type='checkbox' id='chapters' value='Chapters' checked>";
                } else {
                    echo " <input type='checkbox' id='chapters' value='Chapters'>";
                }
                ?>

              <label for="">Chapters/Society</label>
              <!-- <select type="text" id="Category" class="form-control">

          <?php
            // if ($category == 'Doctor') {
            //     echo '          <option value="Doctor" selected>Doctor</option>
            // <option value="Patient">Patient</option>
            // <option value="Both">Doctor & Patient</option>';
            // } else if ($category == 'Patient') {
            //     echo '          <option value="Doctor" >Doctor</option>
            // <option value="Patient" selected>Patient</option>
            // <option value="both">Doctor & Patient</option>';
            // } else {
            //     echo '<option value="Doctor" >Doctor</option>
            // <option value="Patient">Patient</option>
            // <option value="Both" selected>Doctor & Patient</option>';
            // }
            ?>


      </select> -->
          </div>
          <br>

          <?php
            echo "<div id='bloggerbody'>$body</div>";
            ?>
          <script>
              $('#bloggerbody').summernote({
                  placeholder: 'Body',
                  tabsize: 2,
                  height: 200

              });
          </script>
          <br>


          <div class="d-grid gap-2 d-md-flex justify-content-md-center">
              <?php
                echo  "<button class='btn btn-primary me-md-2 updatearticle' id=$id type='button'>Update Article</button>";
                ?>
          </div>
      </div>
  </div>


  <!-- Custom JS -->
  <!-- <script src='js/custom/manage-clinic.js?v=<?= $cashClear ?>'></script> -->
  <script src='js/custom/blogger-tools.js?v=<?= $cashClear ?>'></script>
  <script src='js/custom/blogger-tools-edit.js?v=<?= $cashClear ?>'></script>
  <!-- Custom JS -->