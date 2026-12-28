<div class="our-scrolling-ticker">
    <!-- Scrolling Ticker Box Start -->
    <div class="scrolling-ticker-box">
        <!-- Scrolling Content Start -->
        <div class="scrolling-content">
            @foreach($services as $service)
                <span><img src="{{ asset('/Frontend') }}/images/icon-asterisk-white.svg" alt="{{ $service->name }}">{{ $service->name }}</span>
            @endforeach
        </div>
        <!-- Scrolling Content End -->

        <!-- Scrolling Content Start -->
        <div class="scrolling-content">
            @foreach($services as $service)
                <span><img src="{{ asset('/Frontend') }}/images/icon-asterisk-white.svg" alt="{{ $service->name }}">{{ $service->name }}</span>
            @endforeach
        </div>
        <!-- Scrolling Content End -->
    </div>
    <!-- Scrolling Ticker Box End -->
</div>
