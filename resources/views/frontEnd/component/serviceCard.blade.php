<div class="service-item active wow fadeInUp">
    <!-- Service Image Start -->
    <div class="service-item-image">
        @if($service->hero_image)
            <img loading="lazy" src="{{ asset($service->hero_image) }}" alt="{{ $service->name }}">
        @else
            <img loading="lazy" src="{{ asset('default.jpg') }}" alt="Default">
        @endif
    </div>
    <!-- Service Image End -->

    <!-- Service Body Start -->
    <div class="service-item-body">
        <!-- Icon Box Start -->
        <div class="icon-box">
            <img loading="lazy" src="{{ asset('/Frontend') }}/images/icon-service-item-1.svg" alt="">
        </div>
        <!-- Icon Box End -->

        <!-- Service Body Content Start -->
        <div class="service-item-body-content">
            <!-- Service Content Start -->
            <div class="service-item-content">
                <h2><a href="{{route('service.details',$service->slug)}}" title="{{$service->name}}">{{$service->name}}</a></h2>
                <p>{{ $service->short_description }}</p>
            </div>
            <!-- Service Content End -->

            <!-- Service Readmore Button Start -->
            <div class="service-item-btn">
                <a href="{{route('service.details',$service->slug)}}">
                    <img loading="lazy" src="{{ asset('/Frontend') }}/images/arrow-primary.svg" alt="">
                </a>
            </div>
            <!-- Service Readmore Button End -->
        </div>
        <!-- Service Body Content End -->
    </div>
    <!-- Service Body End -->
</div>
