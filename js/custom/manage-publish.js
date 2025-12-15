$(document).ready(function(){
    $('#viewUpdatesTable').DataTable({
        scrollX: true,
        scrollCollapse: true,
        Response: false,
        paging: true,
        fixedColumns: false,
    });
    $('#viewArticleTable').DataTable({
        scrollX: true,
        scrollCollapse: true,
        Response: false,
        paging: true,
        fixedColumns: false,
    });
    $('#viewSponsorArticleTable').DataTable({
        scrollX: true,
        scrollCollapse: true,
        Response: false,
        paging: true,
        fixedColumns: false,
    });
})