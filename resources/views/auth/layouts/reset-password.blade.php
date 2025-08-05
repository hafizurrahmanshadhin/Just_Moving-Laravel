@extends('auth.app')

@section('title', 'Reset Password')

@section('content')
    <div class="row">
        <div class="col col-login mx-auto">
            <form class="card shadow-none" onsubmit="event.preventDefault(); resetPassword();">
                <div class="card-body">
                    <div class="text-center">
                        <span class="login100-form-title">
                            Reset Password
                        </span>
                        <p class="text-muted">Enter your new password and confirm password</p>
                    </div>
                    <div class="pt-3" id="reset">
                        <div class="form-group">
                            <label class="form-label" for="password">New Password:</label>
                            <input class="form-control" id="password" name="password" placeholder="Enter New Password"
                                type="password" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="password_confirmation">Confirm Password:</label>
                            <input class="form-control" id="password_confirmation" name="password_confirmation"
                                placeholder="Confirm New Password" type="password" required>
                        </div>
                        <div class="submit">
                            <button type="submit" class="btn btn-primary w-100">Reset Password</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection



@push('scripts')
    <script>
        async function resetPassword() {
            try {
                const password = document.getElementById('password').value;
                const password_confirmation = document.getElementById('password_confirmation').value;

                if (password !== password_confirmation) {
                    alert('Passwords do not match');
                    return;
                }

                const postBody = {
                    password,
                    password_confirmation
                };

                const email = sessionStorage.getItem("email");

                const response = await axios.post("/reset-password", postBody, {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                            'content'),
                        'email': email
                    }
                });

                if (response.status === 200) {
                    // alert('Password Reset Successfully');
                    sessionStorage.removeItem("email");
                    window.location.href = "/login";
                } else {
                    alert('Password Reset failed: ' + response.data.message);
                }
            } catch (error) {
                console.error(error);
                if (error.response && error.response.data) {
                    alert('Error: ' + error.response.data.message);
                } else {
                    alert('An unexpected error occurred.');
                }
            }
        }
    </script>
@endpush
