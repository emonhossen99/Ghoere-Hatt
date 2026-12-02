<section class="sc-info-nav-sec">
    <div class="container">
        <div class="sc-info-nav" role="navigation" aria-label="Store Information">
            <ul>
                @foreach($cmnmenu as $value)
                @php
                    $isPolicyActive = request()->is('page/' . $value->slug);
                @endphp
                <li>
                    <a href="{{ route('page', $value->slug) }}" class="sc-info-pill {{ $isPolicyActive ? 'is-active' : '' }}">
                        <i class="fa-regular fa-file-lines"></i>
                        <span>{{ $value->name }}</span>
                    </a>
                </li>
                @endforeach
                <li>
                    <a href="{{ route('contact') }}" class="sc-info-pill {{ request()->routeIs('contact') ? 'is-active' : '' }}">
                        <i class="fa-regular fa-envelope"></i>
                        <span>{{ gh_t('Contact Us') }}</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</section>
