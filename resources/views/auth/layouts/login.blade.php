@extends('auth.app')

@section('title', 'Login')

@section('content')
    <div class="card-body">
        <form class="login100-form validate-form" onsubmit="event.preventDefault(); SubmitLogin();">
            <span class="login100-form-title">
                Login
            </span>
            <div class="wrap-input100 validate-input" data-bs-validate="Valid email is required: ex@abc.xyz">
                <input class="input100" type="text" name="email" id="email" placeholder="Email">
                <span class="focus-input100"></span>
                <span class="symbol-input100">
                    <i class="zmdi zmdi-email" aria-hidden="true"></i>
                </span>
            </div>
            <div class="wrap-input100 validate-input" data-bs-validate="Password is required">
                <input class="input100" type="password" name="password" id="password" placeholder="Password">
                <span class="focus-input100"></span>
                <span class="symbol-input100">
                    <i class="zmdi zmdi-lock" aria-hidden="true"></i>
                </span>
            </div>
            <div class="text-end pt-1">
                <p class="mb-0"><a href="{{ route('forgot.password') }}" class="text-primary ms-1">Forgot Password?</a>
                </p>
            </div>
            <div class="container-login100-form-btn">
                <button type="submit" class="login100-form-btn btn-primary">
                    Login
                </button>
            </div>
            <div class="text-center pt-3">
                <p class="text-dark mb-0">Not a member?<a href="{{ route('register') }}" class="text-primary ms-1">Create an
                        Account</a></p>
            </div>
        </form>
    </div>
@endsection


@push('scripts')
    <script>
        async function SubmitLogin() {
            try {
                const postBody = {
                    email: document.getElementById('email').value,
                    password: document.getElementById('password').value,
                };

                const response = await axios.post("/login", postBody, {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                            'content'),
                    }
                });

                console.log(response.data);

                if (response.status === 200) {
                    window.location.href = "/admin/dashboard";
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Login Failed',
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
