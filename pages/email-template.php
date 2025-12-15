<div class="container-fuild">
    <div class="card shadow w-100">
        <div class="card-body">
            <!-- <a href="index.php?page=add-template">
                <button class="btn btn-primary "><i class="fa fa-plus" aria-hidden="true"></i> Add Template</button>
            </a> -->

                <table class="table table-striped " id='tblEmailTemp'>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Template</th>
                            <th>Subject</th>
                            <!-- <th>Body</th> -->
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        $a = 1;
                        $stmt = $db->prepare("SELECT templateName, body, subject FROM tbl_email_template ORDER BY templateName");
                        $stmt->execute();
                        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

                        foreach ($result as $item) {

                            $tname = $item['templateName'];
                            $body = $item['body'];
                            $subject = $item['subject'];
                            $newtname = str_replace('-' , ' ', $tname);
                            $content = "<p style='text-align: justify;'>$body</p>";
                            echo "<tr>";
                            echo        "<td>$a</td>";
                            echo            "<td><strong>$newtname</strong></td>";
                            echo            "<td>$subject</td>";
                            // echo            "<td>$content</td>";
                            echo            "<td>";
                            echo                "<button type='button' class='btn btn-primary dropdown-toggle' data-bs-toggle='dropdown' aria-expanded='false'>
                                                             Action
                                            </button>";
                            echo            "<ul class='dropdown-menu'>";
                            echo                "<li><a  class='dropdown-item ' href='index.php?page=email-template-edit&tname=$tname&subject=$subject'>Edit</a></li>";
                            echo                "<li><a class='dropdown-item deletetemplate' href='#' temname='$tname'>Delete</a></li>";
                            echo            "</ul>";
                            echo         "</td>";
                            echo  "</tr>";
                            $a++;
                        }

                        ?>
                    </tbody>
                </table>
        </div>
    </div>
</div>


<div class="modal fade" id="mailbodyshow" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="practicelocationLabel" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Information</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                </div>
            </div>
            <div class="modal-footer">
            </div>
        </div>
    </div>
</div>


<!-- Custom JS -->
<script src='js/custom/email-template.js?v=<?= $cashClear ?>'></script>
<!-- Custom JS -->