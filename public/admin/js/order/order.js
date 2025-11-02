$(document).ready(function () {
    // Add new image input
    $(document).on('click', '.add-image', function () {
        let newRow = `
            <div class="form-group image-input-row d-flex align-items-center mb-2">
                <input type="file" name="product_images[]" class="form-control image-input">
                <img class="img-preview ms-2" style="width:80px; height:80px; object-fit:cover; display:none;">
                <button type="button" class="btn btn-danger btn-sm ms-2 remove-image"><i class="bi bi-x"></i> X</button>
            </div>
        `;
        $('#image-container').append(newRow);
    });

    
    $(document).on('click', '.remove-image', function () {
        $(this).closest('.image-input-row').remove();
    }); 

    $(document).on('change', '.image-input', function (e) {
        let input = this;
        let preview = $(this).siblings('.img-preview');
        if (input.files && input.files[0]) {
            let reader = new FileReader();
            reader.onload = function (e) {
                preview.attr('src', e.target.result).show();
            }
            reader.readAsDataURL(input.files[0]);
        } else {
            preview.hide();
        }
    });
    // thats for index datatables 
    var table = $('#order_table').DataTable({
        processing: true,
        serverSide: true,
        ajax: window.APP_URLS.getOrderData,
        order: [[0, 'desc']],
        columns: [
            { data: 'id', name: 'id' },
            { data: 'order_no', name: 'order_no' },
            { data: 'salesman_name', name: 'salesman_name' },

            { data: 'full_name', name: 'salesman_id' },
            { data: 'saler_type', name: 'full_name' },
            { data: 'company_name', name: 'company_name' },
            { data: 'total_amount', name: 'total_amount' },
            { data: 'status', name: 'status' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ]
    });

    // delete products
    $(document).on('click', '.delete_order', function () {
        let id = $(this).data('id');

        var url = window.APP_URLS.deleteorder.replace(':id' , id);
        if (confirm('Are you sure you want to delete this product?')) {
            $.ajax({
                url: url,  // Make sure your route matches this
                type: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': window.APP_URLS.csrfToken
                },
                success: function (response) {
                   if(response.result){
                        $("#message-pop-up").attr('style' , 'display:block')
                        $("#message-pop-up").addClass('alert-success')
                        $("#success-message").html(response.message);
                        setTimeout(() => {
                            $("#message-pop-up").attr('style' , 'display:none')
                        }, 3000);
                        table.draw();
                    }else{
                        $("#message-pop-up").attr('style' , 'display:block')
                        $("#message-pop-up").addClass('alert-warning')
                        $("#success-message").html(response.message);
                        setTimeout(() => {
                            $("#message-pop-up").attr('style' , 'display:none')
                        }, 3000);
                    }
                },
                error: function (xhr) {
                    alert('Something went wrong!');
                }
            });
        }
    });


    
});
let colorIndex = 1;

$('#addColor').click(function () {
    const html = `
        <div class="row colorGroup mb-3">
            <div class="col-md-4">
                <input type="text" name="product_colors[${colorIndex}][name]" class="form-control" placeholder="Color Name" required>
            </div>
            <div class="col-md-3">
                <input type="color" name="product_colors[${colorIndex}][code]" class="form-control" style="height: 38px;" required>
            </div>
            <div class="col-md-4">
                <input type="file" name="product_colors[${colorIndex}][images][]" class="form-control color-image-input" multiple required>
                <div class="preview-images-zone mt-2 d-flex flex-wrap gap-2"></div>
            </div>
            <div class="col-md-1 d-flex align-items-end">
                <button type="button" class="btn btn-danger removeColor">-</button>
            </div>
        </div>`;
    $('#colorWrapper').append(html);
    colorIndex++;
});

$(document).on('click', '.removeColor', function () {
    $(this).closest('.colorGroup').remove();
});

$(document).on('change', '.color-image-input', function () {
    const previewZone = $(this).siblings('.preview-images-zone');
    previewZone.empty();
    const files = this.files;
    if (files) {
        Array.from(files).forEach(file => {
            const reader = new FileReader();
            reader.onload = function (e) {
                previewZone.append(`<img src="${e.target.result}" style="height: 70px; width: 70px; object-fit: cover; margin-right: 10px; border-radius: 6px;" />`);
            };
            reader.readAsDataURL(file);
        });
    }
});

$(document).on('click', '.add-size-price', function () {
    const index = $('#size-price-container .size-price-row').length;
    const html = `
        <div class="row mb-2 size-price-row">
            <div class="col-md-5">
                <input type="text" name="size_price[${index}][size]" class="form-control" placeholder="Size" required>
            </div>
            <div class="col-md-5">
                <input type="number" name="size_price[${index}][price]" class="form-control" placeholder="Price" required>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger remove-size-price">-</button>
            </div>
        </div>`;
    $('#size-price-container').append(html);
});

$(document).on('click', '.remove-size-price', function () {
    $(this).closest('.size-price-row').remove();
});
