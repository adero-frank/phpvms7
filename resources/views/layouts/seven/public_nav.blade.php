<nav class="navbar navbar-expand-lg public-nav">
    <div class="container">
        <a href="{{ url('/') }}" class="navbar-brand">
            <img src="{{ public_asset('/assets/img/air jamaica logo copy.png') }}" alt="{{ config('app.name') }} Logo" />
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNavbar"
            aria-controls="publicNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="publicNavbar">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/') }}">
                        <i class="fas fa-home"></i> Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('frontend.about') }}">
                        <i class="bi bi-info-circle"></i> About Us
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('frontend.contact') }}">
                        <i class="bi bi-envelope"></i> Contact
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('frontend.partners') }}">
                        <i class="bi bi-handshake"></i> Partners
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('frontend.livemap.index') }}">
                        <i class="bi bi-globe"></i> Live Map
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('frontend.pilots.index') }}">
                        <i class="bi bi-people"></i> Pilots
                    </a>
                </li>
                @if (!Auth::check())
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/register') }}">
                            <i class="bi bi-person-vcard"></i> Register
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-light btn-sm ms-2" href="{{ url('/login') }}">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </a>
                    </li>
                @else
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="{{ public_asset('/assets/img/air jamaica logo copy.png') }}" style="height: 32px; width: 32px; border-radius: 50%; object-fit: cover;">
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('frontend.dashboard.index') }}">
                                <i class="bi bi-speedometer2"></i> Pilot Center
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('frontend.profile.index') }}">
                                <i class="bi bi-person"></i> Profile
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('frontend.flights.index') }}">
                                <i class="bi bi-airplane"></i> Flights
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('frontend.pireps.index') }}">
                                <i class="bi bi-journal-check"></i>&nbsp;&nbsp;{{ trans_choice('common.pirep', 2) }}
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('frontend.flights.bids') }}">
                                <i class="bi bi-bookmark-check"></i>&nbsp;&nbsp;{{ trans_choice('flights.mybid', 2) }}
                            </a></li>
                            @can('access_admin')
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ url('/admin') }}">
                                <i class="bi bi-gear"></i>&nbsp;&nbsp;@lang('common.administration')
                            </a></li>
                            @endcan
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ url('/logout') }}">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </a></li>
                        </ul>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</nav>
