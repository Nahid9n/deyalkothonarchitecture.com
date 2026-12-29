@extends('frontEnd.layout.app')
@section('title','Contact Us')
@section('body')
@php $setting = \App\Models\WebSetting::first(); @endphp
<div class="page-header parallaxie"><div class="container"><div class="page-header-box"><h1 class="text-anime-style-3">Contact Us</h1></div></div></div>
<div class="cx">
    <div class="container">
        <div class="cx-card row g-0">
            <aside class="col-lg-4 cx-info">
                <h3>Get in touch</h3>
                <p>Tell us about your project or ask for a consultation.</p>
                <ul>
                    @if($setting?->phone)<li><i class="fa-solid fa-phone"></i><div><span>Phone</span><a href="tel:{{ preg_replace('/[^0-9+]/','',$setting->phone) }}">{{ $setting->phone }}</a></div></li>@endif
                    @if($setting?->email)<li><i class="fa-solid fa-envelope"></i><div><span>Email</span><a href="mailto:{{ $setting->email }}">{{ $setting->email }}</a></div></li>@endif
                    @if($setting?->address)<li><i class="fa-solid fa-location-dot"></i><div><span>Location</span>{{ $setting->address }}</div></li>@endif
                </ul>
            </aside>
            <div class="col-lg-8 cx-form">
                <h2>Send us a message</h2>
                <p>Fields marked <span class="req">*</span> are required.</p>
                <form id="contactFormSubmit" action="{{ route('contact.submit') }}" method="post">
                    @csrf
                    <div class="row g-3">
                            <div class="col-md-6">
                                <label for="cf-first_name">First name <span class="req">*</span></label>
                                <input type="text" id="cf-first_name" name="first_name" autocomplete="given-name" required>
                            </div>
                            <div class="col-md-6">
                                <label for="cf-last_name">Last name <small>(optional)</small></label>
                                <input type="text" id="cf-last_name" name="last_name" autocomplete="family-name">
                            </div>
                            <div class="col-md-6">
                                <label for="cf-phone">Phone number <span class="req">*</span></label>
                                <input type="tel" id="cf-phone" name="phone" autocomplete="tel" required>
                            </div>
                            <div class="col-md-6">
                                <label for="cf-email">Email address <small>(optional)</small></label>
                                <input type="email" id="cf-email" name="email" autocomplete="email">
                            </div>
                            <div class="col-12">
                                <label for="cf-street_address">Street address <small>(optional)</small></label>
                                <input type="text" id="cf-street_address" name="street_address" autocomplete="street-address">
                            </div>
                            <div class="col-md-6">
                                <label for="cf-apartment">Apartment <small>(optional)</small></label>
                                <input type="text" id="cf-apartment" name="apartment" autocomplete="address-line2">
                            </div>
                            <div class="col-md-6">
                                <label for="cf-zip_code">Zip code <small>(optional)</small></label>
                                <input type="text" id="cf-zip_code" name="zip_code" autocomplete="postal-code">
                            </div>
                            @if($services->count())
                            <fieldset class="col-12">
                                <legend>Service</legend>
                                <div class="cx-chips">
                                    @foreach($services as $service)
                                        <label><input type="radio" name="interest" value="{{ $service->id }}" @checked($loop->first)><span>{{ $service->name }}</span></label>
                                    @endforeach
                                </div>
                            </fieldset>
                            @endif
                            <fieldset class="col-12">
                                <legend>Frequency</legend>
                                <div class="cx-chips">
                                    <label><input type="radio" name="frequency" value="Recurring" checked><span>Recurring</span></label>
                                    <label><input type="radio" name="frequency" value="One-Time"><span>One-time</span></label>
                                </div>
                            </fieldset>
                            <div class="col-12">
                                <label for="cf-message">Message <small>(optional)</small></label>
                                <textarea id="cf-message" name="message" rows="5"></textarea>
                            </div>
                            <div class="col-12"><label class="cx-check"><input type="checkbox" name="sms_opt_in" value="1"> Send me SMS updates</label></div>
                            <div class="col-12"><button type="submit" id="submitBtn" class="btn-default"><span id="btnText">Send message</span><span id="btnSpinner" class="d-none">Sending...</span></button></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@push('js')
    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function () {
            // অন-সাবমিট ইভেন্ট হ্যান্ডলার সরাসরি ডকুমেন্টে বাইন্ড করা হয়েছে
            $(document).on('submit', '#contactFormSubmit', function (e) {
                e.preventDefault();

                let form = $(this);
                let url = form.attr('action');
                let formData = form.serialize();

                $('#globalLoader').removeClass('d-none').addClass('d-flex');
                $('#submitBtn').prop('disabled', true);
                $('#btnText').addClass('d-none');
                $('#btnSpinner').removeClass('d-none');
                $('#formMsg').addClass('d-none');

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    success: function (response) {
                        $('#globalLoader').removeClass('d-flex').addClass('d-none');
                        $('#submitBtn').prop('disabled', false);
                        $('#btnText').removeClass('d-none');
                        $('#btnSpinner').addClass('d-none');

                        form[0].reset();
                        $('#formMsg').removeClass('d-none');

                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: 'Thank you! Your message has been sent successfully.',
                            showConfirmButton: true,
                            confirmButtonColor: '#134679',
                            timer: 3000
                        });
                    },
                    error: function (xhr) {
                        const errors = xhr.responseJSON && xhr.responseJSON.errors;
                        const reason = errors ? Object.values(errors).flat()[0]
                            : (xhr.status === 419 ? 'Page expired. Please reload and try again.' : 'Something went wrong! Please try again.');
                        $('#globalLoader').removeClass('d-flex').addClass('d-none');
                        $('#submitBtn').prop('disabled', false);
                        $('#btnText').removeClass('d-none');
                        $('#btnSpinner').addClass('d-none');

                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: reason,
                            confirmButtonColor: '#d33'
                        });
                    }
                });
            });
        });
    </script>
@endpush
