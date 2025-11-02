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
                        <h3 class="fw-bold mb-0">FeedBack Data</h3>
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
                                        <th>Sales Man</th> 
                                        <th>FeedBack Type</th>
                                        <th>Subject</th>
                                        <th>Company Name</th>
                                        <th>FeedBack</th>  
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($feedback_data as $item)
                                        <tr>    
                                            <td>{{ $item['sales_man'] }}</td>
                                            <td>{{ $item['feedback_type'] }}</td>
                                            <td>{{ $item['subject'] }}</td>
                                            <td>{{ $item['company_name'] }}</td>
                                            <td>{{ $item['detailed_feedback'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection