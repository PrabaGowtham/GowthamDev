<?php
$resultReminder = $dynamoDb->getItem([
    'TableName' => 'medpro-reminder-template',
    'Key' => [
        'templateName' => ['S' => '1-days-renewal-reminder']
    ]
]);

if (isset($resultReminder['Item'])) {
    $userRetrieve = $resultReminder['Item'];
} else {
    $userRetrieve = array();
}

if (count($userRetrieve) > 0) {
    $body = $userRetrieve['body']['S'];
    $subject = $userRetrieve['subject']['S'];

    if (array_key_exists('defaultNote', $userRetrieve)) {
        $defaultNote = $userRetrieve['defaultNote']['S'];
    } else {
        $defaultNote = '';
    }
} else {
    $body = '';
    $subject = '';
    $defaultNote = '';
}
?>
<div class="card shadow">
    <div class="card-header text-light bg-primary">
        <i class="bi bi-envelope-fill"></i> Create Reminder Template
    </div>
    <div class="card-body">
        <div class="row mt-3">
            <div class="col">
                <label for="" class="fw-bold">Email Subject</label>
            </div>
            <div class="col">
                <input type="text" class="form-control" id="txt1DaysSubject" value="<?= $subject ?>">
            </div>
        </div>

        <div class="row mt-3">
            <label for="" class="mt-3 fw-bold">Email Body</label>
            <textarea id="txt1DaysEmailBody" class="form-control mt-3 "><?= $body ?></textarea>
        </div>

        <div class="row mt-3">
            <label for="" class="mt-3 fw-bold">Default Notes</label>
            <textarea id="txt1DaysDefaultNote" class="form-control mt-3 "><?= $defaultNote ?></textarea>
        </div>

        <div class="row-2 d-flex justify-content-end mt-3">
            <button class="btn btn-primary" id="btnSave1DaysEmailTemplate">Save</button>
        </div>
    </div>
</div>

<!-- Custom JS -->
<script src='/js/custom/email-template-reminder.js?v=<?= $cashClear ?>'></script>
<!-- Custom JS -->