<?php
//GET EMAIL TEMPLATE DATA - START
$tname = $_GET['tname'];

try {
    $sql = "SELECT templateName, subject, body FROM tbl_email_template WHERE templateName = :templateName";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':templateName', $tname, PDO::PARAM_STR);
    $stmt->execute();
    $results = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    $results = false;
}
//GET EMAIL TEMPLATE DATA - END
?>

<div id="gbsfd-body-wrap" class="nav-fixed bg-light page-5 gbsfd-bg-main gbsfd-dashboard-wrap gbsfd-bg-main gbsfd-have-bg gbsfd_dashboard" data-new-gr-c-s-check-loaded="14.1098.0" data-gr-ext-installed="">
    <div class="container">
        <div class="row justify-content-center">
            <div class="">
                <div class="card card-raised shadow-10 mt-5 mt-xl-10 mb-5">
                    <div class="card-header bg-primary text-light strong">
                        <i class="fa fa-envelope" aria-hidden="true"></i> Update Email Template
                    </div>
                    <div class="card-body p-5">

                    <input type="hidden" class="form-control" id="emailTemplateName" value="<?php echo $tname;?>">

                        <div class="row">
                            <?php
                            echo '<div class="row">';
                            echo  '<div class="col-5">';
                            echo        '<label for="">Email Subject </label>';
                            echo    '</div>';
                            echo    '<div class="col-7">';
                            echo        '<div class="card card-raised shadow-10 ">';
                            if ($results) {
                                $subject = htmlspecialchars($results['subject']);
                                echo "<input type='text' placeholder='subject here' id='emailsubject' class='form-control' value='$subject'>";
                            }

                            echo        '</div>';
                            echo    '</div>';
                            echo '</div>';


                            if ($results) {
                                echo '<div id="emailbody">' . htmlspecialchars($results['body']) . '</div>';
                            }
                            ?>
                            <div class="pt-5 text-center">
                                <button id="updatetemplate" class="btn btn-primary ">update Template</button>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
        </div>

        <style>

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