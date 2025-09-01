@extends('layouts.app')

@section('content')
    <div class="container mt-5 d-flex justify-content-center">
        <div class="card shadow-lg auth-card w-100" style="max-width: 500px;" id="authCard">
            <div class="card-body">
                <ul class="nav nav-pills w-100 mb-3" id="authTabs" role="tablist">
                    <li class="nav-item w-50" role="presentation">
                        <button class="nav-link {{ session('activeTab') !== 'signup' ? 'active' : '' }} w-100 text-center rounded-pill" id="login-tab" data-bs-toggle="tab"
                            data-bs-target="#login" type="button" role="tab">
                            LOGIN
                        </button>
                    </li>
                    <li class="nav-item w-50" role="presentation">
                        <button class="nav-link {{ session('activeTab') === 'signup' ? 'active' : '' }} w-100 text-center rounded-pill" id="signup-tab" data-bs-toggle="tab"
                            data-bs-target="#signup" type="button" role="tab">
                            SIGNUP
                        </button>
                    </li>
                </ul>

                <div class="tab-content mt-3" id="authTabsContent">
                    {{-- LOGIN TAB --}}
                    <div class="tab-pane fade {{ session('activeTab') !== 'signup' ? 'show active' : '' }}" id="login" role="tabpanel">
                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <div class="row mb-3">
                                <div class="col-md-8 offset-md-2 col-form-label text-md-end">
                                    <input id="email" type="email"
                                        class="form-control @error('email') is-invalid @enderror" name="email"
                                        value="{{ old('email') }}" required autocomplete="email" autofocus
                                        placeholder="Enter email or username">
                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-8 offset-md-2 col-form-label text-md-end">
                                    <input id="password" type="password"
                                        class="form-control @error('password') is-invalid @enderror" name="password"
                                        required autocomplete="current-password" placeholder="Enter Password">
                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-8 offset-md-2 text-md-end">
                                    @if (Route::has('password.request'))
                                        <a class="btn btn-link" href="{{ route('password.request') }}">
                                            {{ __('Forgot Password ?') }}
                                        </a>
                                    @endif
                                </div>
                            </div>

                            <div class="row mb-0">
                                <div class="col-md-8 offset-md-2">
                                    <button type="submit" class="btn btn-info text-white w-100 btn-lg rounded-pill">
                                        {{ __('LOG ME IN') }}
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    {{-- SIGNUP TAB --}}
                    <div class="tab-pane fade {{ session('activeTab') === 'signup' ? 'show active' : '' }}" id="signup" role="tabpanel">
                        <form method="POST" action="{{ route('register') }}">
                            @csrf
                            {{-- Radio Button List --}}
                            <div class="mb-3">
                                <label class="form-label d-block">Individual/Enterprise/Government*</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="type" id="Individual"
                                        value="Individual" checked>
                                    <label class="form-check-label" for="Individual">Individual</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="type" id="Enterprise"
                                        value="Enterprise">
                                    <label class="form-check-label" for="Enterprise">Enterprise</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="type" id="Government"
                                        value="Government">
                                    <label class="form-check-label" for="Government">Government</label>
                                </div>
                            </div>

                            {{-- Basic Fields --}}
                            <div class="row">
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">First Name</label>
                                    <input type="text" name="first_name" value="{{ old('first_name') }}"
                                        class="form-control @error('first_name') is-invalid @enderror" required>
                                    @error('first_name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Last Name</label>
                                    <input type="text" name="last_name" value="{{ old('last_name') }}"
                                        class="form-control @error('last_name') is-invalid @enderror">
                                    @error('last_name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" value="{{ old('email') }}"
                                    class="form-control @error('email') is-invalid @enderror" required>
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <input type="text" name="address" value="{{ old('address') }}"
                                    class="form-control @error('address') is-invalid @enderror" required>
                                @error('address')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Pincode</label>
                                    <input type="text" name="pincode" id="pincode" value="{{ old('pincode') }}"
                                        class="form-control @error('pincode') is-invalid @enderror" required>
                                    @error('pincode')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">City</label>
                                    <input type="text" name="city" id="city" value="{{ old('city') }}"
                                        class="form-control @error('city') is-invalid @enderror" required readonly>
                                    @error('city')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">State</label>
                                    <input type="text" name="state" id="state" value="{{ old('state') }}"
                                        class="form-control @error('state') is-invalid @enderror" required readonly>
                                    @error('state')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Country</label>
                                    <input type="text" name="country" id="country" value="{{ old('country') }}"
                                        class="form-control @error('country') is-invalid @enderror" required readonly>
                                    @error('country')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="mobile" class="form-label">Mobile Number</label>
                                <div class="d-flex">
                                    <input type="text" name="isd_code" id="isd_code" value="{{ old('isd_code') }}"
                                        class="form-control @error('isd_code') is-invalid @enderror"
                                        style="width: 100px; border-top-right-radius: 0; border-bottom-right-radius: 0;">
                                    <input type="text" name="mobile_number" value="{{ old('mobile_number') }}"
                                        class="form-control @error('mobile_number') is-invalid @enderror"
                                        style="border-top-left-radius: 0; border-bottom-left-radius: 0;">
                                    @error('isd_code')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    @error('mobile_number')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Fax</label>
                                    <input type="text" name="fax" value="{{ old('fax') }}"
                                        class="form-control @error('fax') is-invalid @enderror">
                                    @error('fax')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Phone</label>
                                    <input type="tel" name="phone" value="{{ old('phone') }}"
                                        class="form-control @error('phone') is-invalid @enderror">
                                    @error('phone')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" id="password"
                                    class="form-control @error('password') is-invalid @enderror" required minlength="6">
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required minlength="6">
                            </div>

                            <button type="submit" class="btn btn-info w-100 rounded-pill">SIGNUP</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js_content')
    <script>

        window.activeTab = @json(session('activeTab', 'login'));

        $('#pincode').on('keyup', function() {
            let pincode = $(this).val();
            if (pincode.length >= 3) {
                $.get(`/pincode-lookup/${pincode}`, function(data) {
                    $('#country').val(data.country);
                    $('#isd_code').val(data.isd_code);
                    $('#state').val(data.state);
                    $('#city').val(data.city);
                }).fail(function() {
                    $('#country, #isd_code, #state, #city').val('');
                    console.log('Invalid PIN code');
                });
            } else {
                $('#country, #isd_code, #state, #city').val('');
            }
        });
    </script>
@endsection
