import Swal from 'sweetalert2';

// Global helper function to calculate total
function calculateTotal() {
    let total = 0;
    $('.sale-item').each(function() {
        const quantity = parseFloat($(this).find('.quantity').val()) || 0;
        const price = parseFloat($(this).find('.price').val()) || 0;
        const discount = parseFloat($(this).find('.discount').val()) || 0;
        total += (quantity * price) - discount;
    });
    $('#total-amount').text(total.toFixed(2));
}

$(document).ready(function() {
    $('#user_id').select2({
        ajax: {
            url: '/users/search',
            dataType: 'json',
            delay: 250,
            data: function(params) {
                return {
                    search: params.term
                };
            },
            processResults: function(data) {
                return {
                    results: data
                };
            },
            cache: true
        },
        minimumInputLength: 2,
        placeholder: 'Search for a user',
    });

    let itemIndex = initialItemCount;

    $('#add-item').click(function() {
        const itemHtml = `
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 sale-item items-center">
            <div class="md:col-span-3">
                <select name="items[${itemIndex}][product_id]" class="mt-1 block w-full px-3 py-2 text-base border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md product-select">
                    <option value="">Select Product</option>
                    ${productOptions}
                </select>
            </div>
            <div class="md:col-span-2">
                <input type="number" name="items[${itemIndex}][quantity]" class="mt-1 block w-full px-3 py-2 text-base border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md quantity" placeholder="Quantity" min="1">
            </div>
            <div class="md:col-span-2">
                <input type="number" name="items[${itemIndex}][price]" class="mt-1 block w-full px-3 py-2 text-base border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md price" placeholder="Price" step="0.01">
            </div>
            <div class="md:col-span-2">
                <input type="number" name="items[${itemIndex}][discount]" class="mt-1 block w-full px-3 py-2 text-base border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md discount" placeholder="Discount" step="0.01" value="0">
            </div>
            <div class="md:col-span-2">
                <input type="text" name="items[${itemIndex}][note]" class="mt-1 block w-full px-3 py-2 text-base border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md" placeholder="Note">
            </div>
            <div class="md:col-span-1">
                <button type="button" class="bg-red-500 hover:bg-red-700 text-white font-bold px-3 p-1 rounded remove-item">x</button>
            </div>
        </div>
    `;
        $('#sale-items').append(itemHtml);
        itemIndex++;
    });

    $(document).on('change', '.product-select', function() {
        const selectedOption = $(this).find('option:selected');
        const price = selectedOption.data('price');
        $(this).closest('.sale-item').find('.price').val(price);
        calculateTotal();
    });

    $(document).on('input', '.quantity, .price, .discount', function() {
        calculateTotal();
    });

    $(document).on('click', '.remove-item', function() {
        $(this).closest('.sale-item').remove();
        calculateTotal();
    });

    $('#sale-form-edit').submit(function(e) {
        e.preventDefault();
        const form = $(this);
        const formData = form.serialize();
        const url = form.attr('action');

        $.ajax({
            url: url,
            type: 'PUT',
            data: formData,
            success: function(response) {
                Swal.fire({
                    title: 'Success!',
                    text: response.message,
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = '/sales';
                    }
                });
            },
            error: function(response) {
                const errors = response.responseJSON.errors;
                let errorMessages = '';
                for (const key in errors) {
                    errorMessages += errors[key].join('<br>') + '<br>';
                }
                Swal.fire({
                    title: 'Error!',
                    html: errorMessages,
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            }
        });
    });
});
