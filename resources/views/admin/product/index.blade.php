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
                        <h3 class="fw-bold mb-0">Product Master</h3>
                        <div class="col-auto d-flex flex-wrap gap-2 p-2">
                            <a href="{{ route('product.addProduct') }}">
                                <button type="button" class="btn btn-primary btn-set-task w-sm-100">
                                    <i class="icofont-plus-circle me-2 fs-6"></i>Add Product
                                </button>
                            </a>

                            <a href="{{ route('sample.download') }}">
                                <button type="button" class="btn btn-secondary btn-set-task w-sm-100">
                                    <i class="icofont-download me-2 fs-6"></i>Download Sample
                                </button>
                            </a>

                            <a href="{{ route('product.importPage') }}">
                                <button type="button" class="btn btn-success btn-set-task w-sm-100">
                                    <i class="icofont-upload me-2 fs-6"></i>Import Product
                                </button>
                            </a>
                        </div>
                        
                    </div> 
                </div>
                <div id="message-pop-up" class="alert  alert-dismissible fade show"  role="alert" style="display: none">
                    <span id="success-message"></span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                {{-- Success Message --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" id="success-message" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

            </div> <!-- Row end  -->
            <div class="row clearfix g-3">
                <div class="col-sm-12">
                    <div class="card mb-3">
                        <div class="card-body">
                            <table id="product_table" class="table table-hover align-middle mb-0" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Id</th>
                                        <th>Name</th> 
                                        <th>product Code</th>
                                        <th>Color</th>
                                        <th>Size</th>
                                        <th>Product Status</th>
                                        <th>Discounted</th>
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

    <script>
        window.APP_URLS = {
            getproductdata: "{{ url('getProductData') }}",
            deleteproduct:"{{ route('product.delete' , [':id']) }}",
            csrfToken: "{{ csrf_token() }}",
        };
    </script>
    <script src="{{ asset('public/admin/js/product/product.js') }} " defer></script>
    @endsection
    

     