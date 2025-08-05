@extends('auth.app')

@section('title', 'Verify OTP')

@section('content')
    <div class="row">
        <div class="col col-login mx-auto">
            <form class="card shadow-none" onsubmit="event.preventDefault(); verifyOtp();">
                <div class="card-body">
                    <div class="text-center">
                        <span class="login100-form-title">
                            Verify OTP
                        </span>
                        <p class="text-muted">Enter the 4-digit OTP sent to your email address</p>
                    </div>
                    <div class="pt-3" id="verify">
                        <div class="form-group">
                            <label class="form-label" for="otp">OTP:</label>
                            <input class="form-control" id="otp" name="otp" placeholder="Enter 4-digit OTP"
                                type="text" maxlength="4" required>
                        </div>
                        <div class="submit">
                            <button type="submit" class="btn btn-primary w-100">Verify OTP</button>
                        </div>
                        <div class="text-center mt-4">
                            <p class="text-dark mb-0">Didn't receive it? <a class="text-primary ms-1"
                                    href="{{ route('forgot.password') }}">Resend OTP</a></p>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        async function verifyOtp() {
            try {
                const postBody = {
                    otp: document.getElementById('otp').value
                }

                const email = sessionStorage.getItem("email");

                const response = await axios.post("/verify-otp", postBody, {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                            'content'),
                        'email': email
                    }
                });

                if (response.status === 200) {
                    // alert('OTP Verified Successfully');
                    window.location.href = "/reset-password";
                } else {
                    alert('OTP Verification failed: ' + response.data.message);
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
