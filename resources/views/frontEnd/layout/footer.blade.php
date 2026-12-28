<!-- Footer Start -->
<footer class="main-footer dark-section"><div class="container">
<div class="footer-header"><div class="row align-items-center">
<div class="col-xl-9"><div class="about-footer">
<div class="footer-logo">@if($web_setting?->footer_logo)<img src="{{ asset($web_setting->footer_logo) }}" alt="{{ $web_setting->company_name }}">@endif</div>
<div class="about-footer-content"><p>{{ $web_setting?->company_title }}</p></div></div></div>
<div class="col-xl-3"><div class="footer-social-links"><ul>
@foreach(['facebook'=>'facebook-f','linkedin'=>'linkedin-in','youtube'=>'youtube','twitter'=>'x-twitter'] as $key=>$icon)
@if($web_setting?->$key)<li><a href="{{ $web_setting->$key }}" target="_blank" rel="noopener"><i class="fa-brands fa-{{ $icon }}"></i></a></li>@endif
@endforeach
</ul></div></div></div></div>
<div class="row"><div class="col-xl-4"><div class="footer-newsletter-box"><h3>Subscribe for Architecture &amp; Interior Updates</h3>
<div class="footer-newsletter-form"><form id="newslettersForm" action="{{ route('newsletter.subscribe') }}" method="POST">@csrf<div class="form-group">
<input type="email" name="email" class="form-control" placeholder="Enter Email Address*" required>
<button type="submit" class="newsletter-btn"><img src="{{ asset('Frontend/images/arrow-white.svg') }}" alt="Subscribe"></button></div><p id="newsletterMsg"></p></form></div></div></div>
<div class="col-xl-8"><div class="footer-links-box">
<div class="footer-links"><h3>Quick Links</h3><ul>
@foreach(['home'=>'Home','about'=>'About Us','clients'=>'Our Clients','articles'=>'Articles','contact'=>'Contact Us'] as $r=>$label)<li><a href="{{ route($r) }}">{{ $label }}</a></li>@endforeach
</ul></div>
<div class="footer-links"><h3>Our Services</h3><ul>
@foreach(\App\Models\Service::where('status',1)->whereNull('parent_id')->latest()->take(4)->get() as $item)<li><a href="{{ route('service.details',$item->slug) }}">{{ $item->name }}</a></li>@endforeach
</ul></div>
<div class="footer-links footer-contact-links"><h3>Get In Touch</h3><div class="footer-contact-list">
@foreach([['E-mail Us','email','mail','mailto:'],['Urgent Inquiries','phone','phone','tel:'],['Our Location','address','location','']] as [$label,$key,$icon,$scheme])
@if($web_setting?->$key)<div class="footer-contact-item"><div class="icon-box"><img src="{{ asset('Frontend/images/icon-'.$icon.'-white.svg') }}" alt=""></div><div class="footer-contact-content"><h3>{{ $label }}</h3><p>@if($scheme)<a href="{{ $scheme.$web_setting->$key }}">{{ $web_setting->$key }}</a>@else{{ $web_setting->$key }}@endif</p></div></div>@endif
@endforeach
</div></div></div></div>
<div class="col-lg-12"><div class="footer-copyright"><div class="footer-copyright-text"><p>Copyright © {{ date('Y') }} {{ $web_setting?->company_name }}. All Rights Reserved.</p></div></div></div>
</div></div></footer>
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
