@extends('layouts.seven.auth.auth_layout')
@section('title', __('auth.register'))

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="logo-container mb-4 text-center">
                <img src="{{ public_asset('/images/air_jamaica_logo.png') }}" width="100" height="100" alt="Air Jamaica Virtual">
                <h3 class="text-center text-light mt-3 mb-0">Join Air Jamaica Virtual</h3>
                <p class="text-center text-light opacity-75">Create your pilot account and start your aviation journey</p>
            </div>
            <form method="post" action="{{ url('/register') }}" class="form-signin">
                @csrf
                <div class="card shadow-lg" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">
                    <div class="card-header text-white" style="background: linear-gradient(135deg, var(--jamaica-green) 0%, var(--jamaica-yellow) 100%); color: black !important;">
                        <h2 class="mb-0 text-center" style="color: black !important; font-weight: bold;">@lang('common.register')</h2>
                    </div>
                    <div class="card-body p-4">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">@lang('auth.fullname')</label>
                                    <div class="input-group">
                                        <span class="input-group-text" style="background: var(--jamaica-green); border-color: var(--jamaica-green); color: white;"><i class="bi bi-person"></i></span>
                                        <input type="text" name="name" id="name"
                                            class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" style="border-left: none;" />
                                    </div>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">@lang('auth.emailaddress')</label>
                                    <div class="input-group">
                                        <span class="input-group-text" style="background: var(--jamaica-green); border-color: var(--jamaica-green); color: white;"><i class="bi bi-envelope"></i></span>
                                        <input type="email" name="email" id="email"
                                            class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" style="border-left: none;" />
                                    </div>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="airline_id" class="form-label">@lang('common.airline')</label>
                                    <select name="airline_id" id="airline_id"
                                        class="form-select select2 @error('airline_id') is-invalid @enderror">
                                        @foreach ($airlines as $airline_id => $airline_label)
                                            <option value="{{ $airline_id }}" @if ($airline_id === old('airline_id')) selected @endif>
                                                {{ $airline_label }}</option>
                                        @endforeach
                                    </select>
                                    @error('airline_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="home_airport_id" class="form-label">@lang('airports.home')</label>
                                    <select name="home_airport_id" id="home_airport_id"
                                        class="form-select airport_search @if ($hubs_only) hubs_only @endif @error('home_airport_id') is-invalid @enderror">
                                        @foreach ($airports as $airport_id => $airport_label)
                                            <option value="{{ $airport_id }}">{{ $airport_label }}</option>
                                        @endforeach
                                    </select>
                                    @error('home_airport_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="country" class="form-label">@lang('common.country')</label>
                                    <select name="country" id="country"
                                        class="form-select select2 @error('country') is-invalid @enderror">
                                        @foreach ($countries as $country_id => $country_label)
                                            <option value="{{ $country_id }}" @if ($country_id === old('country')) selected @endif>
                                                {{ $country_label }}</option>
                                        @endforeach
                                    </select>
                                    @error('country')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="timezone" class="form-label">@lang('common.timezone')</label>
                                    <select name="timezone" id="timezone"
                                        class="form-select select2 @error('timezone') is-invalid @enderror">
                                        @foreach ($timezones as $group_name => $group_timezones)
                                            <optgroup label="{{ $group_name }}">
                                                @foreach ($group_timezones as $timezone_id => $timezone_label)
                                                    <option value="{{ $timezone_id }}"
                                                        @if ($timezone_id === old('timezone')) selected @endif>{{ $timezone_label }}
                                                    </option>
                                                @endforeach
                                            </optgroup>
                                        @endforeach
                                    </select>
                                    @error('timezone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                @if (setting('pilots.allow_transfer_hours') === true)
                                    <div class="mb-3">
                                        <label for="transfer_time" class="form-label">@lang('auth.transferhours')</label>
                                        <div class="input-group">
                                            <span class="input-group-text" style="background: var(--jamaica-green); border-color: var(--jamaica-green); color: white;"><i class="bi bi-clock"></i></span>
                                            <input type="number" name="transfer_time" id="transfer_time"
                                                class="form-control @error('transfer_time') is-invalid @enderror"
                                                value="{{ old('transfer_time') }}" style="border-left: none;" />
                                        </div>
                                        @error('transfer_time')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endif

                                <div class="mb-3">
                                    <label for="password" class="form-label">@lang('auth.password')</label>
                                    <div class="input-group">
                                        <span class="input-group-text" style="background: var(--jamaica-green); border-color: var(--jamaica-green); color: white;"><i class="bi bi-lock"></i></span>
                                        <input type="password" name="password" id="password"
                                            class="form-control @error('password') is-invalid @enderror" style="border-left: none;" />
                                    </div>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="password_confirmation" class="form-label">@lang('passwords.confirm')</label>
                                    <div class="input-group">
                                        <span class="input-group-text" style="background: var(--jamaica-green); border-color: var(--jamaica-green); color: white;"><i class="bi bi-shield-lock"></i></span>
                                        <input type="password" name="password_confirmation" id="password_confirmation"
                                            class="form-control @error('password_confirmation') is-invalid @enderror" style="border-left: none;" />
                                    </div>
                                    @error('password_confirmation')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        @if ($userFields)
                            @foreach ($userFields as $field)
                                <div class="mb-3">
                                    <label for="field_{{ $field->slug }}" class="form-label">{{ $field->name }}</label>
                                    <input type="text" name="field_{{ $field->slug }}" id="field_{{ $field->slug }}"
                                        class="form-control @error('field_' . $field->slug) is-invalid @enderror"
                                        value="{{ old('field_' . $field->slug) }}" />
                                    @error('field_' . $field->slug)
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endforeach
                        @endif

                        @if ($captcha['enabled'] === true)
                            <div class="mb-3">
                                <label for="h-captcha" class="form-label">@lang('auth.fillcaptcha')</label>
                                <div class="h-captcha" data-sitekey="{{ $captcha['site_key'] }}"></div>
                                @error('h-captcha-response')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        @endif

                        @if ($invite)
                            <input type="hidden" name="invite" value="{{ $invite->id }}" />
                            <input type="hidden" name="invite_token" value="{{ base64_encode($invite->token) }}" />
                        @endif

                        <div class="mb-3">
                            @include('auth.toc')
                            <br />
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input @error('toc_accepted') is-invalid @enderror" type="checkbox"
                                name="toc_accepted" id="toc_accepted">
                            <label class="form-check-label" for="toc_accepted">
                                @lang('auth.tocaccept')
                            </label>
                            @error('toc_accepted')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="hidden" name="opt_in" value="0" />
                            <input class="form-check-input" type="checkbox" name="opt_in" id="opt_in"
                                value="1" />
                            <label class="form-check-label" for="opt_in">
                                @lang('profile.opt-in-descrip')
                            </label>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-lg py-3" id="register_button" style="background: linear-gradient(135deg, var(--jamaica-green) 0%, var(--jamaica-yellow) 100%); border: none; color: black; font-weight: bold;">
                                <i class="bi bi-person-plus me-2"></i>@lang('auth.register')
                            </button>
                        </div>
                    </div>
                    <div class="card-footer text-center" style="background: rgba(0, 166, 81, 0.1); border-top: 1px solid var(--jamaica-green);">
                        <p class="mb-0">Already have an account? 
                            <a href="{{ url('/login') }}" class="text-decoration-none" style="color: var(--jamaica-green); font-weight: 600;">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Sign In Here
                            </a>
                        </p>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    @if ($captcha['enabled'])
        <script src="https://hcaptcha.com/1/api.js" async defer></script>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            new TomSelect('#airline_id');
            new TomSelect('#country');
            new TomSelect('#timezone');
            // Fallback: Ensure TomSelect is initialized for the home airport field
            if (window.TomSelect) {
                document.querySelectorAll('select.airport_search').forEach(function(element) {
                    if (!element.tomselect) {
                        new TomSelect(element, {
                            valueField: 'id',
                            labelField: 'description',
                            searchField: 'description',
                            load: function(query, callback) {
                                var url = new URL('{{ Config::get("app.url") }}/api/airports/search');
                                var params = {
                                    search: query,
                                    hubs: element.classList.contains('hubs_only') ? 1 : 0,
                                    page: 1,
                                    orderBy: 'id',
                                    sortedBy: 'asc'
                                };
                                Object.keys(params).forEach(key => url.searchParams.append(key, params[key]));
                                fetch(url)
                                    .then(response => response.json())
                                    .then(json => callback(json.data))
                                    .catch(()=>callback());
                            }
                        });
                    }
                });
            }
        });
    </script>
    @include('scripts.airport_search')
@endsection
