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
                        <h3 class="fw-bold mb-0">Brand Information</h3>
                        <div class="col-auto d-flex w-sm-100">
                            <button type="button" class="btn btn-primary btn-set-task w-sm-100" data-bs-toggle="modal" data-bs-target="#brand_modal"><i class="icofont-plus-circle me-2 fs-6"></i>Add Brands</button>
                        </div>
                    </div>
                </div>
            </div> <!-- Row end  -->
            <div class="row clearfix g-3">
                <div class="col-sm-12">
                    <div class="card mb-3">
                        <div class="card-body">
                            <table id="brandtable" class="table table-hover align-middle mb-0" style="width:100%">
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

    <!-- Add Brands-->
    <div class="modal fade" id="brand_modal" tabindex="-1"  aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title  fw-bold" id="brand_modalLabel">Add Brands</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="deadline-form">
                    <form id="brand_form" method="Post">
                        @csrf
                        <div class="row g-3 mb-3">
                            <div class="col-sm-12">
                                <label for="brand_name" class="form-label">Brand Name <span class="required-star">*</span></label>
                                <input type="text" name="brand_id" id="brand_id" hidden>
                                <input type="text" class="form-control " name="brand_name" id="brand_name" placeholder="Add Brand Name" required>
                                <span class="text-danger error" id="span_brand"></span>
                            </div>
                        </div> 
                        <div class="row g-3 mb-3">
                            <div class="col-sm-12">
                                <label for="brand_status" class="form-label">Status <span class="required-star">*</span></label> <br>
                                <input type="radio"  name="brand_status" value="Active"> Active
                                <input type="radio" name="brand_status" value="In-Active"> In Active <br>
                                <span class="text-danger error" id="span_brand_status"></span>
                            </div>
                        </div>
                    </form>
                </div>
                
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" id="Savebrand" class="btn btn-primary">Add</button>
            </div>
        </div>
        </div>
    </div>
    <script>
        // js load on footer
        window.APP_URLS = {
            brandStore: "{{ url('brandStoreAndUpdate') }}",
            csrfToken: "{{ csrf_token() }}",
            brand_get_data : "{{ url('brand_get_data') }}",
            brand_edit_data : "{{ route('brand.edit' , [':id']) }}",
            brand_delete_data : "{{ route('brand.delete' , [':id']) }}",

        };
        </script>
        <script src="{{ asset('public/admin/js/brand/brand.js') }} " defer></script>
    @endsection
    

     