<nav class="refs-tabs reveal" aria-label="References">
    <a href="{{ url('/references/clients') }}" class="refs-tab {{ Request::is('references/clients') ? 'active' : '' }}" @if(Request::is('references/clients')) aria-current="page" @endif><i class="fas fa-handshake"></i> Clients</a>
    <a href="{{ url('/references/consultants') }}" class="refs-tab {{ Request::is('references/consultants') ? 'active' : '' }}" @if(Request::is('references/consultants')) aria-current="page" @endif><i class="fas fa-drafting-compass"></i> Consultants</a>
    <a href="{{ url('/references/qualifications') }}" class="refs-tab {{ Request::is('references/qualifications') ? 'active' : '' }}" @if(Request::is('references/qualifications')) aria-current="page" @endif><i class="fas fa-award"></i> Qualifications</a>
</nav>
