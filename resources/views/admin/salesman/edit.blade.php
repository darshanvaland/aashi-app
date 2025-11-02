@extends('admin.layouts.app')

@section('content')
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
                    <h3 class="fw-bold mb-0">SalesMan Edit</h3>
                    <div class="col-auto d-flex w-sm-100">
                        <a href="{{ route('salesman') }}">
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
                        <form action="{{ route('salesman.update', $salesman->id) }}" method="POST" enctype="multipart/form-data" id="salesman-form" class="container py-4">
                            @csrf

                            <div class="card shadow-sm mb-4">
                                <div class="card-header bg-primary text-white">
                                    <strong>Salesman Details</strong>
                                </div>
                                <div class="card-body row g-3">
                                    <!-- Name -->
                                    <div class="col-md-6">
                                        <label class="form-label">Name <span class="text-danger">*</span></label>
                                        <input type="text" name="name" placeholder="Enter full name"
                                            class="form-control @error('name') is-invalid @enderror"
                                            value="{{ old('name', $salesman->name) }}" required>
                                        @error('name')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>

                                    <!-- Mobile -->
                                    <div class="col-md-6">
                                        <label class="form-label">Mobile <span class="text-danger">*</span></label>
                                        <input type="text" name="mobile" placeholder="Enter mobile number"
                                            class="form-control @error('mobile') is-invalid @enderror"
                                            value="{{ old('mobile', $salesman->mobile) }}" required>
                                        @error('mobile')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>

                                    <!-- Email -->
                                    <div class="col-md-6">
                                        <label class="form-label">Email <span class="text-danger">*</span></label>
                                        <input type="email" name="email" placeholder="Enter email address"
                                            class="form-control @error('email') is-invalid @enderror"
                                            value="{{ old('email', $salesman->email) }}" required>
                                        @error('email')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>

                                    <!-- Monthly Target -->
                                    <div class="col-md-6">
                                        <label class="form-label">Monthly Target</label>
                                        <input type="text" name="month_target" placeholder="Enter monthly sales target"
                                            class="form-control"
                                            value="{{ old('month_target', $salesman->month_target) }}">
                                        @error('month_target')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>

                                    <!-- Profile Image -->
                                    <div class="col-md-6">
                                        <label class="form-label">Profile Image <span class="text-danger">*</span></label>
                                        <div class="d-flex align-items-center gap-3">
                                            <input type="file" name="profile_image" id="profile_image_input"
                                                class="form-control @error('profile_image') is-invalid @enderror" accept="image/*">
                                            <img id="profile_preview"
                                                src="{{ $salesman->profile_image ? asset('/' . $salesman->profile_image) : '' }}"
                                                class="rounded border"
                                                style="width: 80px; height: 80px; object-fit: cover; {{ $salesman->profile_image ? '' : 'display: none;' }}"
                                                alt="Preview">
                                        </div>
                                        @error('profile_image')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>

                                    <!-- Country -->
                                    <div class="col-md-6">
                                        <label class="form-label">Country <span class="text-danger">*</span></label>
                                        <select name="country" id="country" class="form-select form-control">
                                            <option value="">Select country</option>
                                            @foreach ($countries as $country)
                                                <option value="{{ $country->id }}" {{ $salesman->country == $country->id ? 'selected' : '' }}>
                                                    {{ $country->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('country')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>

                                    <!-- State -->
                                    <div class="col-md-6">
                                        <label class="form-label">State <span class="text-danger">*</span></label>
                                        <select name="state_id" id="state" class="form-select form-control">
                                            <option value="">Select state</option>
                                            @foreach ($states as $state)
                                                <option value="{{ $state->id }}" {{ $salesman->state == $state->id ? 'selected' : '' }}>
                                                    {{ $state->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('state_id')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>

                                    <!-- City -->
                                    <div class="col-md-6">
                                        <label class="form-label">City <span class="text-danger">*</span></label>
                                        <select name="city_id" id="city" class="form-select form-control">
                                            <option value="">Select city</option>
                                            @foreach ($cities as $city)
                                                <option value="{{ $city->id }}" {{ $salesman->city == $city->id ? 'selected' : '' }}>
                                                    {{ $city->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('city_id')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="text-end">
                                <button type="submit" class="btn btn-success px-4">Update Salesman</button>
                            </div>
                        </form>

                    </div> <!-- End Card Body -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JS Section -->
<script src="{{ asset('public/admin/js/salesman/salesman.js') }}" defer></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {
    // Your AJAX code here
    $('#country').on('change', function () {
        console.log('Country changed to: ' + $(this).val());
        var countryID = $(this).val();
        $('#state').html('<option value="">Loading...</option>');
        $('#city').html('<option value="">Select City</option>');
        
        if (countryID) {
            $.ajax({
                url: '{{ url("/get-states-by-country") }}/' + countryID,
                type: "GET",
                dataType: "json",
                success: function (data) {
                    $('#state').empty().append('<option value="">Select State</option>');
                    $.each(data, function (key, value) {
                        $('#state').append('<option value="' + value.id + '">' + value.name + '</option>');
                    });
                },
                error: function (xhr, status, error) {
                    console.log('Error fetching states: ' + error);
                }
            });
        } else {
            $('#state').html('<option value="">Select State</option>');
        }
    });

    $('#state').on('change', function () {
        var stateID = $(this).val();
        $('#city').html('<option value="">Loading...</option>');
        
        if (stateID) {
            $.ajax({
                url: '{{ url("/get-cities-by-state") }}/' + stateID,
                type: "GET",
                dataType: "json",
                success: function (data) {
                    $('#city').empty().append('<option value="">Select City</option>');
                    $.each(data, function (key, value) {
                        $('#city').append('<option value="' + value.id + '">' + value.name + '</option>');
                    });
                },
                error: function (xhr, status, error) {
                    console.log('Error fetching cities: ' + error);
                }
            });
        } else {
            $('#city').html('<option value="">Select City</option>');
        }
    });
});
</script>
<script>
    document.getElementById('profile_image_input').addEventListener('change', function (event) {
        const input = event.target;
        const preview = document.getElementById('profile_preview');

        if (input.files && input.files[0]) {
            const reader = new FileReader();

            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.style.display = 'block'; // Ensure it's visible if hidden initially
            };

            reader.readAsDataURL(input.files[0]);
        }
    });
</script>
@endsection