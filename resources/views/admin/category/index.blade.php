@extends('admin.layouts.app')

@section('content')

    <div class="body d-flex py-lg-3 py-md-2">
        <div class="container-xxl">
            <div class="row align-items-center">
                <div id="message-pop-up" class="alert  alert-dismissible fade show"  role="alert" style="display: none">
                    <span id="success-message"></span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <div class="border-0 mb-4">
                    <div class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
                        <h3 class="fw-bold mb-0">Category Information</h3>
                        <div class="col-auto d-flex w-sm-100">
                            <button type="button" class="btn btn-primary btn-set-task w-sm-100" data-bs-toggle="modal" data-bs-target="#category_modal"><i class="icofont-plus-circle me-2 fs-6"></i>Add Category</button>
                        </div>
                    </div>
                </div>
            </div> <!-- Row end  -->
            <div class="row clearfix g-3">
                <div class="col-sm-12">
                    <div class="card mb-3">
                        <div class="card-body">
                            <table id="categorytable" class="table table-hover align-middle mb-0" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Id</th>
                                        <th>Name</th> 
                                        <th>Status</th>
                                        
                                        <th>Actions</th>  
                                    </tr>
                                </thead>
                               
                            </table>
                        </div>
                    </div>
                </div>
            </div><!-- Row End -->
        </div>
    </div>

    <!-- Add Category-->
    <div class="modal fade" id="category_modal" tabindex="-1"  aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title  fw-bold" id="category_modalLabel">Add Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="deadline-form">
                    <form id="category_form" method="Post" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3 mb-3">
                            <div class="col-sm-12">
                                <label for="category_name" class="form-label">Category Name<span class="required-star">*</span></label>
                                <input type="text" name="category_id" id="category_id" hidden>
                                <input type="text" class="form-control" name="category_name" id="category_name" placeholder="Add Category">
                                <span class="text-danger error" id="span_category"></span>
                            </div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-sm-12">
                                <label for="category_status" class="form-label">Status<span class="required-star">*</span></label> <br>
                                <input type="radio"  name="category_status" value="Active"> Active
                                <input type="radio" name="category_status" value="In-Active"> In Active <br>
                                <span class="text-danger error" id="span_category_status"></span>
                            </div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-sm-12">
                                <label for="category_image" class="form-label">Category Image <span class="required-star">*</span></label>
                                <input type="file" class="form-control" name="category_image" id="category_image" onchange="validateAndPreviewImage()">
                                <span class="text-danger error" id="span_category_image"></span>
                            </div>
                            <img id="preview_category_image" src="#" alt="Preview" class="mt-2" style="max-width: 100%; height: auto; display: none;" />
                        </div>
                        <!-- ✅ Color Picker Section -->
                        <div class="row g-3 mb-3">
                            <div class="col-sm-6">
                                <label for="color_picker" class="form-label">Select Color <span class="required-star">*</span></label>
                                <input type="color" class="form-control form-control-color" id="color_picker" value="#000000" title="Choose a color">
                                <span class="text-danger error" id="span_color_value"></span>
                            </div>
                            <div class="col-sm-6">
                                <label for="color_value" class="form-label">Selected Color Value</label>
                                <input type="text" class="form-control" id="color_value" name="bg_color" readonly>
                                
                            </div>
                        </div>
                    </form>
                </div>
                
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" id="SaveCategory" class="btn btn-primary">Add</button>
            </div>
        </div>
        </div>
    </div>

    <script>
        // js load on footer
        window.APP_URLS = {
            categoryStore: "{{ route('category.store') }}",
            categoryUpdate: "{{ route('category.update', [':id']) }}",
            csrfToken: "{{ csrf_token() }}", 
            category_get_data : "{{ url('category_get_data') }}",
            category_edit_data : "{{ route('category.edit' , [':id']) }}",
            category_delete_data : "{{ route('category.delete' , [':id']) }}",

        };
    </script>

    <script src="{{ asset('public/admin/js/category/category.js') }}" defer></script>

    @endsection
    

    