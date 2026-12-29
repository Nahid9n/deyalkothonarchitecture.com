<!-- Footer Start -->
@php $footerServices = \App\Models\Service::where('status',1)->whereNull('parent_id')->latest()->take(5)->get(); @endphp
<footer class="ft">
    <div class="ft-brand">
        <div class="container">
            <a href="{{ route('home') }}" class="ft-logo">
                @if($web_setting?->header_logo)<img src="{{ asset($web_setting->header_logo) }}" alt="{{ $web_setting->company_name }}">@endif
            </a>
            <p>{{ $web_setting?->company_title }}</p>
            <a href="{{ route('contact') }}" class="btn-default">Contact Us</a>
        </div>
    </div>
    <div class="ft-main">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4">
                    <h3>Subscribe for updates</h3>
                    <p>Architecture and interior ideas, sent to your inbox.</p>
                    <form id="newslettersForm" class="ft-news" action="{{ route('newsletter.subscribe') }}" method="POST">
                        @csrf
                        <input type="email" name="email" placeholder="Your email address" aria-label="Email address" required>
                        <button type="submit">Subscribe</button>
                    </form>
                    <p id="newsletterMsg" role="status"></p>
                    <div class="ft-social">
                        @foreach(['facebook'=>'facebook-f','linkedin'=>'linkedin-in','youtube'=>'youtube','twitter'=>'x-twitter'] as $key=>$icon)
                            @if($web_setting?->$key)<a href="{{ $web_setting->$key }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($key) }}"><i class="fa-brands fa-{{ $icon }}"></i></a>@endif
                        @endforeach
                    </div>
                </div>
                <div class="col-6 col-lg-2">
                    <h3>Quick links</h3>
                    <ul>
                        @foreach(['home'=>'Home','about'=>'About Us','clients'=>'Our Clients','articles'=>'Articles','contact'=>'Contact Us'] as $r=>$label)
                            <li><a href="{{ route($r) }}">{{ $label }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div class="col-6 col-lg-3">
                    <h3>Our services</h3>
                    <ul>
                        @foreach($footerServices as $item)
                            <li><a href="{{ route('service.details',$item->slug) }}">{{ $item->name }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h3>Get in touch</h3>
                    <ul class="ft-contact">
                        @if($web_setting?->phone)<li><i class="fa-solid fa-phone"></i><a href="tel:{{ preg_replace('/[^0-9+]/','',$web_setting->phone) }}">{{ $web_setting->phone }}</a></li>@endif
                        @if($web_setting?->email)<li><i class="fa-solid fa-envelope"></i><a href="mailto:{{ $web_setting->email }}">{{ $web_setting->email }}</a></li>@endif
                        @if($web_setting?->address)<li><i class="fa-solid fa-location-dot"></i><span>{{ $web_setting->address }}</span></li>@endif
                    </ul>
                </div>
            </div>
            <div class="ft-copy">Copyright © {{ date('Y') }} {{ $web_setting?->company_name }}. All rights reserved.</div>
        </div>
    </div>
</footer>
<script>
document.getElementById('newslettersForm').addEventListener('submit', async function (e) {
    e.preventDefault();
    const msg = document.getElementById('newsletterMsg');
    try {
        const res = await fetch(this.action, {method: 'POST', headers: {Accept: 'application/json'}, body: new FormData(this)});
        const data = await res.json();
        msg.textContent = data.message;
        if (res.ok) this.reset();
    } catch (err) { msg.textContent = 'Something went wrong. Please try again.'; }
});
</script>
<!-- Footer End -->
