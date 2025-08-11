@extends('layouts.app')

{{-- This section defines the content that will be inserted into the layout --}}
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <!-- Card header with title -->
                <div class="card-header">{{ __('Verify Your Email Address') }}</div>

                <div class="card-body">
                    <!-- Display success message if verification link was resent -->
                    @if (session('resent'))
                        <div class="alert alert-success" role="alert">
                            {{ __('A fresh verification link has been sent to your email address.') }}
                        </div>
                    @endif

                    <!-- Informational message about email verification -->
                    {{ __('Before proceeding, please check your email for a verification link.') }}
                    {{ __('If you did not receive the email') }},

                    <!-- Form to resend verification email -->
                    <form class="d-inline" method="POST" action="{{ route('verification.resend') }}">
                        @csrf <!-- CSRF token for security -->
                        <button type="submit" class="btn btn-link p-0 m-0 align-baseline">{{ __('click here to request another') }}</button>.
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
