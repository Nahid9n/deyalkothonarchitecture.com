@extends('frontEnd.layout.app')
@section('title', $service->name)
@section('body')
    <!-- Page Header Section Start -->
    <div class="page-header parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">{{ $service->name }}</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">home</a></li>
                                <li class="breadcrumb-item"><a href="{{route('services')}}">Services</a></li>
                                <li class="breadcrumb-item active" aria-current="page">{{ $service->name }}</li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header Section End -->

    <!-- Scrolling Ticker Section Start -->
    @include('frontEnd.component.scrollingService',[ 'services' => $services ])
    <!-- Scrolling Ticker Section End -->

    <!-- Page Service Single Start -->
    <div class="page-service-single">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <!-- Page Single Sidebar Start -->
                    <div class="page-single-sidebar">
                        <!-- Page Category List Start -->
                        <div class="page-category-list wow fadeInUp">
                            <h3>Explore Our Services</h3>
                            <ul>
                                @foreach($services as $service)
                                    <li><a href="{{route('service.details',$service->slug)}}">{{ $service->name }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                        <!-- Page Category List End -->

                        <!-- Sidebar CTA Box Start -->
                        <div class="sidebar-cta-box wow fadeInUp" data-wow-delay="0.25s">
                            <!-- Icon Box Start -->
                            <div class="icon-box">
                                <img src="{{asset('/Frontend')}}/images/icon-phone-white.svg" alt="">
                            </div>
                            <!-- Icon Box End -->

                            <!-- Sidebar CTA Content Start -->
                            <div class="sidebar-cta-content">
                                <h3>Contact Us Now!</h3>
                                <p>Have a project in mind or need expert advice on architecture and interior design?</p>
                                <h4>Call At: <a href="tel:{{ $service->phone ?: $web_setting?->phone }}">{{ $service->phone ?: $web_setting?->phone }}</a></h4>
                            </div>
                            <!-- Sidebar CTA Content End -->
                        </div>
                        <!-- Sidebar CTA Box End -->
                    </div>
                    <!-- Page Single Sidebar End -->
                </div>

                <div class="col-lg-8">
                    <!-- Service Single Content Start -->
                    <div class="service-single-content">
                        <!-- Page Single image Start -->
                        <div class="page-single-image">
                            <figure class="image-anime reveal">
                                <img src="{{asset($service->hero_image)}}" alt="">
                            </figure>
                        </div>
                        <!-- Page Single image End -->

                        <!-- Service Entry Start -->
                        <div class="service-entry">
                            @if($service->short_description)<p>{{ $service->short_description }}</p>@endif
                            {!! $service->long_description !!}

                            @if($service->items->isNotEmpty())
                                <h2>{{ $service->features_title ?: 'Service Included' }}</h2>
                                <ul>
                                    @foreach($service->items as $item)
                                        <li><strong>{{ $item->title }}</strong>@if($item->description): {{ $item->description }}@endif</li>
                                    @endforeach
                                </ul>
                            @endif

                            @if($service->pricings->isNotEmpty())
                                <h2>{{ $service->pricing_title ?: 'Rates & Pricing' }}</h2>
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        @foreach($service->pricings as $price)
                                            <tr><td>{{ $price->scope_name }}</td><td>{{ $price->estimated_rate }}</td></tr>
                                        @endforeach
                                    </table>
                                </div>
                            @endif

                            @if($service->gallery->isNotEmpty())
                                <h2>{{ $service->gallery_title ?: 'Our Work' }}</h2>
                                <div class="row g-4">
                                    @foreach($service->gallery as $photo)
                                        <div class="col-md-6">
                                            <figure class="image-anime"><img src="{{ asset($photo->image_path) }}" alt="{{ $photo->caption }}"></figure>
                                            @if($photo->caption)<p>{{ $photo->caption }}</p>@endif
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            @if($service->cta_title)
                                <h2>{{ $service->cta_title }}</h2>
                                <p>{{ $service->cta_subtitle }}</p>
                                <a href="{{ route('contact') }}" class="btn-default">Contact Us</a>
                            @endif
                        </div>

                        @if(!empty($service->faqs))
                            <div class="page-single-faqs">
                                <div class="section-title">
                                    <h2 class="text-anime-style-3" data-cursor="-opaque">{{ $service->faq_title ?: 'Frequently Asked Questions' }}</h2>
                                </div>
                                <div class="faq-accordion" id="faqaccordion">
                                    @foreach($service->faqs as $i => $faq)
                                        <div class="accordion-item wow fadeInUp">
                                            <h2 class="accordion-header" id="heading{{ $i }}">
                                                <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $i }}" aria-expanded="{{ $loop->first ? 'true' : 'false' }}" aria-controls="collapse{{ $i }}">{{ $faq['question'] }}</button>
                                            </h2>
                                            <div id="collapse{{ $i }}" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}" aria-labelledby="heading{{ $i }}" data-bs-parent="#faqaccordion">
                                                <div class="accordion-body"><p>{{ $faq['answer'] }}</p></div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                        <!-- Page Single FAQs End -->
                    </div>
                    <!-- Service Single Content End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Service Single End -->
@endsection

@push('css')
    <style>
        .bg-light-hover:hover {
            background-color: #f8f9fa !important;
            color: #134679 !important;
            padding-left: 20px;
            transition: all 0.2s ease-in-out;
        }
        .custom-service-list .list-group-item {
            transition: all 0.2s ease-in-out;
        }
        .bg-brand {
            background-color: #134679 !important;
        }
        .text-brand {
            color: #134679 !important;
        }
        .btn-brand {
            background-color: #134679;
            color: white;
        }
        /* Rich Text styling wrapper rules */
        .entry-content p {
            margin-bottom: 1rem;
            line-height: 1.6;
        }
    </style>
        <style>
            /* ==========================================================================
               Rich Text Content (.entry-content) Dynamic Styling Blueprint
               ========================================================================== */

            /* 1. General Paragraph & Base Text Color */
            .entry-content {
                color: #0a0b0c !important; /* Elegant slate/dark gray text color */
                line-height: 1.8;
                font-size: 15.5px;
            }
            .entry-content p {
                margin-bottom: 1.5rem;
            }

            /* 2. Headings Custom Accents (H1 to H6) */
            .entry-content h1, .entry-content h2, .entry-content h3,
            .entry-content h4, .entry-content h5, .entry-content h6 {
                color: #134679 !important; /* Brand theme dark blue */
                font-weight: 700;
                margin-top: 2rem;
                margin-bottom: 1rem;
                line-height: 1.4;
            }
            .entry-content h1 { font-size: 2rem; }
            .entry-content h2 { font-size: 1.65rem; border-bottom: 2px solid #f1f5f9; padding-bottom: 8px; }
            .entry-content h3 { font-size: 1.4rem; }
            .entry-content h4 { font-size: 1.2rem; }

            /* 3. Unordered List (ul, li) Bullet Point Architecture */
            .entry-content ul {
                list-style: none; /* Default boring bullets remove */
                padding-left: 1.5rem;
                margin-bottom: 1.5rem;
            }
            .entry-content ul li {
                position: relative;
                margin-bottom: 0.5rem;
                padding-left: 1.5rem;
            }
            /* Custom dynamic custom icon element for Unordered List */
            .entry-content ul li::before {
                content: "\f00c"; /* FontAwesome check icon code */
                font-family: "Font Awesome 6 Free";
                font-weight: 900;
                position: absolute;
                left: 0;
                top: 2px;
                color: #c2440f; /* Light blue secondary accent color */
                font-size: 13px;
            }

            /* 4. Ordered List (ol, li) Number Architecture */
            .entry-content ol {
                list-style-type: decimal;
                padding-left: 2rem;
                margin-bottom: 1.5rem;
            }
            .entry-content ol li {
                margin-bottom: 0.5rem;
                padding-left: 0.25rem;
                font-weight: 500;
            }
            .entry-content ol li::marker {
                color: #134679; /* Bold numbers utilizing main brand asset color */
                font-weight: 700;
            }

            /* 5. In-content Images (Responsive & Framed Setup) */
            .entry-content img {
                max-width: 100%;
                height: auto !important;
                border-radius: 12px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
                margin: 1.75rem 0;
                border: 1px solid #f1f5f9;
                object-fit: cover;
            }

            /* 6. Strong/Bold Text emphasis element style */
            .entry-content strong {
                color: #134679;
                font-weight: 700;
            }

            /* 7. Blockquotes (যদি এডমিন প্যানেলে সাইটেশনের কোনো উক্তি থাকে) */
            .entry-content blockquote {
                background-color: #f8fafc;
                border-left: 4px solid #134679;
                padding: 1rem 1.5rem;
                margin: 1.5rem 0;
                font-style: italic;
                border-radius: 0 8px 8px 0;
            }
        </style>
@endpush
@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const galleryItems = document.querySelectorAll('.gallery-item');

            // Check elements exist wrapper fallback checker rules
            if (galleryItems.length > 0) {
                const modalElement = new bootstrap.Modal(document.getElementById('galleryModal'));
                const modalImg = document.getElementById('gallery-modal-img');
                const prevBtn = document.getElementById('prev-gallery-btn');
                const nextBtn = document.getElementById('next-gallery-btn');

                // Dynamic state data arrays mapping indices variables
                let currentIndex = 0;
                let imagesArray = [];

                // Dynamic extraction of asset route sources mapping paths template loop arrays
                galleryItems.forEach((item, index) => {
                    imagesArray.push(item.getAttribute('data-src'));

                    // Register click handler component events sequence
                    item.addEventListener('click', function () {
                        currentIndex = parseInt(this.getAttribute('data-index'));
                        updateModalImage();
                        modalElement.show();
                    });
                });

                // Function updating core layout visual container dynamically mapping index
                function updateModalImage() {
                    modalImg.src = imagesArray[currentIndex];
                }

                // Previous Action Slide Navigation Trigger Click Loop Layer
                prevBtn.addEventListener('click', function (e) {
                    e.stopPropagation(); // Modal internal click bounce events safety prevent bypass loops
                    currentIndex = (currentIndex === 0) ? imagesArray.length - 1 : currentIndex - 1;
                    updateModalImage();
                });

                // Next Action Slide Navigation Trigger Click Loop Layer
                nextBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    currentIndex = (currentIndex === imagesArray.length - 1) ? 0 : currentIndex + 1;
                    updateModalImage();
                });

                // Keyboard navigation events mapping hooks helper shortcuts (Left/Right Arrows support)
                document.addEventListener('keydown', function (e) {
                    // Check mapping tracking modal target window lifecycle logic wrapper
                    if (document.getElementById('galleryModal').classList.contains('show')) {
                        if (e.key === 'ArrowRight') {
                            nextBtn.click();
                        } else if (e.key === 'ArrowLeft') {
                            prevBtn.click();
                        }
                    }
                });
            }
        });
    </script>
@endpush
