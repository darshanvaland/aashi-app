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
                        <h3 class="fw-bold mb-0">Product Type Information</h3>
                        <div class="col-auto d-flex w-sm-100">
                            <button type="button" class="btn btn-primary btn-set-task w-sm-100" data-bs-toggle="modal" data-bs-target="#product_type_modal"><i class="icofont-plus-circle me-2 fs-6"></i>Add Product Type</button>
                        </div>
                    </div>
                </div>
            </div> <!-- Row end  -->
            <div class="row clearfix g-3">
                <div class="col-sm-12">
                    <div class="card mb-3">
                        <div class="card-body">
                            <table id="product_typetable" class="table table-hover align-middle mb-0" style="width:100%">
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

    <!-- Add Product Type-->
    <div class="modal fade" id="product_type_modal" tabindex="-1"  aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title  fw-bold" id="product_type_modalLabel">Add Product Type</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="deadline-form">
                    <form id="product_type_form" method="Post">
                        @csrf
                        <div class="row g-3 mb-3">
                            <div class="col-sm-12">
                                <label for="product_type_name" class="form-label">Product Type Name<span class="required-star">*</span></label>
                                <input type="text" name="product_type_id" id="product_type_id" hidden>
                                <input type="text" class="form-control" name="product_type_name" id="product_type_name" placeholder="Add Material Name" required>
                                <span class="text-danger error" id="span_product_type"></span>
                            </div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-sm-12">
                                <label for="product_type_status" class="form-label">Status<span class="required-star">*</span></label> <br>
                                <input type="radio"  name="product_type_status" value="Active"> Active
                                <input type="radio" name="product_type_status" value="In-Active"> In Active <br>
                                <span class="text-danger error" id="span_product_type_status"></span>
                            </div>
                        </div>
                    </form>
                </div>
                
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" id="Saveproduct_type" class="btn btn-primary">Add</button>
            </div>
        </div>
        </div>
    </div>
    <script>
        // js load on footer
        window.APP_URLS = {
            product_typeStore: "{{ url('producttypeStoreAndUpdate') }}",
            csrfToken: "{{ csrf_token() }}",
            product_type_get_data : "{{ url('product_type_get_data') }}",
            product_type_edit_data : "{{ route('producttype.edit' , [':id']) }}",
            product_type_delete_data : "{{ route('producttype.delete' , [':id']) }}",

        };
        </script>
        <script src="{{ asset('public/admin/js/product_type/product_type.js') }} " defer></script>
    @endsection
    

     