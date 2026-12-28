<div class="our-testimonials">
    <div class="container">
        <div class="row section-row">
            <div class="col-lg-12">
                <!-- Section Title Start -->
                <div class="section-title section-title-center">
                    <h3 class="wow fadeInUp">Our Testimonials</h3>
                    <h2 class="text-anime-style-3" data-cursor="-opaque">Voices of Appreciation from Our Happy Clients</h2>
                </div>
                <!-- Section Title End -->
            </div>
        </div>

        <div class="row">
            <div class="col-xl-4 col-md-6">
                <!-- Testimonial Image Box Start -->
                <div class="testimonial-image-box wow fadeInUp">
                    <!-- Testimonial Image Start -->
                    <div class="testimonial-image">
                        <figure class="image-anime">
                            <img loading="lazy" src="{{ asset('/Frontend') }}/images/our-testimonial-image.jpg" alt="">
                        </figure>
                    </div>
                    <!-- Testimonial Image End -->

                    <!-- Testimonial Client Box Start -->
                    <div class="testimonial-client-box">
                        <!-- Satisfy Client Images Start -->
                        <div class="satisfy-client-images">
                            @foreach($testimonials->take(3) as $testimonial)
                            <div class="satisfy-client-image">
                                <figure class="image-anime">
                                    <img loading="lazy" src="{{ asset('/Frontend') }}/images/author-1.jpg" alt="">
                                </figure>
                            </div>
                            @endforeach

                            <div class="satisfy-client-image add-more">
                                <h3><span class="counter">{{ $testimonials->skip(3)->count() }}</span>+</h3>
                            </div>
                        </div>
                        <!-- Satisfy Client Images End -->

                        <div class="testimonial-client-box-content">
                            <h3>Satisfied Customers Across Regions</h3>
                        </div>
                    </div>
                    <!-- Testimonial Client Box End -->
                </div>
                <!-- Testimonial Image Box End -->
            </div>

            <div class="col-xl-8 col-md-6">
                <!-- Testimonial Slider Start -->
                <div class="testimonial-slider wow fadeInUp" data-wow-delay="0.2s">
                    <div class="swiper">
                        <div class="swiper-wrapper" data-cursor-text="Drag">
                            @foreach($testimonials as $key => $testimonial)
                            <!-- Testimonial Slide Start -->
                            <div class="swiper-slide">
                                <!-- Testimonial Item Start -->
                                <div class="testimonial-item">
                                    <div class="testimonial-item-header">

                                        <div class="testimonial-item-quote">
                                            <img loading="lazy" src="{{ asset('/Frontend') }}/images/testimonial-item-quote.svg" alt="">
                                        </div>
                                    </div>
                                    <div class="testimonial-item-body">
                                        <div class="testimonial-item-content">
                                            <p>“ {{$testimonial->review ?? ''}} “</p>
                                        </div>
                                        <div class="testimonial-author-content">
                                            <h3>{{$testimonial->name ?? ''}}</h3>
                                            <p>{{$testimonial->designation ?? ''}}</p>
                                            <div class="testimonial-item-logo fw-bold">
                                                {{$testimonial->company_name ?? ''}}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Testimonial Item End -->
                            </div>
                            <!-- Testimonial Slide End -->
                            @endforeach
                        </div>
                    </div>
                </div>
                <!-- Testimonial Slider End -->
            </div>
        </div>
    </div>
</div>
