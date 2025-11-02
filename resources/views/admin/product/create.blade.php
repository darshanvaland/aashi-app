@extends('admin.layouts.app')

@section('content')
<style>
    .required-star { color: red; }
    .size-btn {
    min-width: 50px;
    font-weight: 600;
    transition: all 0.2s ease;
}

.size-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.btn-check:checked + .size-btn {
    background-color: #0d6efd !important;
    border-color: #0d6efd !important;
    color: white !important;
    box-shadow: 0 0 0 0.2rem rgba(13,110,253,.25);
}

.selected-sizes-display {
    padding: 8px 12px;
    background-color: #f8f9fa;
    border-radius: 4px;
    border-left: 3px solid #0d6efd;
}

.size-selection-container {
    padding: 15px;
    border: 1px solid #dee2e6;
    border-radius: 6px;
    background-color: #fdfdfe;
}
</style>
<div class="body d-flex py-lg-3 py-md-2">
    <div class="container-xxl">
        {{-- Page Header --}}
        <div class="row align-items-center">
            <div id="message-pop-up" class="alert alert-dismissible fade show" role="alert" style="display: none">
                <span id="success-message"></span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <div class="border-0 mb-4">
                <div class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
                    <h3 class="fw-bold mb-0">Add Product</h3>
                    <a href="{{ route('product') }}" class="btn btn-primary btn-set-task">Back</a>
                </div>
            </div>
        </div>

        {{-- Form Section --}}
        <div class="row clearfix g-3">
            <div class="col-sm-12">
                <div class="card mb-3">
                    <div class="card-body">
                        <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
 
                            {{-- Category & Sub-category --}}
                            <div class="card mb-4 border">
                                <div class="card-header bg-light"><strong>Category Details</strong></div>
                                <div class="card-body row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Product Category <span class="required-star">*</span></label>
                                        <select name="product_category" 
                                                class="form-control @error('product_category') is-invalid @enderror">
                                            <option value="">Select Category</option>
                                            @foreach ($data['category'] as $item)
                                                <option value="{{ $item->id }}" 
                                                        {{ old('product_category') == $item->id ? 'selected' : '' }}>
                                                    {{ $item->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('product_category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Product Sub Category <span class="required-star">*</span></label>
                                        <select name="product_sub_category" 
                                                class="form-control @error('product_sub_category') is-invalid @enderror">
                                            <option value="">Select Sub Category</option>
                                            @foreach ($data['sub_category'] as $sub_item)
                                                <option value="{{ $sub_item->id }}" 
                                                        {{ old('product_sub_category') == $sub_item->id ? 'selected' : '' }}>
                                                    {{ $sub_item->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('product_sub_category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>
                            {{-- brand and material --}}
                            <div class="card mb-4 border">
                                <div class="card-header bg-light"><strong>Brand & Material Details</strong></div>
                                <div class="card-body row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Product Brand <span class="required-star">*</span></label>
                                        <select name="product_brands" 
                                                class="form-control @error('product_brands') is-invalid @enderror">
                                            <option value="">Select Brand</option>
                                            @foreach ($data['brand'] as $brand_item)
                                                <option value="{{ $brand_item->id }}" 
                                                        {{ old('product_brands') == $brand_item->id ? 'selected' : '' }}>
                                                    {{ $brand_item->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('product_brands')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    {{-- material --}}
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Product Material <span class="required-star">*</span></label>
                                        <select name="product_material" 
                                                class="form-control @error('product_material') is-invalid @enderror">
                                            <option value="">Select Material</option>
                                            @foreach ($data['material'] as $material_item)
                                                <option value="{{ $material_item->id }}" 
                                                        {{ old('product_material') == $material_item->id ? 'selected' : '' }}>
                                                    {{ $material_item->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('product_material')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>

                            {{-- pattern and featuer --}}
                            <div class="card mb-4 border">
                                <div class="card-header bg-light"><strong>Pattern & feature Details</strong></div>
                                <div class="card-body row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Product Pattern <span class="required-star">*</span></label>
                                        <select name="product_pattern" 
                                                class="form-control @error('product_pattern') is-invalid @enderror">
                                            <option value="">Select Pattern</option>
                                            @foreach ($data['pattern'] as $pattern_item)
                                                <option value="{{ $pattern_item->id }}" 
                                                        {{ old('product_pattern') == $pattern_item->id ? 'selected' : '' }}>
                                                    {{ $pattern_item->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('product_pattern')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Product Feature <span class="required-star">*</span></label>
                                        <select name="product_feature[]" 
                                                class="form-control selectpicker @error('product_feature') is-invalid @enderror"
                                                multiple
                                                data-live-search="true"
                                                data-actions-box="true"
                                                data-style="form-control">
                                            @foreach ($data['feature'] as $feature_item)
                                                <option value="{{ $feature_item->id }}"
                                                    {{ collect(old('product_feature'))->contains($feature_item->id) ? 'selected' : '' }}>
                                                    {{ $feature_item->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('product_feature')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Product Type <span class="required-star">*</span></label>
                                        <select name="product_type" 
                                                class="form-control @error('product_type') is-invalid @enderror">
                                            <option value="">Select Type</option>
                                            @foreach ($data['product_type'] as $product_type_item)
                                                <option value="{{ $product_type_item->id }}" 
                                                        {{ old('product_type') == $product_type_item->id ? 'selected' : '' }}>
                                                    {{ $product_type_item->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('product_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>


                            {{-- Product Info --}}
                            <div class="card mb-4 border">
                                <div class="card-header bg-light"><strong>Product Information</strong></div>
                                <div class="card-body row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Product Name <span class="required-star">*</span></label>
                                        <input type="text" name="product_name" 
                                            class="form-control @error('product_name') is-invalid @enderror" 
                                            value="{{ old('product_name') }}" placeholder="Enter Product Name">
                                        @error('product_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    {{-- <div class="col-md-6 mb-3">
                                        <label class="form-label">Product Quantity <span class="required-star">*</span></label>
                                        <input type="number" name="product_quantity" 
                                            class="form-control @error('product_quantity') is-invalid @enderror" 
                                            value="{{ old('product_quantity') }}" placeholder="Enter Product Quantity">
                                        @error('product_quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div> --}}
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Product Code <span class="required-star">*</span></label>
                                        <input type="text" name="product_code" 
                                            class="form-control @error('product_code') is-invalid @enderror" 
                                            value="{{ old('product_code') }}" placeholder="Enter Product Code">
                                        @error('product_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                {{-- product packing type  --}}
                                <div class="card-body row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Package Bundle Unit <span class="required-star">*</span></label>
                                        <input type="number" name="package_bundle" 
                                            class="form-control @error('package_bundle') is-invalid @enderror" 
                                            value="{{ old('package_bundle') }}" placeholder="Enter Package bundle unit">
                                        @error('package_bundle')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Package Parcel Unit <span class="required-star">*</span></label>
                                        <input type="number" name="package_parcel" 
                                            class="form-control @error('package_parcel') is-invalid @enderror" 
                                            value="{{ old('package_parcel') }}" placeholder="Enter Package parcel unit">
                                        @error('package_parcel')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Size Chart Image <span class="required-star">*</span></label>
                                        <input type="file" name="size_chart" 
                                            class="form-control color-image-input @error('size_chart') is-invalid @enderror">
                                        @error('size_chart')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        @error('size_chart.*')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        <div class="preview-images-zone mt-2 d-flex flex-wrap gap-2 position-relative"></div>
                                    </div>
                                    <div class="col-md-1 d-flex align-items-end">
                                        <button type="button" class="btn btn-danger removeSizechart" style="display: none;">-</button>
                                    </div>
                                </div>
                            </div>

                            {{-- Status --}}
                            <div class="card mb-4 border">
                                <div class="card-header bg-light"><strong>Status</strong></div>
                                <div class="card-body">
                                    <label class="form-label">Product Status <span class="required-star">*</span></label>
                                    <select name="product_status" class="form-control @error('product_status') is-invalid @enderror">
                                        <option value="Active" {{ old('product_status') == "Active" ? 'selected' : '' }}>Active</option>
                                        <option value="In-Active" {{ old('product_status') == "In-Active" ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @error('product_status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            {{-- Colors --}}
                            <div class="card mb-4 border">
                                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                    <strong>Product Colors</strong>
                                    <button type="button" class="btn btn-success btn-sm" id="addColor">+ Add Color</button>
                                </div>
                                <div class="card-body" id="colorWrapper">
                                    <div class="row colorGroup mb-3">
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Color Name <span class="required-star">*</span></label>
                                            <input type="text" name="product_colors[0][name]" 
                                                class="form-control @error('product_colors.0.name') is-invalid @enderror" 
                                                value="{{ old('product_colors.0.name') }}">
                                            @error('product_colors.0.name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <label class="form-label">Color Code <span class="required-star">*</span></label>
                                            <input type="color" name="product_colors[0][code]" 
                                                class="form-control @error('product_colors.0.code') is-invalid @enderror">
                                            @error('product_colors.0.code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Images <span class="required-star">*</span></label>
                                            <input type="file" name="product_colors[0][images][]" 
                                                class="form-control color-image-input @error('product_colors.0.images') is-invalid @enderror" 
                                                multiple>
                                            @error('product_colors.0.images')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            @error('product_colors.0.images.*')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            <div class="preview-images-zone mt-2 d-flex flex-wrap gap-2 position-relative"></div>
                                        </div>
                                        <div class="col-md-1 d-flex align-items-end">
                                            <button type="button" class="btn btn-danger removeColor" style="display: none;">-</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Size & Price Section - Replace your existing Size & Price card --}}
                            <div class="card mb-4 border">
                                <div class="card-header bg-light"><strong>Size & Price</strong></div>
                                <div class="card-body">
                                    <div class="row mb-3">
                                        <div class="col-md-12">
                                            <label class="form-label">Select Sizes <span class="required-star">*</span></label>
                                            <div class="size-selection-container">
                                                <div class="d-flex flex-wrap gap-2 mb-3">
                                                    @php
                                                        $sizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL', '3XL', '4XL'];
                                                        $oldSizes = old('sizes', []);
                                                    @endphp
                                                    
                                                    @foreach($sizes as $size)
                                                    <div class="form-check">
                                                        <input class="btn-check size-checkbox" type="checkbox" 
                                                            name="sizes[]" value="{{ $size }}" 
                                                            id="size_{{ $size }}"
                                                            {{ in_array($size, $oldSizes) ? 'checked' : '' }}>
                                                        <label class="btn btn-outline-primary size-btn" for="size_{{ $size }}">
                                                            {{ $size }}
                                                        </label>
                                                    </div>
                                                    @endforeach
                                                </div>
                                                
                                                {{-- Selected sizes display --}}
                                                <div class="selected-sizes-display">
                                                    <small class="text-muted">Selected: </small>
                                                    <span id="selectedSizesText" class="fw-bold text-primary">None</span>
                                                </div>
                                                
                                                @error('sizes')
                                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Whole Sale Price <span class="required-star">*</span></label>
                                            <input type="number" name="w_s_price" 
                                                class="form-control @error('w_s_price') is-invalid @enderror" 
                                                value="{{ old('w_s_price') }}" 
                                                placeholder="Whole Sale Price" 
                                                step="0.01" >
                                            @error('w_s_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Maximum Retail Price <span class="required-star">*</span></label>
                                            <input type="number" name="m_r_price" 
                                                class="form-control @error('m_r_price') is-invalid @enderror" 
                                                value="{{ old('m_r_price') }}" 
                                                placeholder="Maximum Retail Price" 
                                                step="0.01" >
                                            @error('m_r_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card mb-4 border">
                                <div class="card-header bg-light"><strong>Discount Details</strong></div>
                                <div class="card-body">
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Has Discount?</label>
                                            <select name="has_discount" class="form-select" id="has_discount">
                                                <option value="0" {{ old('has_discount') == 0 ? 'selected' : '' }}>No</option>
                                                <option value="1" {{ old('has_discount') == 1 ? 'selected' : '' }}>Yes</option>
                                            </select>
                                        </div>

                                        <div class="col-md-6 discount-fields">
                                            <label class="form-label">Discount Type</label>
                                            <select name="discount_type" class="form-select" id="discount_type">
                                                <option value="fixed" {{ old('discount_type') == 'fixed' ? 'selected' : '' }}>Fixed</option>
                                                <option value="percentage" {{ old('discount_type') == 'percentage' ? 'selected' : '' }}>Percentage</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Discount Value</label>
                                            <div class="input-group @error('discount_value') has-validation @enderror">
                                                <input type="number" name="discount_value"
                                                    class="form-control @error('discount_value') is-invalid @enderror"
                                                    value="{{ old('discount_value') }}" step="0.01" id="discount_value">
                                                <span class="input-group-text" id="discount_unit">₹</span>
                                            </div>
                                            @error('discount_value')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                        </div>

                                        <div class="col-md-6 discount-fields">
                                            <label class="form-label">Min Order Amount</label>
                                            <input type="number" name="min_order_amount" 
                                                class="form-control @error('min_order_amount') is-invalid @enderror" 
                                                value="{{ old('min_order_amount') }}" step="0.01">
                                            @error('min_order_amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                </div>
                            </div>



                            {{-- Short Description --}}
                            <div class="card mb-4 border">
                                <div class="card-header bg-light"><strong>Additional Info</strong></div>
                                <div class="card-body">
                                    <label class="form-label">Product Short Description</label>
                                    <textarea name="product_short_desc" 
                                        class="form-control @error('product_short_desc') is-invalid @enderror" 
                                        value="{{ old('product_short_desc') }}" id="short_description" name="product_short_desc"></textarea>
                                    @error('product_short_desc')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            {{-- Description --}}
                            <div class="card mb-4 border">
                                <div class="card-header bg-light"><strong>Product Description</strong></div>
                                <div class="card-body">
                                    <textarea name="product_desc" 
                                            class="form-control @error('product_desc') is-invalid @enderror" 
                                            rows="4" id="product_desc">{{ old('product_desc') }}</textarea>
                                    @error('product_desc')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            {{-- Submit --}}
                            <div class="text-end mt-4">
                                <button type="submit" class="btn btn-primary">Save Product</button>
                            </div>
                        </form>
                    </div> {{-- End Card Body --}}
                </div>
            </div>
        </div>
    </div>
</div>

{{-- JS Section --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('public/admin/js/product/product.js') }}" defer></script>

<script>
$(document).ready(function() {
    $('#product_desc').summernote({
        placeholder: 'Enter Description here...',
        height: 300,
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'italic', 'underline', 'clear']],
            ['fontname', ['fontname']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['height', ['height']],
            ['insert', ['link', 'picture', 'hr']],
            ['view', ['fullscreen', 'codeview']],
            ['help', ['help']]
        ]
    });
    $('#short_description').summernote({
        placeholder: 'Enter short Description here...',
        height: 300,
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'italic', 'underline', 'clear']],
            ['fontname', ['fontname']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['height', ['height']],
            ['insert', ['link', 'picture', 'hr']],
            ['view', ['fullscreen', 'codeview']],
            ['help', ['help']]
        ]
    });
});
</script>
@endsection
