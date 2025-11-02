@extends('admin.layouts.app')

@section('content')
            <!-- Body: Body -->
            <div class="body d-flex py-3">
                <div class="container-xxl">
                    <div class="row align-items-center">
                        <div class="border-0 mb-4">
                            <div class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
                                <h3 class="fw-bold mb-0">Admin Profile</h3>
                            </div>
                        </div>  
                    </div> <!-- Row end  -->
                    <div class="row g-3">
                        <div class="col-xl-4 col-lg-5 col-md-12">
                            <div class="card profile-card flex-column mb-3">
                                <div class="card-header py-3 d-flex justify-content-between bg-transparent border-bottom-0">
                                    <h6 class="mb-0 fw-bold ">Profile</h6>
                                </div>
                                <div class="card-body d-flex profile-fulldeatil flex-column">
                                    <div class="profile-block text-center w220 mx-auto">
                                        <a href="#">
                                            <img src="{{asset('/'.$admin->profile_image)}}" alt="" class="avatar xl rounded img-thumbnail shadow-sm">
                                        </a>
                                        {{-- <button class="btn btn-primary" style="position: absolute;top:15px;right: 15px;" data-bs-toggle="modal" data-bs-target="#editprofile"><i class="icofont-edit"></i></button> --}}
                                        <div class="about-info d-flex align-items-center mt-3 justify-content-center flex-column">
                                            @if($admin->role=='1')
                                            <span class="text-muted small">Super Admin</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="profile-info w-100">
                                        <h6  class="mb-0 mt-2  fw-bold d-block fs-6 text-center">{{$admin->name}}</h6>
            
                                        {{-- <p class="mt-2">Duis felis ligula, pharetra at nisl sit amet, ullamcorper fringilla mi. Cras luctus metus non enim porttitor sagittis. Sed tristique scelerisque arcu id dignissim.</p> --}}
                                        <div class="row g-2 pt-2">
                                            <div class="col-xl-12">
                                                <div class="d-flex align-items-center">
                                                    <i class="icofont-ui-touch-phone"></i>
                                                    <span class="ms-2">{{$admin->mobile}} </span>
                                                </div>
                                            </div>
                                            <div class="col-xl-12">
                                                <div class="d-flex align-items-center">
                                                    <i class="icofont-email"></i>
                                                    <span class="ms-2">{{$admin->email}}</span>
                                                </div>
                                            </div>
                                            <div class="col-xl-12">
                                                <div class="d-flex align-items-center">
                                                    <i class="icofont-address-book"></i>
                                                    <span class="ms-2">{{$admin->address}}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        
                        </div>
                        <div class="col-xl-8 col-lg-7 col-md-12">
                            <div class="card mb-3">
                                <div class="card-header py-3 d-flex justify-content-between bg-transparent border-bottom-0">
                                    <h6 class="mb-0 fw-bold ">Profile Settings</h6>
                                </div>
                                <div class="card-body">
                                    <form class="row g-4" action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" >
                                        @csrf
                                        {{-- <form class="row g-4" > --}}
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control" id="name" placeholder="Enter name here" name="fullname" value="{{$admin->name}}" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '').replace(/\s+/g, ' ').trimStart();">
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label class="form-label">Mobile Number <span class="text-danger">*</span></label>
                                                    <input type="text" value="{{$admin->mobile}}" name="mobile" class="form-control mb-3" id="mobile" maxlength="12"
                                                    minlength="10" required
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 15);"
                                                    placeholder="Enter your mobile number">
                                                </div>
                                            </div>
                                            <!-- Profile Image -->
                                            <div class="col-md-6 col-sm-12">
                                                <label class="form-label">Profile Image <span class="text-danger">*</span></label>
                                                <div class="d-flex align-items-center gap-3">
                                                    <input type="file" name="profile_image" id="profile_image_input" class="form-control @error('profile_image') is-invalid @enderror" accept="image/*">
                                                    @if ($admin->profile_image)
                                                        <img id="profile_preview" src="{{ asset($admin->profile_image) }}" class="rounded border" style="width: 80px; height: 80px; object-fit: cover; display: block;">
                                
                                                    @endif
                                                </div>
                                                @error('profile_image')<small class="text-danger">{{ $message }}</small>@enderror
                                            </div>
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label class="form-label">Address <span class="text-danger">*</span></label>
                                                    <textarea class="form-control" id="address" placeholder="Enter address here" name="address"  aria-label="With textarea">{{ $admin->address }}</textarea>
                                                </div>
                                            </div>
                                            
                                            <!-- Country -->
                                            <div class="col-sm-6 col-md-6 col-lg-4">
                                                <label class="form-label">Country <span class="text-danger">*</span></label>
                                                <select name="country_id" id="country" class="form-select @error('country_id') is-invalid @enderror">
                                                    <option value="">Select country</option>
                                                    @foreach ($data['countries'] as $country)
                                                        <option value="{{ $country->id }}" {{ old('country_id' , $admin->country ?? '') == $country->id ? 'selected' : '' }}>
                                                            {{ $country->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('country_id')<small class="text-danger">{{ $message }}</small>@enderror
                                            </div>

                                            <!-- State -->
                                            <div class="col-sm-6 col-md-6 col-lg-4">
                                                <label class="form-label">State <span class="text-danger">*</span></label>
                                                <select name="state_id" id="state" class="form-select @error('state_id') is-invalid @enderror">
                                                    <option value="">Select state</option>
                                                </select>
                                                @error('state_id')<small class="text-danger">{{ $message }}</small>@enderror
                                            </div>

                                            <!-- City -->
                                            <div class="col-sm-6 col-md-6 col-lg-4">
                                                <label class="form-label">City <span class="text-danger">*</span></label>
                                                <select name="city_id" id="city" class="form-select @error('city_id') is-invalid @enderror">
                                                    <option value="">Select city</option>
                                                </select>
                                                @error('city_id')<small class="text-danger">{{ $message }}</small>@enderror
                                            </div>
                                        </div>
                                            
                                            <div class="col-12 mt-4">
                                                <button type="submit" class="btn btn-primary text-uppercase px-5">SAVE</button>
                                            </div>
                                    </form>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
        
           

           
        </div>  
    </div>
{{-- JS Section --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
// $(document).ready(function () {
//     // Load states when country is selected
//     $('#country').on('change', function () {
//         var countryID = $(this).val();
//         $('#state').html('<option value="">Loading...</option>');
//         $('#city').html('<option value="">Select City</option>');

//         if (countryID) {
//             $.ajax({
//                 url: '{{ url("get-states-by-country") }}/' + countryID,
//                 type: "GET",
//                 success: function (res) {
//                     $('#state').empty().append('<option value="">Select State</option>');
//                     $.each(res, function (key, value) {
//                         $('#state').append('<option value="' + value.id + '">' + value.name + '</option>');
//                     });
//                 }
//             });
//         }
//     });

//     // Load cities when state is selected
//     $('#state').on('change', function () {
//         var stateID = $(this).val();
//         $('#city').html('<option value="">Loading...</option>');

//         if (stateID) {
//             $.ajax({
//                 url: '{{ url("get-cities-by-state") }}/' + stateID,
//                 type: "GET",
//                 success: function (res) {
//                     $('#city').empty().append('<option value="">Select City</option>');
//                     $.each(res, function (key, value) {
//                         $('#city').append('<option value="' + value.id + '">' + value.name + '</option>');
//                     });
//                 }
//             });
//         }
//     });
// });
$(document).ready(function () {
    // Get saved values from DB
    var oldCountry = "{{ $admin->country ?? '' }}";
    var oldState   = "{{ $admin->state ?? '' }}";
    var oldCity    = "{{ $admin->city ?? '' }}";

    // Function to load states
    function loadStates(countryID, selectedState, selectedCity) {
        if (countryID) {
            $.ajax({
                url: '{{ url("get-states-by-country") }}/' + countryID,
                type: "GET",
                success: function (res) {
                    $('#state').empty().append('<option value="">Select State</option>');
                    $.each(res, function (key, value) {
                        $('#state').append('<option value="' + value.id + '">' + value.name + '</option>');
                    });

                    if (selectedState) {
                        $('#state').val(selectedState);
                        loadCities(selectedState, selectedCity); // load cities after state is set
                    }
                }
            });
        }
    }

    // Function to load cities
    function loadCities(stateID, selectedCity) {
        if (stateID) {
            $.ajax({
                url: '{{ url("get-cities-by-state") }}/' + stateID,
                type: "GET",
                success: function (res) {
                    $('#city').empty().append('<option value="">Select City</option>');
                    $.each(res, function (key, value) {
                        $('#city').append('<option value="' + value.id + '">' + value.name + '</option>');
                    });

                    if (selectedCity) {
                        $('#city').val(selectedCity);
                    }
                }
            });
        }
    }

    // When user selects manually
    $('#country').on('change', function () {
        var countryID = $(this).val();
        loadStates(countryID, null, null);
    });

    $('#state').on('change', function () {
        var stateID = $(this).val();
        loadCities(stateID, null);
    });

    // ✅ When editing → run auto-load
    if (oldCountry) {
        $('#country').val(oldCountry); // set country
        loadStates(oldCountry, oldState, oldCity); // then load states & cities
    }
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