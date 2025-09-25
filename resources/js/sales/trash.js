import Swal from 'sweetalert2';

$(document).ready(function() {
    function handleFormSubmission(form, successMessage, errorMessage) {
        var url = form.attr('action');
        var data = form.serialize();

        $.ajax({
            type: 'POST',
            url: url,
            data: data,
            success: function(response) {
                form.closest('tr').remove();
                Swal.fire(
                    'Success!',
                    successMessage,
                    'success'
                );
            },
            error: function(response) {
                Swal.fire(
                    'Error!',
                    errorMessage,
                    'error'
                );
            }
        });
    }

    $('.restore-form').on('submit', function(e) {
        e.preventDefault();
        var form = $(this);
        Swal.fire({
            title: 'Are you sure?',
            text: "This will restore the sale.",
            icon: 'info',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, restore it!'
        }).then((result) => {
            if (result.isConfirmed) {
                handleFormSubmission(form, 'The sale has been restored.',
                    'Failed to restore sale.');
            }
        });
    });

    $('.force-delete-form').on('submit', function(e) {
        e.preventDefault();
        var form = $(this);
        Swal.fire({
            title: 'Are you sure?',
            text: "This action is irreversible!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it permanently!'
        }).then((result) => {
            if (result.isConfirmed) {
                handleFormSubmission(form, 'The sale has been permanently deleted.',
                    'Failed to permanently delete sale.');
            }
        });
    });
});
