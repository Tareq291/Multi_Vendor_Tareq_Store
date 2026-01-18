import $ from 'jquery';

$(document).on('change', '.item-quantity', function (e) {
    $.ajax({
        url: "/cart/" + $(this).data('id'),
        method: 'put',
        data: {
            quantity: $(this).val(),
            _token: csrf_token
        }
    });
});

$(document).on('click', '.item-remove', function (e) {
    e.preventDefault();
    let id = $(this).data('id');

    $.ajax({
        url: `/cart/${id}`,
        type: 'DELETE',
        data: {
            _token: csrf_token
        },
        success: function(response) {
            $(`#${id}`).remove();
        },
        error: function(xhr) {
            console.error('Error removing item:', xhr.responseText);
        }
    });
});