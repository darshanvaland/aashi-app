@extends('admin.layouts.app')
@section('content')
<!-- Body: Body -->
    <div class="body d-flex py-3">
        <div class="container-xxl">
            <div class="row g-3 mb-3 row-cols-1 row-cols-sm-2 row-cols-md-2 row-cols-lg-2 row-cols-xl-4">
                <div class="col">
                    <div class="alert-success alert mb-0">
                        <div class="d-flex align-items-center">
                            <div class="avatar rounded no-thumbnail bg-success text-light"><i class="fa fa-dollar fa-lg"></i></div>
                            <div class="flex-fill ms-3 text-truncate">
                                <div class="h6 mb-0">Revenue</div>
                                <span class="small">${{ $data['total_revenue'] }}</span>
                            </div>
                        </div>
                    </div>
                </div> 
                <div class="col">
                    <div class="alert-danger alert mb-0">
                        <div class="d-flex align-items-center">
                            <div class="avatar rounded no-thumbnail bg-danger text-light"><i class="fa fa-credit-card fa-lg"></i></div>
                            <div class="flex-fill ms-3 text-truncate">
                                <div class="h6 mb-0">Total Orders</div>
                                <span class="small">{{ $data['total_orders'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="alert-warning alert mb-0">
                        <div class="d-flex align-items-center">
                            <div class="avatar rounded no-thumbnail bg-warning text-light"><i class="fa fa-smile-o fa-lg"></i></div>
                            <div class="flex-fill ms-3 text-truncate">
                                <div class="h6 mb-0">Total Salesman</div>
                                <span class="small">{{ $data['total_salesman'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="alert-info alert mb-0">
                        <div class="d-flex align-items-center">
                            <div class="avatar rounded no-thumbnail bg-info text-light"><i class="fa fa-shopping-bag" aria-hidden="true"></i></div>
                            <div class="flex-fill ms-3 text-truncate">
                                <div class="h6 mb-0">Total Products</div>
                                <span class="small">{{ $data['total_products'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- Row end  -->

            {{-- <div class="row g-3">
                <div class="col-lg-12 col-md-12">
                    <div class="tab-filter d-flex align-items-center justify-content-between mb-3 flex-wrap">
                        <ul class="nav nav-tabs tab-card tab-body-header rounded  d-inline-flex w-sm-100">
                            <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#summery-today" >Today</a></li>
                            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#summery-week" >Week</a></li>
                            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#summery-month" >Month</a></li>
                            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#summery-year" >Year</a></li>
                        </ul>
                        <div class="date-filter d-flex align-items-center mt-2 mt-sm-0 w-sm-100">
                            <div class="input-group">
                                <input type="date" class="form-control">
                                <button class="btn btn-primary" type="button"><i class="icofont-filter fs-5"></i></button>
                            </div>
                        </div>
                    </div>
                    <div class="tab-content mt-1">
                        <div class="tab-pane fade show active" id="summery-today">
                            <div class="row g-1 g-sm-3 mb-3 row-deck">
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Customers</span>
                                                <div><span class="fs-6 fw-bold me-2">14,208</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-student-alt fs-3 color-light-orange"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Order</span>
                                                <div><span class="fs-6 fw-bold me-2">2314</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-shopping-cart fs-3 color-lavender-purple"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Avg Sale</span>
                                                <div><span class="fs-6 fw-bold me-2">$1770</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-sale-discount fs-3 color-santa-fe"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Avg Item Sale</span>
                                                <div><span class="fs-6 fw-bold me-2">185</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-calculator-alt-2 fs-3 color-danger"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Total Sale</span>
                                                <div><span class="fs-6 fw-bold me-2">$35000</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-calculator-alt-1 fs-3 color-lightblue"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Visitors</span>
                                                <div><span class="fs-6 fw-bold me-2">11452</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-users-social fs-3 color-light-success"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Total Products</span>
                                                <div><span class="fs-6 fw-bold me-2">184511</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-bag fs-3 color-light-orange"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Top Selling Item</span>
                                                <div><span class="fs-6 fw-bold me-2">122</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-star fs-3 color-lightyellow"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Dealership</span>
                                                <div><span class="fs-6 fw-bold me-2">32</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-handshake-deal fs-3 color-lavender-purple"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> <!-- row end -->
                        </div>
                        <div class="tab-pane fade" id="summery-week">
                            <div class="row g-3 mb-4 row-deck">
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Customers</span>
                                                <div><span class="fs-6 fw-bold me-2">54,208</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-student-alt fs-3 color-light-orange"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Order</span>
                                                <div><span class="fs-6 fw-bold me-2">12314</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-shopping-cart fs-3 color-lavender-purple"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Avg Sale</span>
                                                <div><span class="fs-6 fw-bold me-2">$11770</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-sale-discount fs-3 color-santa-fe"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Avg Item Sale</span>
                                                <div><span class="fs-6 fw-bold me-2">1185</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-calculator-alt-2 fs-3 color-danger"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Total Sale</span>
                                                <div><span class="fs-6 fw-bold me-2">$135000</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-calculator-alt-1 fs-3 color-lightblue"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Visitors</span>
                                                <div><span class="fs-6 fw-bold me-2">111452</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-users-social fs-3 color-light-success"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Total Products</span>
                                                <div><span class="fs-6 fw-bold me-2">194511</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-bag fs-3 color-light-orange"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Top Selling Item</span>
                                                <div><span class="fs-6 fw-bold me-2">1122</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-star fs-3 color-lightyellow"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Dealership</span>
                                                <div><span class="fs-6 fw-bold me-2">132</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-handshake-deal fs-3 color-lavender-purple"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> <!-- row end -->
                        </div>
                        <div class="tab-pane fade" id="summery-month">
                            <div class="row g-3 mb-4 row-deck">
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Customers</span>
                                                <div><span class="fs-6 fw-bold me-2">74,208</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-student-alt fs-3 color-light-orange"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Order</span>
                                                <div><span class="fs-6 fw-bold me-2">22314</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-shopping-cart fs-3 color-lavender-purple"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Avg Sale</span>
                                                <div><span class="fs-6 fw-bold me-2">$21770</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-sale-discount fs-3 color-santa-fe"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Avg Item Sale</span>
                                                <div><span class="fs-6 fw-bold me-2">2185</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-calculator-alt-2 fs-3 color-danger"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Total Sale</span>
                                                <div><span class="fs-6 fw-bold me-2">$235000</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-calculator-alt-1 fs-3 color-lightblue"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Visitors</span>
                                                <div><span class="fs-6 fw-bold me-2">211452</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-users-social fs-3 color-light-success"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Total Products</span>
                                                <div><span class="fs-6 fw-bold me-2">284511</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-bag fs-3 color-light-orange"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Top Selling Item</span>
                                                <div><span class="fs-6 fw-bold me-2">222</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-star fs-3 color-lightyellow"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Dealership</span>
                                                <div><span class="fs-6 fw-bold me-2">232</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-handshake-deal fs-3 color-lavender-purple"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> <!-- row end -->
                        </div>
                        <div class="tab-pane fade" id="summery-year">
                            <div class="row g-3 mb-4 row-deck">
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Customers</span>
                                                <div><span class="fs-6 fw-bold me-2">104,208</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-student-alt fs-3 color-light-orange"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Order</span>
                                                <div><span class="fs-6 fw-bold me-2">252314</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-shopping-cart fs-3 color-lavender-purple"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Avg Sale</span>
                                                <div><span class="fs-6 fw-bold me-2">$852770</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-sale-discount fs-3 color-santa-fe"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Avg Item Sale</span>
                                                <div><span class="fs-6 fw-bold me-2">75885</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-calculator-alt-2 fs-3 color-danger"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Total Sale</span>
                                                <div><span class="fs-6 fw-bold me-2">$350000</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-calculator-alt-1 fs-3 color-lightblue"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Visitors</span>
                                                <div><span class="fs-6 fw-bold me-2">114521452</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-users-social fs-3 color-light-success"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Total Products</span>
                                                <div><span class="fs-6 fw-bold me-2">884511</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-bag fs-3 color-light-orange"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Top Selling Item</span>
                                                <div><span class="fs-6 fw-bold me-2">7522</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-star fs-3 color-lightyellow"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Dealership</span>
                                                <div><span class="fs-6 fw-bold me-2">1832</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-handshake-deal fs-3 color-lavender-purple"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> <!-- row end -->
                        </div>
                    </div>
                </div>
            </div><!-- Row end  --> --}}
            <div class="row g-3">
                <div class="col-lg-12 col-md-12">
                    <div class="tab-filter d-flex align-items-center justify-content-between mb-3 flex-wrap">
                        <ul class="nav nav-tabs tab-card tab-body-header rounded d-inline-flex w-sm-100">
                            <li class="nav-item">
                                <a class="nav-link active summary-tab" data-period="today" href="javascript:void(0)">Today</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link summary-tab" data-period="week" href="javascript:void(0)">Week</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link summary-tab" data-period="month" href="javascript:void(0)">Month</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link summary-tab" data-period="year" href="javascript:void(0)">Year</a>
                            </li>
                        </ul>


                        <div class="date-filter d-flex align-items-center mt-2 mt-sm-0 w-sm-100">
                            <div class="input-group">
                                <input type="date" id="filter-date" class="form-control">
                                <button class="btn btn-primary" type="button" id="filter-btn">
                                    <i class="icofont-filter fs-5"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="tab-content mt-1">
                        <div class="tab-pane fade show active" id="summery-today">
                            <div class="row g-3 mb-3 row-deck mt-2" id="summary-cards">
                                <!-- Sales Man -->
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Sales Man</span>
                                                <div><span id="sales-man" class="fs-6 fw-bold me-2">0</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-student-alt fs-3 color-light-orange"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Orders -->
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Orders</span>
                                                <div><span id="orders-count" class="fs-6 fw-bold me-2">0</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-shopping-cart fs-3 color-lavender-purple"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Total Sale -->
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Total Sale</span>
                                                <div><span id="total-sale" class="fs-6 fw-bold me-2">₹0</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-calculator-alt-1 fs-3 color-lightblue"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Total Products -->
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="card">
                                        <div class="card-body py-xl-4 py-3 d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="left-info">
                                                <span class="text-muted">Total Products</span>
                                                <div><span id="total-products" class="fs-6 fw-bold me-2">0</span></div>
                                            </div>
                                            <div class="right-icon">
                                                <i class="icofont-bag fs-3 color-light-orange"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Modal Custom Settings-->
    <div class="modal fade right" id="Settingmodal" tabindex="-1"  aria-hidden="true">
        <div class="modal-dialog  modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Custom Settings</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body custom_setting">
                    <!-- Settings: Color -->
                    <div class="setting-theme pb-3">
                        <h6 class="card-title mb-2 fs-6 d-flex align-items-center"><i class="icofont-color-bucket fs-4 me-2 text-primary"></i>Template Color Settings</h6>
                        <ul class="list-unstyled row row-cols-3 g-2 choose-skin mb-2 mt-2">
                            <li data-theme="indigo"><div class="indigo"></div></li>
                            <li data-theme="tradewind"><div class="tradewind"></div></li>
                            <li data-theme="monalisa"><div class="monalisa"></div></li>
                            <li data-theme="blue" class="active"><div class="blue"></div></li>
                            <li data-theme="cyan"><div class="cyan"></div></li>
                            <li data-theme="green"><div class="green"></div></li>
                            <li data-theme="orange"><div class="orange"></div></li>
                            <li data-theme="blush"><div class="blush"></div></li>
                            <li data-theme="red"><div class="red"></div></li>
                        </ul>
                    </div>
                    <div class="sidebar-gradient py-3">
                        <h6 class="card-title mb-2 fs-6 d-flex align-items-center"><i class="icofont-paint fs-4 me-2 text-primary"></i>Sidebar Gradient</h6>
                        <div class="form-check form-switch gradient-switch pt-2 mb-2">
                            <input class="form-check-input" type="checkbox" id="CheckGradient">
                            <label class="form-check-label" for="CheckGradient">Enable Gradient! ( Sidebar )</label>
                        </div>
                    </div>
                    <!-- Settings: Template dynamics -->
                    <div class="dynamic-block py-3">
                        <ul class="list-unstyled choose-skin mb-2 mt-1">
                            <li data-theme="dynamic"><div class="dynamic"><i class="icofont-paint me-2"></i> Click to Dyanmic Setting</div></li>
                        </ul>
                        <div class="dt-setting">
                            <ul class="list-group list-unstyled mt-1">
                                <li class="list-group-item d-flex justify-content-between align-items-center py-1 px-2">
                                    <label>Primary Color</label>
                                    <button id="primaryColorPicker" class="btn bg-primary avatar xs border-0 rounded-0"></button>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center py-1 px-2">
                                    <label>Secondary Color</label>
                                    <button id="secondaryColorPicker" class="btn bg-secondary avatar xs border-0 rounded-0"></button>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center py-1 px-2">
                                    <label class="text-muted">Chart Color 1</label>
                                    <button id="chartColorPicker1" class="btn chart-color1 avatar xs border-0 rounded-0"></button>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center py-1 px-2">
                                    <label class="text-muted">Chart Color 2</label>
                                    <button id="chartColorPicker2" class="btn chart-color2 avatar xs border-0 rounded-0"></button>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center py-1 px-2">
                                    <label class="text-muted">Chart Color 3</label>
                                    <button id="chartColorPicker3" class="btn chart-color3 avatar xs border-0 rounded-0"></button>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center py-1 px-2">
                                    <label class="text-muted">Chart Color 4</label>
                                    <button id="chartColorPicker4" class="btn chart-color4 avatar xs border-0 rounded-0"></button>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center py-1 px-2">
                                    <label class="text-muted">Chart Color 5</label>
                                    <button id="chartColorPicker5" class="btn chart-color5 avatar xs border-0 rounded-0"></button>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!-- Settings: Font -->
                    <div class="setting-font py-3">
                        <h6 class="card-title mb-2 fs-6 d-flex align-items-center"><i class="icofont-font fs-4 me-2 text-primary"></i> Font Settings</h6>
                        <ul class="list-group font_setting mt-1">
                            <li class="list-group-item py-1 px-2">
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="radio" name="font" id="font-poppins" value="font-poppins">
                                    <label class="form-check-label" for="font-poppins">
                                        Poppins Google Font
                                    </label>
                                </div>
                            </li>
                            <li class="list-group-item py-1 px-2">
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="radio" name="font" id="font-opensans" value="font-opensans" checked="">
                                    <label class="form-check-label" for="font-opensans">
                                        Open Sans Google Font
                                    </label>
                                </div>
                            </li>
                            <li class="list-group-item py-1 px-2">
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="radio" name="font" id="font-montserrat" value="font-montserrat">
                                    <label class="form-check-label" for="font-montserrat">
                                        Montserrat Google Font
                                    </label>
                                </div>
                            </li>
                            <li class="list-group-item py-1 px-2">
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="radio" name="font" id="font-mukta" value="font-mukta">
                                    <label class="form-check-label" for="font-mukta">
                                        Mukta Google Font
                                    </label>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <!-- Settings: Light/dark -->
                    <div class="setting-mode py-3">
                        <h6 class="card-title mb-2 fs-6 d-flex align-items-center"><i class="icofont-layout fs-4 me-2 text-primary"></i>Contrast Layout</h6>
                        <ul class="list-group list-unstyled mb-0 mt-1">
                            <li class="list-group-item d-flex align-items-center py-1 px-2">
                                <div class="form-check form-switch theme-switch mb-0">
                                    <input class="form-check-input" type="checkbox" id="theme-switch">
                                    <label class="form-check-label" for="theme-switch">Enable Dark Mode!</label>
                                </div>
                            </li>
                            <li class="list-group-item d-flex align-items-center py-1 px-2">
                                <div class="form-check form-switch theme-high-contrast mb-0">
                                    <input class="form-check-input" type="checkbox" id="theme-high-contrast">
                                    <label class="form-check-label" for="theme-high-contrast">Enable High Contrast</label>
                                </div>
                            </li>
                            <li class="list-group-item d-flex align-items-center py-1 px-2">
                                <div class="form-check form-switch theme-rtl mb-0">
                                    <input class="form-check-input" type="checkbox" id="theme-rtl">
                                    <label class="form-check-label" for="theme-rtl">Enable RTL Mode!</label>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="modal-footer justify-content-start">
                    <button type="button" class="btn btn-white border lift" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary lift">Save Changes</button>
                </div>
            </div>
        </div>
    </div> 
@endsection

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {

        let isDateFilter = false; // flag to detect date filter usage

        // --- Fetch Summary Data ---
        function fetchSummary(period = 'today', date = '') {
            let url = `{{ route('dashboard.summary') }}?period=${period}`;
            if (date) url += `&date=${date}`;

            fetch(url)
                .then(res => res.json())
                .then(data => {
                    document.querySelector('#sales-man').innerText = data.sales_man ?? 0;
                    document.querySelector('#orders-count').innerText = data.orders ?? 0;
                    document.querySelector('#total-sale').innerText = '₹' + (data.total_sale ?? 0);
                    document.querySelector('#total-products').innerText = data.total_products ?? 0;
                })
                .catch(error => {
                    console.error('Error fetching summary:', error);
                    document.querySelector('#sales-man').innerText = 0;
                    document.querySelector('#orders-count').innerText = 0;
                    document.querySelector('#total-sale').innerText = '₹0';
                    document.querySelector('#total-products').innerText = 0;
                });
        }

        // --- Tabs click handler ---
        document.querySelectorAll('.summary-tab').forEach(tab => {
            tab.addEventListener('click', function () {
                // reset flag & clear date
                isDateFilter = false;
                document.querySelector('#filter-date').value = '';

                document.querySelectorAll('.summary-tab').forEach(t => t.classList.remove('active'));
                this.classList.add('active');

                let period = this.dataset.period;
                fetchSummary(period);
            });
        });

        // --- Date filter button click ---
        document.querySelector('#filter-btn').addEventListener('click', function () {
            let selectedDate = document.querySelector('#filter-date').value;
            if (selectedDate) {
                isDateFilter = true;
                // keep current tab but send date override
                let activeTab = document.querySelector('.summary-tab.active').dataset.period;
                fetchSummary(activeTab, selectedDate);
            }
        });

        // --- Initial Load ---
        fetchSummary('today');
    });
</script>


