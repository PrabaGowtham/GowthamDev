<div class="row d-flex justify-content-end mt-3">
    <div class="col">
        <a href="index.php?page=analyze-with-powerbi">
            <button class="btn btn-primary">Analyze with PowerBI</button>
        </a>
    </div>
</div>
<?php

require_once './config.php';
$a = 1;
$tableName = 'medpro-users';

$result = $dynamoDb->scan([
    'TableName' => $tableName,
]);

echo '<div id="chartContainer" style="height: 370px; width: 100%;"></div>';
echo '</br>';
echo '</br>';
echo '<div id="newchartContainer" style="height: 370px; width: 100%;"></div>';
echo '</br>';
echo '</br>';
echo '<div id="mainSpecialization" style="height: 370px; width: 100%;"></div>';
echo '<br>';
echo '<br>';
echo '<div>';
echo '<h1 class="text-center"></h1>';
echo '<table class="table table-striped" id="viewtable">';
echo '<thead>
         <tr>
             <th>#</th>
             <th>Name</th>
             <th>address</th>
             <th>country</th>
             <th>userType</th>
         </tr>
     </thead>';
echo '<tbody>';
foreach ($result['Items'] as $item) {

    $id = $item['id']['S'];
    $firstName = $item['firstName']['S'];
    $address = $item['address']['S'];
    echo '<tr>';
    echo '<td>' .  $a++ . '</td>';
    echo '<td>' . $item['firstName']['S'] . '</td>';
    echo '<td>' . $item['address']['S'] . '</td>';
    echo '<td>' . $item['country']['S'] . '</td>';
    echo '<td>' . $item['userType']['S'] . '</td>';

    echo '</tr>';
}

echo '</tbody>';

echo '</table>';
echo '</div>';

foreach ($result['Items'] as $item) {
    $totalcount = $result['Count'];
    $usertype[] = [$item['userType']['S']];
    $signup_country[] = [$item['country']['S']];
    $check[] = [$item['mainSpecialization']['S']];
}


//bar chart 
$superadmin_count = 'superAdmin';
$super_count = 0;
foreach ($usertype as $value) {
    if ($value[0] == $superadmin_count) {
        $super_count++;
    }
}
$doctor_count = 'Doctor';
$doc_count = 0;
foreach ($usertype as $value) {
    if ($value[0] == $doctor_count) {
        $doc_count++;
    }
}
$staffAdmin_count = 'staffAdmin';
$sta_count = 0;
foreach ($usertype as $value) {
    if ($value[0] == $staffAdmin_count) {
        $sta_count++;
    }
}
$associateAdmin_count = 'associateAdmin';
$as_count = 0;
foreach ($usertype as $value) {
    if ($value[0] == $associateAdmin_count) {
        $as_count++;
    }
}

$patient_count = 'Patient';
$p_count = 0;
foreach ($usertype as $value) {
    if ($value[0] == $patient_count) {
        $p_count++;
    }
}

$dataPoints = array(
    array("label" => $doctor_count, "y" => $doc_count),
    array("label" => $superadmin_count, "y" => $super_count),
    array("label" => $staffAdmin_count, "y" => $sta_count),
    array("label" => $associateAdmin_count, "y" => $as_count),
    array("label" => $patient_count, "y" => $p_count),
);

//pie chart 
$Philippines = 'Philippines';
$Philippines_count = 0;
foreach ($signup_country as $value) {
    if ($value[0] == $Philippines) {
        $Philippines_count++;
    }
}
$Singapore = 'Singapore';
$Singapore_count = 0;
foreach ($signup_country as $value) {
    if ($value[0] == $Singapore) {
        $Singapore_count++;
    }
}
$country1percentage = ($Philippines_count / $totalcount) * 100;
$country2centage = ($Singapore_count / $totalcount) * 100;

$dataPointspie = array(
    array("label" => $Philippines, "y" => $country1percentage),
    array("label" => $Singapore, "y" => $country2centage),
);

//pie chart specialization
$dermatology = 'dermatology';
$dermatology_count = 1;
foreach ($check as $value) {
    // print_r($value[0]);
    $data = str_replace(array('["', '"]'), '', $value[0]);
    $newdata = str_replace('","', '', $data);
    if ($newdata == $dermatology) {
        $dermatology_count++;
    }
}
$cardiology = 'cardiology';
$cardiology_count = 1;
foreach ($check as $value) {
    $data = str_replace(array('["', '"]'), '', $value[0]);
    $newdata = str_replace('","', '', $data);
    if ($newdata == $cardiology) {
        $cardiology_count++;
    }
}
$general = 'general-surgery';
$general_count = 1;
foreach ($check as $value) {
    $data = str_replace(array('["', '"]'), '', $value[0]);
    $newdata = str_replace('","', '', $data);
    if ($newdata == $general) {
        $general_count++;
    }
}
$dentistry = 'general-dentistry';
$dentistry_count = 1;
foreach ($check as $value) {
    $data = str_replace(array('["', '"]'), '', $value[0]);
    $newdata = str_replace('","', '', $data);
    if ($newdata == $dentistry) {
        $dentistry_count++;
    }
}
$medicine = 'general-medicine';
$medicine_count = 1;
foreach ($check as $value) {
    $data = str_replace(array('["', '"]'), '', $value[0]);
    $newdata = str_replace('","', '', $data);
    if ($newdata == $medicine) {
        $medicine_count++;
    }
}
$family = 'family-medicine';
$family_count = 1;
foreach ($check as $value) {
    $data = str_replace(array('["', '"]'), '', $value[0]);
    $newdata = str_replace('","', '', $data);
    if ($newdata == $family) {
        $family_count++;
    }
}
$otolaryngology = 'ent-otolaryngology';
$otolaryngology_count = 1;
foreach ($check as $value) {
    $data = str_replace(array('["', '"]'), '', $value[0]);
    $newdata = str_replace('","', '', $data);
    if ($newdata == $otolaryngology) {
        $otolaryngology_count++;
    }
}
$urology = 'urology';
$urology_count = 1;
foreach ($check as $value) {
    $data = str_replace(array('["', '"]'), '', $value[0]);
    $newdata = str_replace('","', '', $data);
    if ($newdata == $urology) {
        $urology_count++;
    }
}
$obstetrics = 'obstetrics-gynecology';
$obstetrics_count = 1;
foreach ($check as $value) {
    $data = str_replace(array('["', '"]'), '', $value[0]);
    $newdata = str_replace('","', '', $data);
    if ($newdata == $obstetrics) {
        $obstetrics_count++;
    }
}
$dermatology_count_per = ($dermatology_count / $totalcount) * 100;
$cardiology_count_per = ($cardiology_count / $totalcount) * 100;
$general_count_per = ($general_count / $totalcount) * 100;
$dentistry_count_per = ($dentistry_count / $totalcount) * 100;
$medicine_count_per = ($medicine_count / $totalcount) * 100;
$family_count_per = ($family_count / $totalcount) * 100;
$otolaryngology_count_per = ($otolaryngology_count / $totalcount) * 100;
$urology_count_per = ($urology_count / $totalcount) * 100;
$obstetrics_count_per = ($obstetrics_count / $totalcount) * 100;

$dataPointspie2 = array(
    array("label" => $dermatology, "y" => $dermatology_count_per),
    array("label" => $cardiology, "y" => $cardiology_count_per),
    array("label" => $general, "y" => $general_count_per),
    array("label" => $dentistry, "y" => $dentistry_count_per),
    array("label" => $medicine, "y" => $medicine_count_per),
    array("label" => $family, "y" => $family_count_per),
    array("label" => $otolaryngology, "y" => $otolaryngology_count_per),
    array("label" => $urology, "y" => $urology_count_per),
    array("label" => $obstetrics, "y" => $obstetrics_count_per),
);
?>

<script>
    window.onload = function() {


        var chart = new CanvasJS.Chart("chartContainer", {
            animationEnabled: true,
            exportEnabled: true,
            theme: "light1", // "light1", "light2", "dark1", "dark2"
            title: {
                text: "Signup users records"
            },
            subtitles: [{
                text: "Medicalpro"
            }],
            axisY: {
                includeZero: true
            },
            data: [{
                type: "column", //change type to bar, line, area, pie, etc
                //indexLabel: "{y}", //Shows y value on all Data Points
                indexLabelFontColor: "#5A5757",
                indexLabelPlacement: "outside",
                dataPoints: <?php echo json_encode($dataPoints, JSON_NUMERIC_CHECK); ?>
            }]
        });
        chart.render();

        var chart = new CanvasJS.Chart("newchartContainer", {
            animationEnabled: true,
            exportEnabled: true,
            title: {
                text: "Signup Users records"
            },
            subtitles: [{
                text: "Medicalpro"
            }],
            data: [{
                type: "pie",
                yValueFormatString: "#,##0.00\"%\"",
                indexLabel: "{label} ({y})",
                dataPoints: <?php echo json_encode($dataPointspie, JSON_NUMERIC_CHECK); ?>
            }]
        });
        chart.render();

        var chart = new CanvasJS.Chart("mainSpecialization", {
            animationEnabled: true,
            exportEnabled: true,
            title: {
                text: "Specialization records"
            },
            subtitles: [{
                text: "Medicalpro"
            }],
            data: [{
                type: "pie",
                yValueFormatString: "#,##0.00\"%\"",
                indexLabel: "{label} ({y})",
                dataPoints: <?php echo json_encode($dataPointspie2, JSON_NUMERIC_CHECK); ?>
            }]
        });
        chart.render();

    }
    //table content view
    $(document).ready(function() {
        $('#viewtable').DataTable();
    });
</script>