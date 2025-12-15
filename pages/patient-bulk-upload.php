<div class="card shadow">
    <div class="card-body">
     
    <div style="margin-bottom: 10px; margin-top:5px;">
            <label for="">Choose file : </label>
         </div>
        <div class="row" style="margin-top: 10px;">
            <input type="file" class="form-control" id="patientfileupload" accept=".csv, .xlsx, .xls">
        </div>

        <div class="row hidden"  id="showpatientfile">
        <br>
        <div class="row">
           <div class="col-6">
            <Strong>Mapping</Strong> 
           </div>
           <div class="col-6">
     
           <strong>Destination</strong>
           
           </div>
        </div>
        <hr>
        <br>
        <div class="row">
           <div class="col-6">
            First Name<span class="text-danger">*</span>
           </div>
           <div class="col-6">
     
           <div id="firstname"></div>
           
           </div>
        </div>

        <br>
        <div class="row">
           <div class="col-6">
            Last Name<span class="text-danger">*</span>
           </div>
           <div class="col-6">
           <div id="lastname"></div>
           </div>
        </div>

        <br>
        <div class="row">
           <div class="col-6">
            Email<span class="text-danger">*</span>
           </div>
           <div class="col-6">
           <div id="email"></div>
           </div>
        </div>

      

        <br>
        <div class="row">
           <div class="col-6">
                 Phone Number
           </div>
           <div class="col-6">
           <div id="phone"></div>
           </div>
        </div>

        <br>
        <div class="row">
           <div class="col-6">
                Country
           </div>
           <div class="col-6">
           <div id="country"></div>
           </div>
        </div>

        <br>
        <div class="row">
           <div class="col-6">
                City
           </div>
           <div class="col-6">
           <div id="city"></div>
           </div>
        </div>

        <br>
        <div class="row">
           <div class="col-6">
           Postal Code
           </div>
           <div class="col-6">
           <div id="PostalCode"></div>
           </div>
        </div>

        <br>
        <div class="row">
           <div class="col-6">
           Address
           </div>
           <div class="col-6">
           <div id="Address"></div>
           </div>
        </div>

      

        <br>
        <div class="row">
           <div class="col d-flex justify-content-end">
           <button class='btn btn-primary me-md-2 ' id="updatepatientmaping">Update</button>
           </div>
          
        </div>

    </div>

    </div>
</div>









<!-- Custom JS -->
<script src='js/custom/bulk-upload.js?v=<?= $cashClear ?>'></script>
<!-- Custom JS -->