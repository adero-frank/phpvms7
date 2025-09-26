@extends('layouts.seven.auth.auth_layout')
@section('title', __('common.login'))

@section('content')
  <div class="d-flex flex-column justify-content-center align-items-center">
    <div class="logo-container mb-4">
      <img src="{{ public_asset('/images/air_jamaica_logo.png') }}" width="120" height="120" alt="Air Jamaica Virtual">
      <h3 class="text-center text-light mt-3 mb-0">Welcome Back</h3>
      <p class="text-center text-light opacity-75">Sign in to your pilot account</p>
    </div>
    <div class="card w-100 shadow-lg" style="max-width: 400px; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">
      <div class="card-body p-4">
        <form method="post" action="{{ url('/login') }}" class="form">
          @csrf
          <div class="mb-3">
            <label for="email" class="form-label">@lang('common.email') @lang('common.or') @lang('common.pilot_id')</label>
            <div class="input-group">
              <span class="input-group-text" style="background: var(--jamaica-green); border-color: var(--jamaica-green); color: white;"><i class="bi bi-person"></i></span>
              <input type="text" name="email" id="email" class="form-control" value="{{ old('email') }}" required style="border-left: none;">
            </div>
            @if ($errors->has('email'))
              <div class="text-danger">
                <strong>{{ $errors->first('email') }}</strong>
              </div>
            @endif
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">@lang('auth.password')</label>
            <div class="input-group">
              <span class="input-group-text" style="background: var(--jamaica-green); border-color: var(--jamaica-green); color: white;"><i class="bi bi-lock"></i></span>
              <input type="password" name="password" id="password" class="form-control" required style="border-left: none;">
            </div>
            @if ($errors->has('password'))
              <div class="text-danger">
                <strong>{{ $errors->first('password') }}</strong>
              </div>
            @endif
          </div>

          <div class="d-grid">
            <button type="submit" class="btn btn-lg py-3" style="background: linear-gradient(135deg, var(--jamaica-green) 0%, var(--jamaica-yellow) 100%); border: none; color: black; font-weight: bold;">
              <i class="bi bi-box-arrow-in-right me-2"></i>@lang('common.login')
            </button>
          </div>

          @if(config('services.discord.enabled'))
            <div class="d-grid mt-3">
              <a href="{{ route('oauth.redirect', ['provider' => 'discord']) }}" class="btn" style="background-color:#738ADB; color: white;">
                <i class="fab fa-discord me-2"></i>@lang('auth.loginwith', ['provider' => 'Discord'])
              </a>
            </div>
          @endif

          @if(config('services.ivao.enabled'))
            <div class="d-grid mt-3">
              <a href="{{ route('oauth.redirect', ['provider' => 'ivao']) }}" class="btn" style="background-color:#0d2c99; color: white;">
                <i class="fas fa-plane me-2"></i>@lang('auth.loginwith', ['provider' => 'IVAO'])
              </a>
            </div>
          @endif

          @if(config('services.vatsim.enabled'))
            <div class="d-grid mt-3">
              <a href="{{ route('oauth.redirect', ['provider' => 'vatsim']) }}" class="btn" style="background-color:#29B473; color: white;">
                <i class="fas fa-globe me-2"></i>@lang('auth.loginwith', ['provider' => 'VATSIM'])
              </a>
            </div>
          @endif
        </form>
      </div>
      <div class="card-footer d-flex justify-content-between" style="background: rgba(0, 166, 81, 0.1); border-top: 1px solid var(--jamaica-green);">
        <a href="{{ url('/register') }}" class="link text-decoration-none" style="color: var(--jamaica-green); font-weight: 600;">
          <i class="bi bi-person-plus me-1"></i>@lang('auth.createaccount')
        </a>
        <a href="{{ url('/password/reset') }}" class="link text-decoration-none" style="color: var(--jamaica-green); font-weight: 600;">
          <i class="bi bi-key me-1"></i>@lang('auth.forgotpassword')?
        </a>
      </div>
    </div>
  </div>
@endsection
