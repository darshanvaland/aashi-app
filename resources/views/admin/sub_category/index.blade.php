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
                        <h3 class="fw-bold mb-0">Sub Category Information</h3>
                        <div class="col-auto d-flex w-sm-100">
                            <button type="button" class="btn btn-primary btn-set-task w-sm-100" data-bs-toggle="modal" data-bs-target="#sub_category_modal"><i class="icofont-plus-circle me-2 fs-6"></i>Add Sub Category</button>
                        </div>
                    </div>
                </div>
            </div> <!-- Row end  -->
            <div class="row clearfix g-3">
                <div class="col-sm-12">
                    <div class="card mb-3">
                        <div class="card-body">
                            <table id="sub_categorytable" class="table table-hover align-middle mb-0" style="width:100%">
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

    <!-- Add sub Category-->
    <div class="modal fade" id="sub_category_modal" tabindex="-1"  aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title  fw-bold" id="sub_category_modalLabel">Add Sub Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="deadline-form">
                    <form id="sub_category_form" method="Post">
                        @csrf
                        <div class="row g-3 mb-3">
                            <div class="col-sm-12">
                                <label for="sub_category_name" class="form-label">Sub Category Name <span class="required-star">*</span></label>
                                <input type="text" name="sub_category_id" id="sub_category_id" hidden>
                                <input type="text" class="form-control" name="sub_category_name" id="sub_category_name" placeholder="Add Sub Category">
                                <span class="text-danger error" id="span_sub_category"></span>
                            </div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-sm-12">
                                <label for="gst_percentage" class="form-label">GST %<span class="required-star">*</span></label>
                                <input type="number" class="form-control" name="gst_percentage" id="gst_percentage" placeholder="Add GST Percentage">
                                <span class="text-danger error" id="span_gst_percentage"></span>
                            </div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-sm-12">
                                <label for="sub_category_status" class="form-label">Status <span class="required-star">*</span></label> <br>
                                <input type="radio"  name="sub_category_status" value="Active"> Active
                                <input type="radio" name="sub_category_status" value="In-Active"> In Active <br>
                                <span class="text-danger error" id="span_sub_category_status"></span>
                            </div>
                        </div>
                    </form>
                </div>
                 
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" id="SaveSubCategory" class="btn btn-primary">Add</button>
            </div>
        </div>
        </div>
    </div>
    <script>
        // js load on footer
        window.APP_URLS = {
            subcategoryStore: "{{ url('subcategoryStoreAndUpdate') }}",
            csrfToken: "{{ csrf_token() }}",
            sub_category_get_data : "{{ url('sub_category_get_data') }}",
            sub_category_edit_data : "{{ route('sub_category.edit' , [':id']) }}",
            sub_category_delete_data : "{{ route('sub_category.delete' , [':id']) }}",

        };
        </script>
        <script src="{{ asset('public/admin/js/sub_category/sub_category.js') }} " defer></script>
    @endsection
    

     