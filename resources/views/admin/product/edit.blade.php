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
<div class="body d-flex py-lg-4 py-md-3">
    <div class="container-xxl">
        <!-- Page Header -->
        <div class="row align-items-center">
            <div id="message-pop-up" class="alert alert-success alert-dismissible fade show" role="alert" style="display: none">
                <span id="success-message"></span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <div class="border-0 mb-4">
                <div class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
                    <h3 class="fw-bold mb-0">Product Edit</h3>
                    <div class="col-auto d-flex w-sm-100">
                        <a href="{{ route('product') }}">
                            <button type="button" class="btn btn-primary btn-set-task w-sm-100">Back</button>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Container -->
        <div class="row clearfix g-3">
            <div class="col-sm-12">
                <div class="card mb-3">
                    <div class="card-body">
                        <form action="{{ route('product.update', $data['product_details']->id) }}"  method="POST" enctype="multipart/form-data">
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
                                                        {{ $data['product_details']->category_id == $item->id ? 'selected' : '' }}>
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
                                                        {{ $data['product_details']->sub_category_id == $sub_item->id ? 'selected' : '' }}>
                                                    {{ $sub_item->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('product_sub_category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>

                            <div class="card mb-4 border">
                                <div class="card-header bg-light"><strong>Brand & Material Details</strong></div>
                                <div class="card-body row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Product Brand <span class="required-star">*</span></label>
                                        <select name="product_brands" 
                                                class="form-control @error('product_brands') is-invalid @enderror">
                                            <option value="">Select Brand</option>
                                            @foreach ($data['brand'] as $item)
                                                <option value="{{ $item->id }}" 
                                                        {{ $data['product_details']->product_brands == $item->id ? 'selected' : '' }}>
                                                    {{ $item->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('product_brands')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Product Material <span class="required-star">*</span></label>
                                        <select name="product_material" 
                                                class="form-control @error('product_material') is-invalid @enderror">
                                            <option value="">Select Material</option>
                                            @foreach ($data['material'] as $material_item)
                                                <option value="{{ $material_item->id }}" 
                                                        {{ $data['product_details']->product_material == $material_item->id ? 'selected' : '' }}>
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
                                                        {{ $data['product_details']->product_pattern == $pattern_item->id ? 'selected' : '' }}>
                                                    {{ $pattern_item->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>                                      {{-- feature --}}
                                    @php
                                        $selectedFeatures = json_decode($data['product_feature']->product_feature, true); // returns array
                                    @endphp
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Product Feature <span class="required-star">*</span></label>
                                        <select name="product_feature[]" 
                                                class="form-control selectpicker" 
                                                multiple 
                                                data-live-search="true" 
                                                data-actions-box="true">
                                            @foreach ($data['feature'] as $feature_item)
                                                <option value="{{ $feature_item->id }}"
                                                    {{ in_array($feature_item->id, $selectedFeatures ?? []) ? 'selected' : '' }}>
                                                    {{ $feature_item->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('product_pattern')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                   
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Product Type <span class="required-star">*</span></label>
                                        <select name="product_type" 
                                                class="form-control @error('product_type') is-invalid @enderror">
                                            <option value="">Select Type</option>
                                            @foreach ($data['product_type'] as $product_type_item)
                                                <option value="{{ $product_type_item->id }}" 
                                                        {{ $data['product_details']->product_type == $product_type_item->id ? 'selected' : '' }}>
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
                                            value="{{ old('product_name', $data['product_details']->product_name) }}">
                                        @error('product_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    {{-- <div class="col-md-6 mb-3">
                                        <label class="form-label">Product Quantity <span class="required-star">*</span></label>
                                        <input type="number" name="product_quantity" 
                                            class="form-control @error('product_quantity') is-invalid @enderror" 
                                            value="{{ old('product_quantity', $data['stock_details']->product_quantity ?? 0) }}">
                                        @error('product_quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div> --}}
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Product Code <span class="required-star">*</span></label>
                                        <input type="text" name="product_code" 
                                            class="form-control @error('product_code') is-invalid @enderror" 
                                            value="{{ old('product_code' , $data['product_details']->product_code ?? 0) }}" placeholder="Enter Product Code">
                                        @error('product_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                {{-- product packing type  --}}
                                <div class="card-body row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Package Bundle Unit <span class="required-star">*</span></label>
                                        <input type="number" name="package_bundle" 
                                            class="form-control @error('package_bundle') is-invalid @enderror" 
                                            value="{{ old('package_bundle' , $data['product_details']->package_bundle) ?? 0 }}" placeholder="Enter Package bundle unit">
                                        @error('package_bundle')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Package Parcel Unit <span class="required-star">*</span></label>
                                        <input type="number" name="package_parcel" 
                                            class="form-control @error('package_parcel') is-invalid @enderror" 
                                            value="{{ old('package_parcel' , $data['product_details']->package_parcel ?? 0) }}" placeholder="Enter Package parcel unit">
                                        @error('package_parcel')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Size Chart Image <span class="required-star">*</span></label>
                                        
                                        {{-- File input --}}
                                        <input type="file" name="size_chart" id="size_chart"
                                            class="form-control color-image-input @error('size_chart') is-invalid @enderror">
                                        @error('size_chart')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    
                                        {{-- Preview zone --}}
                                        <div class="preview-images-zone mt-2 d-flex flex-wrap gap-2 position-relative">
                                            @if(!empty($data['product_details']->size_chart))
                                                <div class="position-relative">
                                                    <img src="{{ asset('/'.$data['product_details']->size_chart) }}" 
                                                         class="img-thumbnail" width="120">
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-1 d-flex align-items-end">
                                        {{-- Show remove button only if image exists --}}
                                        @if(!empty($product->size_chart))
                                            <button type="button" class="btn btn-danger removeSizechart">-</button>
                                        @else
                                            <button type="button" class="btn btn-danger removeSizechart" style="display:none;">-</button>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            {{-- Status --}}
                            <div class="card mb-4 border">
                                <div class="card-header bg-light"><strong>Status</strong></div>
                                <div class="card-body">
                                    <label class="form-label">Product Status <span class="required-star">*</span></label>
                                    <select name="product_status" class="form-control @error('product_status') is-invalid @enderror">
                                        <option value="Active" {{ old('product_status', $data['product_details']->product_status) == 'Active' ? 'selected' : '' }}>Active</option>
                                        <option value="In-Active" {{ old('product_status', $data['product_details']->product_status) == 'In-Active' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @error('product_status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            {{-- Colors --}}
                            <div class="card mb-4 border">
                                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                    <strong>Product Colors <span class="required-star">*</span></strong>
                                    <button type="button" class="btn btn-success btn-sm" id="addColor">+ Add Color</button>
                                </div>
                                <div class="card-body" id="colorWrapper">
                                    @foreach($data['product']->productColors as $index => $color)
                                        <div class="row colorGroup mb-3">
                                            <div class="col-md-4">
                                                <label class="form-label">Color Name <span class="required-star">*</span></label>
                                                <input type="text" 
                                                    name="product_colors[{{ $index }}][name]" 
                                                    class="form-control @error('product_colors.'.$index.'.name') is-invalid @enderror" 
                                                    value="{{ $color->color_name }}">
                                                @error('product_colors.'.$index.'.name')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-3">
                                                <label class="form-label">Color Code <span class="required-star">*</span></label>
                                                <input type="color" 
                                                    name="product_colors[{{ $index }}][code]" 
                                                    class="form-control @error('product_colors.'.$index.'.code') is-invalid @enderror" 
                                                    value="{{ $color->color_code }}">
                                                @error('product_colors.'.$index.'.code')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-4">
                                                <label class="form-label">Images <span class="required-star">*</span></label>
                                                <input type="file" 
                                                    name="product_colors[{{ $index }}][images][]" 
                                                    class="form-control color-image-input @error('product_colors.'.$index.'.images') is-invalid @enderror" 
                                                    multiple>
                                                @error('product_colors.'.$index.'.images')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                @error('product_colors.'.$index.'.images.*')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror

                                                <div class="preview-images-zone mt-2 d-flex flex-wrap gap-2">
                                                    @foreach($color->images as $image)
                                                        <div class="position-relative" data-image-id="{{ $image->id }}">
                                                            <img src="{{ asset($image->image) }}" 
                                                                style="height:70px;width:70px;object-fit:cover;margin-right:10px;border-radius:6px;">
                                                            <button type="button" 
                                                                    class="btn btn-danger btn-sm remove-image" 
                                                                    style="position:absolute;top:-5px;right:-5px;padding:0 5px;line-height:1;">×</button>
                                                            <input type="hidden" name="product_colors[{{ $index }}][existing_images][]" value="{{ $image->id }}">
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>

                                            <div class="col-md-1 d-flex align-items-end">
                                                <button type="button" 
                                                        class="btn btn-danger removeColor" 
                                                        {{ $data['product']->productColors->count() <= 1 ? 'style=display:none;' : '' }}>-</button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                            </div>

                            {{-- Size & Price Section for Edit Form --}}
                            <div class="card mb-4 border">
                                <div class="card-header bg-light"><strong>Size & Price</strong></div>
                                <div class="card-body">
                                    {{-- Size Selection Cards (Multiple Selection) --}}
                                    <div class="row mb-3">
                                        <div class="col-md-12">
                                            <label class="form-label">Select Sizes <span class="required-star">*</span></label>
                                            <div class="size-selection-container">
                                                @php
                                                    $availableSizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL', '3XL', '4XL'];
                                                    $existingSizes = [];
                                                    if(isset($data['product_details']->product_size)) {
                                                        $existingSizes = json_decode($data['product_details']->product_size, true) ?? [];
                                                    } elseif(isset($data['product_details']->product_size)) {
                                                        $sizeData = json_decode($data['product_details']->product_size, true);
                                                        $existingSizes = $sizeData['size'] ?? [];
                                                    }
                                                @endphp
                                                
                                                <div class="d-flex flex-wrap gap-2 mb-3">
                                                    @foreach($availableSizes as $size)
                                                    <div class="form-check">
                                                        <input class="btn-check size-card-input" type="checkbox"
                                                            name="sizes[]" value="{{ $size }}" 
                                                            id="card_size_{{ $size }}"
                                                            {{ in_array($size, $existingSizes) ? 'checked' : '' }}>
                                                        <label class="btn btn-outline-primary size-btn" for="card_size_{{ $size }}">
                                                            {{ $size }}
                                                        </label>
                                                    </div>
                                                    @endforeach
                                                </div>

                                                {{-- Selected sizes display --}}
                                                <div class="selected-sizes-display">
                                                    <small class="text-muted">Selected: </small>
                                                    <span id="cardSelectedSizes" class="fw-bold text-primary">
                                                        {{ count($existingSizes) > 0 ? implode(', ', $existingSizes) : 'None selected' }}
                                                    </span>
                                                </div>

                                                @error('sizes')
                                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Single Price Row (Wholesale & MRP) --}}
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Whole Sale Price <span class="required-star">*</span></label>
                                            <input type="number" name="w_s_price" 
                                                class="form-control @error('w_s_price') is-invalid @enderror" 
                                                value="{{ old('w_s_price', $data['product_details']->w_s_price ?? '') }}" 
                                                placeholder="Whole Sale Price" 
                                                step="0.01" required>
                                            @error('w_s_price')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Maximum Retail Price <span class="required-star">*</span></label>
                                            <input type="number" name="m_r_price" 
                                                class="form-control @error('m_r_price') is-invalid @enderror" 
                                                value="{{ old('m_r_price', $data['product_details']->m_r_price ?? '') }}" 
                                                placeholder="Maximum Retail Price" 
                                                step="0.01" required>
                                            @error('m_r_price')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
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
                                                <option value="0" {{ old('has_discount', $data['product_details']->has_discount ? 0 : 0) == 0 ? 'selected' : '' }}>No</option>
                                                <option value="1" {{ old('has_discount', $data['product_details']->has_discount ? 1 : 0) == 1 ? 'selected' : '' }}>Yes</option>
                                            </select>
                                        </div>

                                        <div class="col-md-6 discount-fields">
                                            <label class="form-label">Discount Type</label>
                                            <select name="discount_type" class="form-select" id="discount_type">
                                                <option value="fixed" {{ old('discount_type', $data['product_details']->discount_type) == 'fixed' ? 'selected' : '' }}>Fixed</option>
                                                <option value="percentage" {{ old('discount_type', $data['product_details']->discount_type) == 'percentage' ? 'selected' : '' }}>Percentage</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Discount Value</label>
                                            <div class="input-group @error('discount_value') has-validation @enderror">
                                                <input type="number" name="discount_value"
                                                    class="form-control @error('discount_value') is-invalid @enderror"
                                                    value="{{ old('discount_value', $data['product_details']->discount_value) }}"
                                                    step="0.01" id="discount_value">
                                                <span class="input-group-text" id="discount_unit">
                                                    {{ old('discount_type', $data['product_details']->discount_type) == 'percentage' ? '%' : '₹' }}
                                                </span>
                                            </div>
                                            @error('discount_value')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                        </div>

                                        <div class="col-md-6 discount-fields">
                                            <label class="form-label">Min Order Amount</label>
                                            <input type="number" name="min_order_amount" 
                                                class="form-control @error('min_order_amount') is-invalid @enderror" 
                                                value="{{ old('min_order_amount', $data['product_details']->min_order_amount) }}" step="0.01">
                                            @error('min_order_amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                </div>
                            </div>


                            {{-- Additional Info --}}
                            <div class="card mb-4 border">
                                <div class="card-header bg-light"><strong>Additional Info</strong></div>
                                <div class="card-body">
                                    <label class="form-label">Product Short Description</label>
                                    <textarea name="product_short_desc" 
                                            class="form-control @error('product_short_desc') is-invalid @enderror" id="product_short_desc">{{ old('product_short_desc', $data['product_details']->product_short_desc) }}</textarea>
                                    @error('product_short_desc')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            {{-- Description --}}
                            <div class="card mb-4 border">
                                <div class="card-header bg-light"><strong>Product Description</strong></div>
                                <div class="card-body">
                                    <textarea name="product_desc" 
                                            class="form-control @error('product_desc') is-invalid @enderror" rows="4" id="product_desc">{{ old('product_desc', $data['product_details']->product_desc) }}</textarea>
                                    @error('product_desc')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            {{-- Submit --}}
                            <div class="text-end mt-4">
                                <button type="submit" class="btn btn-primary">Update Product</button>
                            </div>
                        </form>
                    </div> <!-- End Card Body -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JS Section -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('public/admin/js/product/product.js') }}" defer></script>

<script>
let eventCounter = 0;

$(document).ready(function() {
    console.log('Document ready, initializing Summernote');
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
    $('#product_short_desc').summernote({
        placeholder: 'Enter Short Description here...',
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

    let sizeIndex = {{ count(json_decode($data['product_details']->product_size, true)['size'] ?? []) }};
    $('#addSizePrice').off('click').on('click', function () {
        const html = `
            <div class="row mb-2 size-price-row">
                <div class="col-md-4">
                    <input type="text" name="size_price[${sizeIndex}][size]" placeholder="Size" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <input type="number" step="0.01" name="size_price[${sizeIndex}][w_s_price]" placeholder="Whole Sale Price" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <input type="number" step="0.01" name="size_price[${sizeIndex}][m_r_price]" placeholder="Maximum Retail Price" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger remove-size-price" aria-label="Remove Size and Price">-</button>
                </div>
            </div>`;
        $('#size-price-container').append(html);
        sizeIndex++;
    });

    $(document).on('click', '.remove-size-price', function () {
        if ($('.size-price-row').length > 1) {
            $(this).closest('.size-price-row').remove();
        }
    });

    // // Unbind existing change events and bind once
    // $('.color-image-input').off('change').on('change', function () {
    //     eventCounter++;
    //     console.log(`Change event triggered ${eventCounter} times for input ${$(this).attr('name')}, processing ${this.files.length} files`);
    //     const previewZone = $(this).siblings('.preview-images-zone');
    //     // Clear existing previews to avoid duplication
    //     previewZone.empty();
    //     const files = this.files;
    //     if (files) {
    //         // Process each file only once
    //         Array.from(files).forEach(file => {
    //             const reader = new FileReader();
    //             reader.onload = function (e) {
    //                 const imgId = `img-${Date.now()}-${Math.random().toString(36).substr(2, 9)}`;
    //                 const imgHtml = `
    //                     <div class="position-relative" data-image-id="${imgId}">
    //                         <img src="${e.target.result}" style="height: 70px; width: 70px; object-fit: cover; margin-right: 10px; border-radius: 6px;">
    //                         <button type="button" class="btn btn-danger btn-sm remove-image" style="position: absolute; top: -5px; right: -5px; padding: 0 5px; line-height: 1;">×</button>
    //                     </div>`;
    //                 previewZone.append(imgHtml);
    //             };
    //             reader.readAsDataURL(file);
    //         });
    //     }
    // });

    

    
});
</script>
@endsection