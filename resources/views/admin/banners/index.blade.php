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
                        <h3 class="fw-bold mb-0">Banner Information</h3>
                        <div class="col-auto d-flex w-sm-100">
                            <button type="button" class="btn btn-primary btn-set-task w-sm-100" data-bs-toggle="modal" data-bs-target="#banner_modal"><i class="icofont-plus-circle me-2 fs-6"></i>Add Banner</button>
                        </div>
                    </div>
                </div>
            </div> <!-- Row end  -->
            <div class="row clearfix g-3">
                <div class="col-sm-12">
                    <div class="card mb-3">
                        <div class="card-body">
                            <table id="bannerTable" class="table table-hover align-middle mb-0" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Id</th>
                                        <th>Banner Title</th> 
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
    <div class="modal fade" id="banner_modal" tabindex="-1"  aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title  fw-bold" id="banner_modalLabel">Add banner</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="deadline-form">
                    <form id="banner_form"  method="Post" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3 mb-3">
                            <div class="col-sm-12">
                                <label for="banner_title" class="form-label">Banner Title<span class="required-star">*</span></label>
                                <input type="text" name="banner_id" id="banner_id" hidden>
                                <input type="text" class="form-control" name="banner_title" id="banner_title" placeholder="Add Banner Title">
                                <span class="text-danger error" id="span_banner_titile"></span>
                            </div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-sm-12">
                                <label for="banner_sub_title" class="form-label">Banner Sub Title<span class="required-star">*</span></label>
                                <input type="text" class="form-control" name="banner_sub_title" id="banner_sub_title" placeholder="Add Banner Sub Title">
                                <span class="text-danger error" id="span_banner_sub_title"></span>
                            </div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-sm-12">
                                <label for="banner_button_text" class="form-label">Banner Button Text<span class="required-star">*</span></label>
                                <input type="text" class="form-control" name="banner_button_text" id="banner_button_text" placeholder="Add Banner Button Text">
                                <span class="text-danger error" id="span_banner_button_text"></span>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-sm-12">
                                <label for="banner_offer_text" class="form-label">Banner Offer Text<span class="required-star">*</span></label>
                                <input type="text" class="form-control" name="banner_offer_text" id="banner_offer_text" placeholder="Add Banner Button Text">
                                <span class="text-danger error" id="span_banner_offer_text"></span>
                            </div>
                        </div>
                        
                        <div class="row g-3 mb-3">
                            <div class="col-sm-12">
                                <label for="banner_image" class="form-label">Banner Image<span class="required-star">*</span></label>
                                <input type="file" class="form-control" name="banner_image" id="banner_image" onchange="validateAndPreviewImage()">
                                <span class="text-danger error" id="span_banner_image"></span>
                            </div>
                            <img id="preview_banner_image" src="#" alt="Preview" class="mt-2" style="max-width: 100%; height: auto; display: none;" />
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-sm-12">
                                <label for="banner_status" class="form-label">Status<span class="required-star">*</span></label> <br>
                                <input type="radio"  name="banner_status" value="Active"> Active
                                <input type="radio" name="banner_status" value="In-Active"> In Active <br>
                                <span class="text-danger error" id="span_banner_status"></span>
                            </div>
                        </div>
                    </form>
                </div>
                
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" id="SaveBanner" class="btn btn-primary">Save</button>
            </div>
        </div>
        </div>
    </div>

    <script>
        // js load on footer
        window.APP_URLS = {
            bannerStore: "{{ route('banners.store') }}",
            bannerUpdate: "{{ route('banners.update', [':id']) }}",
            csrfToken: "{{ csrf_token() }}",
            getBannersData : "{{ route('banners.getData') }}",
            editBanners : "{{ route('banners.edit' , [':id']) }}",
            banners_delete_data : "{{ route('banners.delete' , [':id']) }}",

        };
    </script>
    <script src="{{ asset('public/admin/js/banner/banner.js') }}" defer></script>

    @endsection
    

    