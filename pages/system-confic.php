<div id="gbsfd-body-wrap" class="nav-fixed bg-light page-5 gbsfd-bg-main gbsfd-dashboard-wrap gbsfd-bg-main gbsfd-have-bg gbsfd_dashboard" data-new-gr-c-s-check-loaded="14.1098.0" data-gr-ext-installed="">


  <div class="container ">


    <div class="card  card-raised shadow-10 mt-5 mt-xl-10 mb-5 ">
      <div class="card-body p-4">
        <div class="card-title text-center">
          <h4>System Configuration</h4>
        </div>
        </br>
        <div class="row">
          <!-- system category -->
          <div class="col order-last">
            <h4>Key Category</h4>
          </div>
          <div class="col order-last">
            <input type="text" id="keyCategory" class="form-control" autocomplete="off" placeholder="Key">
          </div>
        </div>
        </br>


        <div class="d-grid gap-0 d-md-flex justify-content-md-end">
          <button class="btn btn-secondary me-ms-2" type="button" onclick="createInputField()"><i class="fa fa-plus" style="font-size:18px"></i></button>
        </div>

        <!-- default card -->
        <div class="card  card-raised shadow-10 mt-5 mt-xl-10 mb-5 ">
          <div class="card-body p-4">
            </br>


            <!-- key name -->
            </br>
            <div class="row">
              <div class="col order-last">
                <h4>Key Name</h4>
              </div>
              <div class="col order-last">
                <input type="text" id="keyname" class="form-control systemConfigurationName" autocomplete="off" placeholder="name">
              </div>
            </div>
            <!-- key end -->



            <!-- key value -->
            </br>
            <div class="row">
              <div class="col order-last">
                <h4>Value</h4>
              </div>
              <div class="col order-last">
                <Textarea type="text" id="value" class="form-control systemConfigurationValue" autocomplete="off" placeholder="value" style="height:150px">
          </textarea>
              </div>
            </div>
            <!-- key end -->

          </div>

          <!-- auto create and delete card -->
        </div>
        <div id="new-card">
        </div>

        <!-- save data in dynamodb -->
        <div class="d-grid gap-0 d-md-flex float-end">
          <button class="btn btn-primary me-ms-2" type="button" id="addSystemConf">ADD</button>
        </div>
      </div>
    </div>
  </div>
</div>
</div>





<!-- Custom JS -->
<script src='js/custom/email-template.js?v=<?= $cashClear ?>'></script>
<script src='js/custom/create-deletecard.js?v=<?= $cashClear ?>'></script>
<!-- Custom JS -->