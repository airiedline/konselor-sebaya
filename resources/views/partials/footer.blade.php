@php($inst = config('counseling.institution'))
<footer class="footer">
    <div class="container foot">
        <div>
            <div class="brand">Konselor Sebaya</div>
            <p class="muted">{{ $inst['name'] }}<br>{{ $inst['address'] }}<br>{{ $inst['email'] }}</p>
        </div>
        <div>
            <b>Ikuti kami</b>
            <div class="socials">
                @foreach(config('counseling.socials') as $label => $url)
                    @if($url)<a href="{{ $url }}" target="_blank" rel="noopener">{{ $label }}</a>@endif
                @endforeach
            </div>
        </div>
    </div>
    <div class="container copy">© {{ date('Y') }} {{ $inst['name'] }}. Semua hak dilindungi.</div>
</footer>