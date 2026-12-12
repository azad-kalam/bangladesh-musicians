@extends('frontend.frontend-page-master')
@section('page-title')
    {{ __('Register') }}
@endsection
@section('content')
    <section class="login-page-wrapper py-5 my-5">
        <div class="container p-5">
            <div class="card" style="max-width: 480px; margin: auto">

                <div class="card-header bg-secondary">
                    <h3 class="text-center text-white">Register New Account</h3>
                </div>

                <div class="card-body">
                    @include('backend.partials.message')
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('user.register') }}" method="post" enctype="multipart/form-data"
                        class="account-form">
                        @csrf
                        <input type="hidden" name="captcha_token" id="gcaptcha_token">

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="full_name" class="form-label">Full Name:</label>
                                    <input type="text" id="full_name" name="full_name" class="form-control" required />
                                </div>

                                <div class="form-group mb-3">
                                    <label for="father_name" class="form-label">Father’s Name:</label>
                                    <input type="text" id="father_name" name="father_name" class="form-control"
                                        required />
                                </div>

                                <div class="form-group mb-3">
                                    <label for="mother_name" class="form-label">Mother’s Name:</label>
                                    <input type="text" id="mother_name" name="mother_name" class="form-control"
                                        required />
                                </div>

                                <div class="form-group mb-3">
                                    <label for="date_of_birth" class="form-label">Date of Birth:</label>
                                    <input type="date" id="date_of_birth" name="date_of_birth" class="form-control"
                                        required />
                                </div>

                                <div class="form-group mb-3">
                                    <label for="mobile" class="form-label">Mobile Number:</label>
                                    <input type="tel" id="mobile" name="mobile" class="form-control"
                                        pattern="01[0-9]{9}" placeholder="01XXXXXXXXX" required />
                                </div>

                                <div class="form-group mb-3">
                                    <label for="email" class="form-label">Email:</label>
                                    <input type="email" id="email" name="email" class="form-control" required />
                                </div>

                                <div class="form-group mb-3">
                                    <label for="birth_certificate" class="form-label">Birth Certificate:</label>
                                    <input type="file" id="birth_certificate" name="birth_certificate"
                                        class="form-control" accept="image/*" required />
                                </div>

                                <div class="form-group mb-3">
                                    <label for="present_address" class="form-label">Present
                                        Address:</label>
                                    <textarea id="present_address" name="present_address" class="form-control" rows="4" required></textarea>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="permanent_address" class="form-label">Permanent
                                        Address:</label>
                                    <textarea id="permanent_address" name="permanent_address" class="form-control" rows="4" required></textarea>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="district_id" class="form-label">District:</label>

                                    <select id="district_id" name="district_id" class="form-select" required>
                                        <option value="">Select District</option>

                                        @foreach ($all_districts as $district)
                                            <option value="{{ $district->id }}">
                                                {{ $district->district_name }}
                                            </option>
                                        @endforeach

                                    </select>
                                </div>
                                <div class="form-group mb-3">
                                    <label for="upazila_id" class="form-label">Upazila:</label>

                                    <select id="upazila_id" name="upazila_id" class="form-select">
                                        <option value="">Select Upazila</option>
                                    </select>
                                </div>

                                <div class="from-group mb-3">
                                    <label for="user_photo" class="form-label">Choose Photo:</label>
                                    <input type="file" id="user_photo" name="user_ph
                                    oto" class="form-control"
                                        accept="image/*" required />
                                </div>

                                <div class="form-group mb-3">
                                    <label for="nid_file" class="form-label">Choose NID:</label>
                                    <input type="file" id="nid_file" name="nid_file" class="form-control"
                                        accept="image/*" />
                                </div>

                                <div class="form-group mb-3">
                                    <label for="ref_name" class="form-label">Reference Name:</label>
                                    <input type="text" id="ref_name" name="ref_name" class="form-control"
                                        required />
                                </div>

                                <div class="form-group mb-3">
                                    <label for="ref_mobile" class="form-label">Reference Mobile:</label>
                                    <input type="tel" id="ref_mobile" name="ref_mobile" class="form-control"
                                        required />
                                </div>

                                <div class="form-group mb-3">
                                    <label for="payment_method" class="form-label">Payment Method:</label>
                                    <select id="payment_method" name="payment_method" class="form-select" required>
                                        <option hidden>Select method</option>
                                        <option value="cash">Cash</option>
                                        <option value="bkash">bKash</option>
                                        <option value="nagad">Nagad</option>
                                        <option value="rocket">Rocket</option>
                                    </select>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="payment_month" class="form-label">Payment Date:</label>
                                    <input type="date" id="payment_month" name="payment_month" class="form-control"
                                        required />
                                </div>

                                <div class="form-group mb-3">
                                    <label for="payment_number" class="form-label">Sender Number:</label>
                                    <input type="tel" id="payment_number" name="payment_number" class="form-control"
                                        placeholder="01XXXXXXXXX" pattern="01[0-9]{9}" maxlength="11" required />
                                </div>

                                <div class="form-group mb-3">
                                    <label for="payment_amount" class="form-label">Amount Fee (BDT):</label>
                                    <input type="number" id="payment_amount" name="payment_amount" class="form-control"
                                        min="200" max="9999" />
                                </div>

                                <div class="form-group mb-3">
                                    <label for="organization" class="form-label">Organization/Band:</label>
                                    <input type="text" id="organization" name="organization" class="form-control" />
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <h6>Instrument Type:</h6>
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input type="checkbox" id="vocal" name="instruments[]" value="Vocal"
                                        class="form-check-input" />
                                    <label for="vocal" class="form-check-label">Vocal</label>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-check">
                                    <input type="checkbox" id="tabla" name="instruments[]" value="Tabla"
                                        class="form-check-input" />
                                    <label for="tabla">Tabla</label>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-check">
                                    <input type="checkbox" id="keyboard" name="instruments[]" value="Keyboard"
                                        class="form-check-input" />
                                    <label for="keyboard">Keyboard</label>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-check">
                                    <input type="checkbox" id="guitar" name="instruments[]" value="Guitar"
                                        class="form-check-input" />
                                    <label for="guitar">Guitar</label>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-check">
                                    <input type="checkbox" id="drum" name="instruments[]" value="Drum"
                                        class="form-check-input" />
                                    <label for="drum">Drum</label>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-check">
                                    <input type="checkbox" id="violin" name="instruments[]" value="Violin"
                                        class="form-check-input" />
                                    <label for="violin">Violin</label>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-check">
                                    <input type="checkbox" id="flute" name="instruments[]" value="Flute"
                                        class="form-check-input" />
                                    <label for="flute">Flute</label>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-check">
                                    <input type="checkbox" id="harmonium" name="instruments[]" value="Harmonium"
                                        class="form-check-input" />
                                    <label for="harmonium">Harmonium</label>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-check">
                                    <input type="checkbox" id="music_director" name="instruments[]"
                                        value="Music Director" class="form-check-input" />
                                    <label for="music_director">Music Director</label>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-check">
                                    <input type="checkbox" id="composer" name="instruments[]" value="Composer"
                                        class="form-check-input" />
                                    <label for="composer">Composer</label>
                                </div>
                            </div>

                            <div class="col-12 mb-3 mt-1 d-flex align-items-center gap-2">
                                <label for="instrument_other" class="form-label">Others</label>
                                <input type="text" id="instrument_other" name="instrument_other"
                                    class="form-control p-1" />
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="password" class="form-label">Password:</label>
                                    <input type="password" id="password" name="password" class="form-control"
                                        required />
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="confirm_password" class="form-label">Confirm
                                        Password:</label>
                                    <input type="password" id="confirm_password" name="confirm_password"
                                        class="form-control" required />
                                    <small id="passwordError" class="text-danger"></small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 d-flex justify-content-end gap-4 mt-4">
                                <button type="reset" class="btn btn-outline-danger">
                                    Reset
                                </button>
                                <button type="submit" class="btn btn-outline-success">
                                    Submit
                                </button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </section>
@endsection
@section('scripts')
    <script src="https://www.google.com/recaptcha/api.js?render={{ get_static_option('site_google_captcha_v3_site_key') }}">
    </script>
    <script>
        grecaptcha.ready(function() {
            grecaptcha.execute("{{ get_static_option('site_google_captcha_v3_site_key') }}", {
                action: 'homepage'
            }).then(function(token) {
                document.getElementById('gcaptcha_token').value = token;
            });
        });
    </script>
@endsection
