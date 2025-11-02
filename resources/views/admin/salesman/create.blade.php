@extends('admin.layouts.app')

@section('content')
<div class="body d-flex py-lg-3 py-md-2">
    <div class="container-xxl">
        {{-- Page Header --}}
        <div class="row align-items-center">
            <div id="message-pop-up" class="alert alert-dismissible fade show" role="alert" style="display: none">
                <span id="success-message"></span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <div class="border-0 mb-4">
                <div class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
                    <h3 class="fw-bold mb-0">Add Sales Man</h3>
                    <a href="{{ route('salesman') }}" class="btn btn-primary btn-set-task">Back</a>
                </div>
            </div>
        </div>

        {{-- Form Section --}}
        <div class="row clearfix g-3">
            <div class="col-sm-12">
                <div class="card mb-3">
                    <div class="card-body">
                        <form action="{{ route('salesman.store') }}" method="POST" enctype="multipart/form-data" class="container py-4">
                            @csrf

                            <div class="card shadow-sm mb-4">
                                <div class="card-header bg-primary text-white">
                                    <strong>Sales Man Details</strong>
                                </div>
                                <div class="card-body row g-3">
                                    <!-- Name -->
                                    <div class="col-md-6">
                                        <label class="form-label">Name <span class="text-danger">*</span></label>
                                        <input type="text" name="name" placeholder="Enter full name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}">
                                        @error('name')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>

                                    <!-- Mobile -->
                                    <div class="col-md-6">
                                        <label class="form-label">Mobile <span class="text-danger">*</span></label>
                                        <input type="text" name="mobile" placeholder="Enter mobile number" class="form-control @error('mobile') is-invalid @enderror" value="{{ old('mobile') }}">
                                        @error('mobile')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>

                                    <!-- Email -->
                                    <div class="col-md-6">
                                        <label class="form-label">Email <span class="text-danger">*</span></label>
                                        <input type="email" name="email" placeholder="Enter email address" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
                                        @error('email')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>

                                    <!-- Profile Image -->
                                    <div class="col-md-6">
                                        <label class="form-label">Profile Image <span class="text-danger">*</span></label>
                                        <div class="d-flex align-items-center gap-3">
                                            <input type="file" name="profile_image" id="profile_image_input" class="form-control @error('profile_image') is-invalid @enderror" accept="image/*">
                                            <img id="profile_preview" src="" class="rounded border" style="width: 80px; height: 80px; object-fit: cover; display: none;">
                                        </div>
                                        @error('profile_image')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>

                                    <!-- Monthly Target -->
                                    <div class="col-md-12">
                                        <label for="month_target" class="form-label">Monthly Target</label>
                                        <input type="text" name="month_target" placeholder="Enter monthly sales target" class="form-control @error('month_target') is-invalid @enderror" id="month_target" value="{{ old('month_target') }}">
                                        @error('month_target')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>

                                    <!-- Password -->
                                    <div class="col-md-6">
                                        <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                                        <input type="password" name="password" id="password" placeholder="Enter password" class="form-control @error('password') is-invalid @enderror">
                                        @error('password')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>

                                    <!-- Confirm Password -->
                                    <div class="col-md-6">
                                        <label for="password_confirmation" class="form-label">Confirm Password <span class="text-danger">*</span></label>
                                        <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Re-enter password" class="form-control">
                                    </div>

                                    <!-- Country -->
                                    <div class="col-md-4">
                                        <label class="form-label">Country <span class="text-danger">*</span></label>
                                        <select name="country_id" id="country" class="form-select @error('country_id') is-invalid @enderror">
                                            <option value="">Select country</option>
                                            @foreach ($data['countries'] as $country)
                                                <option value="{{ $country->id }}" {{ old('country_id') == $country->id ? 'selected' : '' }}>
                                                    {{ $country->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('country_id')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>

                                    <!-- State -->
                                    <div class="col-md-4">
                                        <label class="form-label">State <span class="text-danger">*</span></label>
                                        <select name="state_id" id="state" class="form-select @error('state_id') is-invalid @enderror">
                                            <option value="">Select state</option>
                                        </select>
                                        @error('state_id')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>

                                    <!-- City -->
                                    <div class="col-md-4">
                                        <label class="form-label">City <span class="text-danger">*</span></label>
                                        <select name="city_id" id="city" class="form-select @error('city_id') is-invalid @enderror">
                                            <option value="">Select city</option>
                                        </select>
                                        @error('city_id')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="text-end">
                                <button type="submit" class="btn btn-success px-4">Save Salesman</button>
                            </div>
                        </form>

                    </div> {{-- End Card Body --}}
                </div>
            </div>
        </div>
    </div>
</div>

{{-- JS Section --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function () {
    // Load states when country is selected
    $('#country').on('change', function () {
        var countryID = $(this).val();
        $('#state').html('<option value="">Loading...</option>');
        $('#city').html('<option value="">Select City</option>');

        if (countryID) {
            $.ajax({
                url: '{{ url("get-states-by-country") }}/' + countryID,
                type: "GET",
                success: function (res) {
                    $('#state').empty().append('<option value="">Select State</option>');
                    $.each(res, function (key, value) {
                        $('#state').append('<option value="' + value.id + '">' + value.name + '</option>');
                    });
                }
            });
        }
    });

    // Load cities when state is selected
    $('#state').on('change', function () {
        var stateID = $(this).val();
        $('#city').html('<option value="">Loading...</option>');

        if (stateID) {
            $.ajax({
                url: '{{ url("get-cities-by-state") }}/' + stateID,
                type: "GET",
                success: function (res) {
                    $('#city').empty().append('<option value="">Select City</option>');
                    $.each(res, function (key, value) {
                        $('#city').append('<option value="' + value.id + '">' + value.name + '</option>');
                    });
                }
            });
        }
    });
});
</script>
<script>
document.getElementById('profile_image_input').addEventListener('change', function (event) {
    const preview = document.getElementById('profile_preview');
    const file = event.target.files[0];

    if (file) {
        const reader = new FileReader();
        reader.onload = function (e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    } else {
        preview.src = '';
        preview.style.display = 'none';
    }
});
</script>
@endsection
