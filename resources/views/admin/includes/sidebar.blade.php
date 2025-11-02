<!-- sidebar -->
        <div class="sidebar px-4 py-4 py-md-4 me-0">
            <div class="d-flex flex-column h-100">
                <a href="{{ route('dashboard') }}" class="mb-0 brand-icon">
                    <span class="logo-icon">
                        <i class="bi bi-bag-check-fill fs-4"></i>
                    </span>
                    <span class="logo-text">Aashi App</span>
                </a>
                <!-- Menu: main ul -->
                <ul class="menu-list flex-grow-1 mt-3">
                    <li><a class="m-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="icofont-home fs-5"></i> <span>Dashboard</span></a></li>
                    <li class="collapsed">
                        <a class="m-link {{ request()->routeIs('product') ? 'active' : '' }} {{ request()->routeIs('product.addProduct') ? 'active' : '' }}" data-bs-toggle="collapse" data-bs-target="#menu-product" href="#">
                            <i class="icofont-truck-loaded fs-5"></i> <span>Products</span> <span class="arrow icofont-rounded-down ms-auto text-end fs-5"></span></a>
                            <!-- Menu: Sub menu ul -->
                            <ul class="sub-menu collapse" id="menu-product">
                                <li><a class="ms-link {{ request()->routeIs('product') ? 'active' : '' }}" href="{{ route('product') }}">Product List</a></li>
                                <li><a class="ms-link {{ request()->routeIs('product.addProduct') ? 'active' : '' }}" href="{{ route('product.addProduct') }}">Product Add</a></li>
                  
                            </ul>
                    </li>
                    <li class="collapsed">
                        <a class="m-link {{ request()->routeIs('salesman') ? 'active' : '' }} {{ request()->routeIs('salesman.addSalesman') ? 'active' : '' }}" data-bs-toggle="collapse" data-bs-target="#menu-salesman" href="#">
                            <i class="icofont-truck-loaded fs-5"></i> <span>SalesMan</span> <span class="arrow icofont-rounded-down ms-auto text-end fs-5"></span></a>
                            <!-- Menu: Sub menu ul -->
                            <ul class="sub-menu collapse" id="menu-salesman">
                                <li><a class="ms-link {{ request()->routeIs('salesman') ? 'active' : '' }}" href="{{ route('salesman') }}">SalesMan List</a></li>
                                <li><a class="ms-link {{ request()->routeIs('salesman.addSalesman') ? 'active' : '' }}" href="{{ route('salesman.addSalesman') }}">SalesMan Add</a></li>
                  
                            </ul>
                    </li>
                    <li class="collapsed">
                        <a class="m-link {{ request()->routeIs('order') ? 'active' : '' }} {{ request()->routeIs('order.details') ? 'active' : '' }} " href="{{ route('order') }}">
                            <i class="icofont-chart-flow fs-5"></i> <span>Orders</span></a>
                    </li>
                    <li class="collapsed">
                        <a class="m-link {{ request()->routeIs('brand') ? 'active' : '' }}" href="{{ route('brand') }}">
                            <i class="icofont-chart-flow fs-5"></i> <span>Brand</span></a>
                    </li>
                
                    <li class="collapsed">
                        <a class="m-link {{ request()->routeIs('material') ? 'active' : '' }}" href="{{ route('material') }}">
                            <i class="icofont-chart-flow fs-5"></i> <span>Material</span></a>
                    </li>
                    <li class="collapsed">
                        <a class="m-link {{ request()->routeIs('pattern') ? 'active' : '' }}" href="{{ route('pattern') }}">
                            <i class="icofont-chart-flow fs-5"></i> <span>Pattern</span></a>
                    </li>

                    <li class="collapsed">
                        <a class="m-link {{ request()->routeIs('producttype') ? 'active' : '' }}" href="{{ route('producttype') }}">
                            <i class="icofont-chart-flow fs-5"></i> <span>Product Type</span></a>
                    </li>
                    <li class="collapsed">
                        <a class="m-link {{ request()->routeIs('category') ? 'active' : '' }}" href="{{ route('category') }}">
                            <i class="icofont-chart-flow fs-5"></i> <span>Categories</span></a>
                    </li>
                    <li class="collapsed">
                        <a class="m-link {{ request()->routeIs('productfeature') ? 'active' : '' }}" href="{{ route('productfeature') }}">
                            <i class="icofont-chart-flow fs-5"></i> <span>Product Fetaure</span></a>
                    </li>
                    <li class="collapsed">
                        <a class="m-link {{ request()->routeIs('sub_category') ? 'active' : '' }}" href="{{ route('sub_category') }}">
                            <i class="icofont-chart-flow fs-5"></i> <span>Sub Categories</span></a>
                    </li>
                    <li class="collapsed">
                        <a class="m-link {{ request()->routeIs('banners') ? 'active' : '' }}" href="{{ route('banners') }}">
                            <i class="icofont-chart-flow fs-5"></i> <span>Banners</span></a>
                    </li>
                    <li class="collapsed">
                        <a class="m-link {{ request()->routeIs('feedback') ? 'active' : '' }}" href="{{ route('feedback') }}">
                            <i class="icofont-chart-flow fs-5"></i> <span>FeedBack</span></a>
                    </li>
                </ul>
                <!-- Menu: menu collepce btn -->
                <button type="button" class="btn btn-link sidebar-mini-btn text-light">
                    <span class="ms-2"><i class="icofont-bubble-right"></i></span>
                </button>
            </div>
        </div>                