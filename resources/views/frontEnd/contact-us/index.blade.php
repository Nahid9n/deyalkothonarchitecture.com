@extends('frontEnd.layout.app')
@section('title','Contact Us')
@section('body')
@php $setting = \App\Models\WebSetting::first(); @endphp
<div class="page-header parallaxie"><div class="container"><div class="page-header-box"><h1 class="text-anime-style-3">Contact Us</h1></div></div></div>
<div class="page-contact-us"><div class="container"><div class="row">
<div class="col-xl-5"><div class="contact-us-box"><div class="contact-us-box-content"><h3>Get In Touch</h3><p>Tell us about your project or ask for a consultation.</p></div>
<div class="contact-info-list">
<div class="contact-info-item"><div class="icon-box"><img src="{{ asset('Frontend/images/icon-phone-accent.svg') }}" alt=""></div><div class="contact-info-item-content"><h3>Phone Number</h3><p>{{ $setting->phone ?? '' }}</p></div></div>
<div class="contact-info-item"><div class="icon-box"><img src="{{ asset('Frontend/images/icon-mail-accent.svg') }}" alt=""></div><div class="contact-info-item-content"><h3>Email Address</h3><p>{{ $setting->email ?? '' }}</p></div></div>
<div class="contact-info-item"><div class="icon-box"><img src="{{ asset('Frontend/images/icon-location-accent.svg') }}" alt=""></div><div class="contact-info-item-content"><h3>Our Location</h3><p>{{ $setting->address ?? '' }}</p></div></div>
</div></div></div>
<div class="col-xl-7"><div class="contact-us-form"><div class="section-title"><h2>Send Us A Message</h2></div>
<div class="contact-form"><form id="contactFormSubmit" action="{{ route('contact.submit') }}" method="post">@csrf<div class="row">
<div class="form-group col-md-6 mb-4"><label class="form-label">First Name *</label><input type="text" name="first_name" class="form-control" required></div>
<div class="form-group col-md-6 mb-4"><label class="form-label">Last Name *</label><input type="text" name="last_name" class="form-control" required></div>
<div class="form-group col-md-6 mb-4"><label class="form-label">Email Address *</label><input type="email" name="email" class="form-control" required></div>
<div class="form-group col-md-6 mb-4"><label class="form-label">Phone Number *</label><input type="tel" name="phone" class="form-control" required></div>
<div class="form-group col-md-6 mb-4"><label class="form-label">Street Address *</label><input type="text" name="street_address" class="form-control" required></div>
<div class="form-group col-md-3 mb-4"><label class="form-label">Apartment</label><input type="text" name="apartment" class="form-control" ></div>
<div class="form-group col-md-3 mb-4"><label class="form-label">Zip Code *</label><input type="text" name="zip_code" class="form-control" required></div>
<div class="col-12 mb-4"><label class="form-label d-block">Service *</label>@foreach($services as $key => $service)<label class="me-3"><input type="radio" name="interest" value="{{ $service->id }}" @checked($key == 0)> {{ $service->name }}</label>@endforeach</div>
<div class="col-12 mb-4"><label class="form-label d-block">Frequency *</label><label class="me-3"><input type="radio" name="frequency" value="Recurring" checked> Recurring</label><label><input type="radio" name="frequency" value="One-Time"> One-Time</label></div>
<div class="form-group col-12 mb-4"><label class="form-label">Message</label><textarea name="message" class="form-control" rows="5"></textarea></div>
<div class="col-12 mb-4"><label><input type="checkbox" name="sms_opt_in" value="1"> Send me SMS updates</label></div>
<div class="col-12"><button type="submit" id="submitBtn" class="btn-default"><span id="btnText">Submit Message</span><span id="btnSpinner" class="d-none">Sending...</span></button></div>
</div></form></div></div></div>
</div></div></div>
@endsection
@push('js')
    <!-- jQuery CDN (যদি লেআউটে মিসিং থাকে তার জন্য ব্যাকআপ) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
                            confirmButtonColor: '#3085d6',
                            timer: 3000
                        });
                    },
                    error: function (xhr) {
                        $('#globalLoader').removeClass('d-flex').addClass('d-none');
                        $('#submitBtn').prop('disabled', false);
                        $('#btnText').removeClass('d-none');
                        $('#btnSpinner').addClass('d-none');

                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Something went wrong! Please try again.',
                            confirmButtonColor: '#d33'
                        });
                    }
                });
            });
        });
    </script>
@endpush
