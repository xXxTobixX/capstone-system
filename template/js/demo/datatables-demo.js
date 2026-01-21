// Call the dataTables jQuery plugin
$(document).ready(function() {
  // Initialize DataTable for different possible table IDs
  if ($('#dataTable').length) {
    $('#dataTable').DataTable();
  }
  if ($('#adminsTable').length) {
    $('#adminsTable').DataTable();
  }
});
