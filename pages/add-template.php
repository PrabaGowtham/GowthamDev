<div id="gbsfd-body-wrap" class="nav-fixed bg-light page-5 gbsfd-bg-main gbsfd-dashboard-wrap gbsfd-bg-main gbsfd-have-bg gbsfd_dashboard" data-new-gr-c-s-check-loaded="14.1098.0" data-gr-ext-installed="">
    <div class="container">
        <div class="row justify-content-center">
            <div class="">
                <div class="card card-raised shadow-10 mt-5 mt-xl-10 mb-5">
                    <div class="card-body p-5">
                    <div class="row">
                                    <div class="col-5">
                                        <label for="">Select Template Name </label>
                                    </div>
                                    <div class="col-7">
                                        <select class="form-select" id="signupemail">
                                            <option value="" readonly>-- Select --</option>
                                            <option value="doctor-signup-email">Doctor Signup Email</option>
                                            <option value="patient-signup-email">Patient Signup Email</option>
                                            <option value="association-signup-email">Association Signup Email</option>
                                            <option value="patient-activation-email">Patient Activation Email</option>
                                            <option value="doctor-activation-email">Doctor Activation Email</option>
                                            <option value="doctor-appointment-confirmation">Doctor Appointment Confirmation</option>
                                            <option value="patient-appointment-confirmation">Patient Appointment Confirmation</option>
                                            <option value="doctor-bulk-signup-email">Doctor Bulk Signup Email</option>
                                            <option value="patient-bulk-signup-email">Patient Bulk Signup Email</option>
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
                </div>
            </div>
        </div>
    </div>
</div>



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
