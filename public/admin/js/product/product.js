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
    var table = $('#product_table').DataTable({
        processing: true,
        serverSide: true,
        ajax: window.APP_URLS.getproductdata,
        order: [[0, 'desc']],
        columns: [
            { data: 'id', name: 'id' }, 
            { data: 'product_name', name: 'product_name' },
            { data: 'product_code', name: 'product_code' },
            // { data: 'product_price', name: 'product_price' },
            { data: 'product_color', name: 'product_color',render: function (data, type, row) {
                if (!data || data === '') return '-'; // Handle null, undefined, or empty string
                try {
                    // Decode HTML entities
                    let decodedData = data
                        .replace(/&quot;/g, '"')
                        .replace(/&amp;/g, '&')
                        .replace(/&lt;/g, '<')
                        .replace(/&gt;/g, '>')
                        .replace(/&nbsp;/g, ' ');
                    // Parse the decoded JSON string
                    const colors = JSON.parse(decodedData);
                    // Extract 'name' from each color object and join them
                    return colors.map(color => color.name).join(', ');
                } catch (e) {
                    return '-'; // Return '-' if parsing fails
                }
            } },
            { data: 'product_size', name: 'product_size',render: function (data, type, row) {
                console.log('Raw Product Size Data (Before Render):', data, 'Type:', typeof data);
                if (!data || data === '') return '-';
                try {
                    // Decode HTML entities
                    let decodedData = data
                        .replace(/&quot;/g, '"')
                        .replace(/&amp;/g, '&')
                        .replace(/&lt;/g, '<')
                        .replace(/&gt;/g, '>')
                        .replace(/&nbsp;/g, ' ');
                    // Parse the decoded string into an array
                    const sizeArray = JSON.parse(decodedData);
                    return Array.isArray(sizeArray) ? sizeArray.join(', ') : '-';
                } catch (e) {
                    console.error('Size Render Error:', e);
                    return '-';
                }
            } },
            { data: 'product_status', name: 'product_status' },
            { 
                data: 'has_discount', 
                name: 'has_discount',
                render: function(data, type, row) {
                    return data == 1 ? 'Yes' : 'No';
                }
            },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ]
    });

    // delete products
    $(document).on('click', '.delete_product', function () {
        let id = $(this).data('id');

        var url = window.APP_URLS.deleteproduct.replace(':id' , id);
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
                <input type="text" name="product_colors[${colorIndex}][name]" class="form-control" placeholder="Color Name" >
            </div>
            <div class="col-md-3"> 
                <input type="color" name="product_colors[${colorIndex}][code]" class="form-control" style="height: 38px;" >
            </div>
            <div class="col-md-4">
                <input type="file" name="product_colors[${colorIndex}][images][]" class="form-control color-image-input" multiple >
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
    previewZone.empty(); // Clear existing previews when new images are selected
    const files = this.files;

    if (files) {
        Array.from(files).forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function (e) {
                const imgHTML = `
                    <div class="preview-image position-relative d-inline-block me-2 mb-2" style="width: 70px; height: 70px;">
                        <img src="${e.target.result}" 
                             style="width: 70px; height: 70px; object-fit: cover; border-radius: 6px;" />
                        <button type="button" 
                                class="remove-preview btn btn-sm btn-danger position-absolute top-0 end-0 p-0" 
                                style="width:20px; height:20px; font-size:12px; line-height: 1;">
                            ×
                        </button>
                    </div>`;
                previewZone.append(imgHTML);
            };
            reader.readAsDataURL(file);
        });
    }
});

// Remove image preview when clicking the × button
$(document).on('click', '.remove-preview', function () {
    $(this).closest('.preview-image').remove();
});
$(document).on('click', '.remove-image', function () {
        $(this).closest('.position-relative').remove();
});



document.addEventListener('DOMContentLoaded', function() {
    const sizeCheckboxes = document.querySelectorAll('.size-checkbox');
    const selectedSizesText = document.getElementById('selectedSizesText');
    
    function updateSelectedSizes() {
        const selected = [];
        sizeCheckboxes.forEach(checkbox => {
            if (checkbox.checked) {
                selected.push(checkbox.value);
            }
        });
        
        if (selected.length > 0) {
            selectedSizesText.textContent = selected.join(', ');
            selectedSizesText.classList.remove('text-muted');
            selectedSizesText.classList.add('text-primary');
        } else {
            selectedSizesText.textContent = 'None';
            selectedSizesText.classList.remove('text-primary');
            selectedSizesText.classList.add('text-muted');
        }
    }
    
    // Add event listeners
    sizeCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateSelectedSizes);
    });
    
    // Initial update
    updateSelectedSizes();
    
    // Form validation
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            const checkedSizes = document.querySelectorAll('.size-checkbox:checked');
            if (checkedSizes.length === 0) {
                e.preventDefault();
                alert('Please select at least one size.');
                document.querySelector('.size-checkbox').focus();
                return false;
            }
        });
    }
});


document.addEventListener('DOMContentLoaded', function() {
    const cardInputs = document.querySelectorAll('.size-card-input');
    const cardSelectedDisplay = document.getElementById('cardSelectedSizes');
    
    function updateCardSelection() {
        const selected = [];
        cardInputs.forEach(input => {
            if (input.checked) {
                selected.push(input.value);
            }
        });
        
        cardSelectedDisplay.textContent = selected.length > 0 ? selected.join(', ') : 'None selected';
        cardSelectedDisplay.className = selected.length > 0 ? 'fw-bold text-primary' : 'fw-bold text-muted';
    }
    
    cardInputs.forEach(input => {
        input.addEventListener('change', updateCardSelection);
    });
    
    updateCardSelection(); // Initial update
    
    // Form validation - Same as create form
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            const checkedSizes = document.querySelectorAll('.size-card-input:checked');
            if (checkedSizes.length === 0) {
                e.preventDefault();
                alert('Please select at least one size.');
                document.querySelector('.size-card-input').focus();
                return false;
            }
        });
    }

    
});
// discount porttion 
document.addEventListener('DOMContentLoaded', function () {
    function updateDiscountUnit() {
        const type = document.getElementById('discount_type').value;
        document.getElementById('discount_unit').innerText = (type === 'percentage') ? '%' : '₹';
    }
    document.getElementById('discount_type').addEventListener('change', updateDiscountUnit);
    updateDiscountUnit();
});