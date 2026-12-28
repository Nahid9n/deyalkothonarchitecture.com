<div class="our-faqs">
    <div class="container">
        <div class="row">
            <div class="col-xl-5">
                <!-- Faqs Content Start -->
                <div class="faqs-content">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <h3 class="wow fadeInUp">Frequently Asked Questions</h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Your Design Questions Clearly Explained</h2>
                    </div>
                    <!-- Section Title End -->

                    <!-- Contact Us Circle Start -->
                    <div class="contact-us-circle wow fadeInUp" data-wow-delay="0.2s">
                        <a href="{{route('contact')}}">
                            <img loading="lazy" src="{{ asset('/Frontend') }}/images/contact-us-circle.svg" alt="">
                        </a>
                    </div>
                    <!-- Contact Us Circle End -->
                </div>
                <!-- Faqs Content End -->
            </div>

            <div class="col-xl-7">
                <!-- FAQ Accordion Start -->
                <div class="faq-accordion" id="faqaccordion">
                    @php
                        $delay = 0;
                    @endphp
                    @foreach($faqs as $key => $faq)
                        <div class="accordion-item wow fadeInUp" data-wow-delay="{{ $delay }}s">
                            <h2 class="accordion-header" id="heading1">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{$loop->iteration}}" aria-expanded="true" aria-controls="collapse{{$loop->iteration}}">
                                    Q{{$loop->iteration}}. {{$faq->question}}
                                </button>
                            </h2>
                            <div id="collapse{{$loop->iteration}}" class="accordion-collapse  collapse {{ $key== 0 ? 'show' : '' }}" role="region" aria-labelledby="heading{{$loop->iteration}}" data-bs-parent="#faqaccordion">
                                <div class="accordion-body">
                                    <p>{{$faq->answer}}</p>
                                </div>
                            </div>
                        </div>
                        @php
                            $delay = $delay + 0.2;
                        @endphp
                    @endforeach
                </div>
                <!-- FAQ Accordion End -->
            </div>

            <div class="col-lg-12">
                <!-- Faqs Counter List Start -->
                <div class="faqs-counter-list wow fadeInUp" data-wow-delay="0.2s">
                    <!-- Faqs Counter Item Start -->
                    <div class="faqs-counter-item">
                        <h2><span class="counter">{{ $aboutSetting?->metric_count_1 }}</span>+</h2>
                        <p>{{ $aboutSetting?->metric_title_1 }}</p>
                    </div>
                    <!-- Faqs Counter Item End -->

                    <!-- Faqs Counter Item Start -->
                    <div class="faqs-counter-item">
                        <h2><span class="counter">{{ $aboutSetting?->metric_count_2 }}</span>+</h2>
                        <p>{{ $aboutSetting?->metric_title_2 }}</p>
                    </div>
                    <!-- Faqs Counter Item End -->

                    <!-- Faqs Counter Item Start -->
                    <div class="faqs-counter-item">
                        <h2><span class="counter">{{ $aboutSetting?->metric_count_3 }}</span>+</h2>
                        <p>{{ $aboutSetting?->metric_title_3 }}</p>
                    </div>
                    <!-- Faqs Counter Item End -->

                    <!-- Faqs Counter Item Start -->
                    <div class="faqs-counter-item">
                        <h2><span class="counter">99</span>%</h2>
                        <p>Client Satisfaction Rate</p>
                    </div>
                    <!-- Faqs Counter Item End -->

                    <!-- Faqs Counter Item Start -->
                    <div class="faqs-counter-item">
                        <h2><span class="counter">{{ $aboutSetting?->metric_count_4 }}</span>+</h2>
                        <p>{{ $aboutSetting?->metric_title_4 }}</p>
                    </div>
                    <!-- Faqs Counter Item End -->
                </div>
                <!-- Faqs Counter List End -->
            </div>
        </div>
    </div>
</div>
