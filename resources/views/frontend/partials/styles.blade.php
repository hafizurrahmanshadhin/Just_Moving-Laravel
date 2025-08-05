@php
    $systemSetting = App\Models\SystemSetting::first();
@endphp

{{-- FAVICON --}}
<link rel="shortcut icon" type="image/x-icon"
    href="{{ isset($systemSetting->favicon) && !empty($systemSetting->favicon) ? asset($systemSetting->favicon) : asset('images/png/homiez device.png') }}" />

<style>
    body {
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        background-color: #f0f0f0;
        position: relative;
    }

    .responsive-img {
        max-width: 100%;
        height: auto;
    }

    .buttons {
        position: absolute;
        top: 20px;
        right: 20px;
        display: flex;
        flex-direction: column;
    }

    .btn {
        padding: 10px 20px;
        margin: 5px;
        border: none;
        border-radius: 5px;
        color: #fff;
        font-size: 16px;
        cursor: pointer;
        text-decoration: none;
        text-align: center;
    }

    .btn-login {
        background-color: #007bff;
    }

    .btn-register {
        background-color: #28a745;
    }

    .btn-login:hover {
        background-color: #0056b3;
    }

    .btn-register:hover {
        background-color: #218838;
    }
</style>
