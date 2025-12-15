<div class="card shadow">
    <div class="card-header">
        <i class="fas fa-file-export text-primary"></i> Export Doctor Contact to Brevo
    </div>
    <div class="card-body">
        <br>
        <div class="row-3 d-flex justify-content-end">
            <button class="btn btn-primary" id="exporttobrevo">Export Doctor Contact</button>
        </div>
        <br>
        <table class="table table-striped ver-center-table" id="doctorexporttable" style="width: 100%;">
            <thead>
                <tr>
                    <th>#</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Phone</th>
                    <th>Email Address</th>
                    <th>Country</th>
                </tr>
            </thead>
            <tbody>
                <?php

                $tableName = 'medpro-users';
                $i = 1;

                // AND #dateAttr BETWEEN :startDate AND :endDate
                $result = $dynamoDb->scan([
                    'TableName' => $tableName,
                    'FilterExpression' => '#attr = :val ',
                    'ExpressionAttributeNames' => [
                        '#attr' => 'userType',
                    ],
                    'ExpressionAttributeValues' => [
                        ':val' => ['S' => 'Doctor'],
                    ],
                ]);

                foreach ($result['Items'] as $item) {
                    $id = $item['id']['S'];
                    $firstName = $item['firstName']['S'];
                    $lastName = $item['lastName']['S'];
                    $phone = $item['phone']['S'];
                    $country = $item['country']['S'];
                    $email = $item['email']['S'];

         
                    if (array_key_exists('brevo', $item)) {
                        $brevo = $item['brevo']['S'];
                        if($brevo == '1'){
                            echo "<tr>";
                            echo "<td>$i</td>";
                            echo "<td>$firstName</td>";
                            echo "<td>$lastName</td>";
                            echo "<td>$phone</td>";
                            echo "<td>$email</td>";
                            echo "<td>$country</td>";
                            echo "</tr>";
                            $i++;
                        }
                 
                    }

      
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Custom JS -->
<script src='js/custom/export-brevo.js?v=<?= $cashClear ?>'></script>
<!-- Custom JS -->