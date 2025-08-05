@extends('auth.app')

@section('title', 'Forgot Password')

@section('content')
    <div class="row">
        <div class="col col-login mx-auto">
            <form class="card shadow-none" onsubmit="event.preventDefault(); sendOtp();">
                <div class="card-body">
                    <div class="text-center">
                        <span class="login100-form-title">
                            Forgot Password
                        </span>
                        <p class="text-muted">Enter the email address registered on your account</p>
                    </div>
                    <div class="pt-3" id="forgot">
                        <div class="form-group">
                            <label class="form-label" for="email">E-Mail:</label>
                            <input class="form-control" id="email" name="email" placeholder="Enter Your Email"
                                type="email" required>
                        </div>
                        <div class="submit">
                            <button type="submit" class="btn btn-primary w-100">Submit</button>
                        </div>
                        <div class="text-center mt-4">
                            <p class="text-dark mb-0">Forgot It?<a class="text-primary ms-1"
                                    href="{{ route('login') }}">Send me Back</a></p>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection



@push('scripts')
    <script>
        async function sendOtp() {
            try {
                const email = document.getElementById('email').value;
                sessionStorage.setItem("email", email);

                const response = await axios.post("/send-otp", {
                    email
                }, {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                            'content'),
                    }
                });

                if (response.status === 200) {
                    // alert('OTP Code Sent Successfully');
                    window.location.href = "/verify-otp";
                } else {
                    alert('Failed to send OTP: ' + response.data.message);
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
