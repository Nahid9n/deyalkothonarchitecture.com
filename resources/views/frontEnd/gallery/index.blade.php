@extends('frontEnd.layout.app')
@section('title', 'Project Gallery')
@section('body')
<section class="pg-hero">
    <div class="container">
        <h1>Project Gallery</h1>
        <p>A look at our architecture and interior work.</p>
    </div>
</section>

<section class="pg">
    <div class="container">
        @if($galleries->isEmpty())
            <p class="text-center">New projects will appear here soon.</p>
        @else
            <div class="pg-grid">
                @foreach($galleries as $project)
                    <button type="button" class="pg-item" data-index="{{ $loop->index }}" data-title="{{ $project->alt_text }}">
                        <img src="{{ asset($project->image) }}" alt="{{ $project->alt_text ?: 'Project photo' }}" loading="lazy">
                        @if($project->alt_text)<span>{{ $project->alt_text }}</span>@endif
                    </button>
                @endforeach
            </div>
        @endif
    </div>
</section>

<dialog class="pg-box" id="pgBox" data-lenis-prevent>
    <button type="button" class="pg-close" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
    <button type="button" class="pg-prev" aria-label="Previous photo"><i class="fa-solid fa-chevron-left"></i></button>
    <figure><img id="pgImg" src="" alt=""><figcaption id="pgCap"></figcaption></figure>
    <button type="button" class="pg-next" aria-label="Next photo"><i class="fa-solid fa-chevron-right"></i></button>
</dialog>
@endsection

@push('js')
<script>
(function () {
    const items = document.querySelectorAll('.pg-item');
    const box = document.getElementById('pgBox');
    let current = 0;
    function show(i) {
        current = (i + items.length) % items.length;
        const img = document.getElementById('pgImg');
        img.src = items[current].querySelector('img').src;
        img.alt = items[current].dataset.title;
        document.getElementById('pgCap').textContent = items[current].dataset.title;
    }
    items.forEach((el, i) => el.addEventListener('click', () => { show(i); box.showModal(); }));
    box.querySelector('.pg-close').addEventListener('click', () => box.close());
    box.querySelector('.pg-prev').addEventListener('click', () => show(current - 1));
    box.querySelector('.pg-next').addEventListener('click', () => show(current + 1));
    box.addEventListener('click', e => { if (e.target === box) box.close(); });
    box.addEventListener('keydown', e => {
        if (e.key === 'ArrowLeft') show(current - 1);
        if (e.key === 'ArrowRight') show(current + 1);
    });
})();
</script>
@endpush
