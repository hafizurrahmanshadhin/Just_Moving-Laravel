@extends('auth.app')

@section('title', 'Registration')

@section('content')
    <div class="card-body">
        <form class="login100-form validate-form" onsubmit="event.preventDefault(); onRegistration();">
            <span class="login100-form-title">
                Registration
            </span>

            <div class="wrap-input100 validate-input">
                <input class="input100" type="text" name="name" id="name" placeholder="Enter Name">
                <span class="focus-input100"></span>
                <span class="symbol-input100">
                    <i class="mdi mdi-account" aria-hidden="true"></i>
                </span>
            </div>

            <div class="wrap-input100 validate-input">
                <input class="input100" type="text" name="email" id="email" placeholder="Email">
                <span class="focus-input100"></span>
                <span class="symbol-input100">
                    <i class="zmdi zmdi-email" aria-hidden="true"></i>
                </span>
            </div>

            <div class="wrap-input100 validate-input">
                <input class="input100" type="password" name="password" id="password" placeholder="Password">
                <span class="focus-input100"></span>
                <span class="symbol-input100">
                    <i class="zmdi zmdi-lock" aria-hidden="true"></i>
                </span>
            </div>

            <div class="wrap-input100 validate-input">
                <input class="input100" type="password" name="password_confirmation" id="password_confirmation"
                    placeholder="Password Confirmation">
                <span class="focus-input100"></span>
                <span class="symbol-input100">
                    <i class="zmdi zmdi-lock" aria-hidden="true"></i>
                </span>
            </div>

            <div class="wrap-input100 validate-input">
                <select class="input100" name="role" id="role">
                    <option value="">Select Role</option>
                    <option value="agency">Agency</option>
                </select>
                <span class="focus-input100"></span>
                <span class="symbol-input100">
                    <i class="mdi mdi-account-circle" aria-hidden="true"></i>
                </span>
            </div>

            <label class="custom-control custom-checkbox mt-4">
                <input type="checkbox" class="custom-control-input" required>
                <span class="custom-control-label">Agree to the <a href="#">terms and policy</a></span>
            </label>

            <div class="container-login100-form-btn">
                <button type="submit" class="login100-form-btn btn-primary">
                    Register
                </button>
            </div>

            <div class="text-center pt-3">
                <p class="text-dark mb-0">Already have an account? <a href="{{ route('login') }}"
                        class="text-primary ms-1">Sign
                        In</a>
                </p>
            </div>
        </form>
    </div>
@endsection


@push('scripts')
    <script>
        async function onRegistration() {
            try {
                const postBody = {
                    name: document.getElementById('name').value,
                    email: document.getElementById('email').value,
                    password: document.getElementById('password').value,
                    password_confirmation: document.getElementById('password_confirmation').value,
                    role: document.getElementById('role').value,
                };

                const response = await axios.post("/register", postBody, {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                            'content'),
                    }
                });

                console.log(response.data);

                if (response.status === 200) {
                    const userStatus = response.data.data.status;
                    if (userStatus === 'active') {
                        window.location.href = "/admin/dashboard";
                    } else {
                        Swal.fire({
                            icon: 'success',
                            title: 'Registration Successful!',
                            text: 'Please wait for admin approval.',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            window.location.href = "/login";
                        });
                    }
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Registration Failed',
                        text: response.data.message,
                        confirmButtonText: 'OK'
                    });
                }
            } catch (error) {
                console.error(error);
                if (error.response && error.response.data) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: error.response.data.message,
                        confirmButtonText: 'OK'
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'An unexpected error occurred',
                        text: 'Please try again later.',
                        confirmButtonText: 'OK'
                    });
                }
            }
        }
    </script>
@endpush
