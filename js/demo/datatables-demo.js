// Call the dataTables jQuery plugin
$(document).ready(function() {
  // Initialize DataTable for different possible table IDs
  if ($('#dataTable').length) {
    $('#dataTable').DataTable();
  }
  if ($('#adminsTable').length) {
    $('#adminsTable').DataTable();
  }
  // adminTable and usersTable are initialized directly in their respective pages
  // to allow for custom configurations
});
