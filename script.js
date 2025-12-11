$(document).ready(function() {
    $('#registrationForm').on('submit', function(e) {
        // Prevent the default form submission (which reloads the page)
        e.preventDefault();

        // Get all form data
        var formData = $(this).serialize();

        // UI Feedback during submission
        $('#resultContainer').html('').addClass('hidden');
        $('#submitBtn').text('Processing...').prop('disabled', true);

        // AJAX request to send data to PHP
        $.ajax({
            type: 'POST',
            url: 'process.php', // Target PHP script
            data: formData,
            dataType: 'html', // Expecting HTML output from PHP
            success: function(response) {
                // Insert the formatted HTML result from PHP into the container
                $('#resultContainer').html(response).removeClass('hidden');
                
                // Clear the form fields
                $('#registrationForm')[0].reset();
            },
            error: function() {
                alert('An unexpected error occurred during the submission.');
            },
            complete: function() {
                // Reset the button state
                $('#submitBtn').text('Register').prop('disabled', false);
            }
        });
    });
});
