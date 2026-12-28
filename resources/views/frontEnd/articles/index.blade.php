@extends('frontEnd.layout.app')
@section('title', 'Articles & Insights')
@section('body')
<div class="page-header parallaxie"><div class="container"><div class="page-header-box"><h1>Articles</h1></div></div></div>
<div class="page-blog"><div class="container">
<div class="row" id="articles-wrapper">@foreach($articles as $article)<div class="col-xl-4 col-md-6 article-item">@include('frontEnd.component.articleCard')</div>@endforeach</div>
@if($articles->hasMorePages())<div class="text-center mt-4"><button id="load-more-btn" data-page="2" class="btn-default">Load More <i class="fa-solid fa-spinner fa-spin d-none" id="loader-icon"></i></button></div>@endif
</div></div>
@endsection
@push('js')
    <script>
        $(document).ready(function() {
            $('#load-more-btn').click(function() {
                let button = $(this);
                let page = button.data('page');
                let loader = $('#loader-icon');

                console.log(page);
                // Loader show and disable button
                loader.removeClass('d-none');
                button.prop('disabled', true);

                $.ajax({
                    // Laravel Route Name dynamic dynamic use kora holo ekhane
                    url: "{{ route('articles') }}",
                    type: "GET",
                    data: {
                        page: page // Request page query parameter standard hishebe pas hocche
                    },
                    dataType: "json",
                    success: function(response) {
                        // Check korun data ashche kina directly length diye (trim jhamela mukto)
                        if(!response.html || response.html.trim().length === 0) {
                            button.remove();
                            return;
                        }

                        // Loader off and push content
                        loader.addClass('d-none');
                        button.prop('disabled', false);

                        // New HTML object/node generate kore wrapper section-e pathano hocche
                        let $newItems = $(response.html);

                        // UI layout freeze thaka/hide thaka rodh korte initial dynamic filter apply
                        // Jodi element automatic load na hoy, reveal dynamic override korbe
                        $newItems.css('opacity', '1').css('visibility', 'visible');

                        // New cards push to main row
                        $('#articles-wrapper').append($newItems);

                        // Increment page count for next click
                        button.data('page', page + 1);

                        // If no more data remains, remove button
                        if(!response.hasMore) {
                            button.remove();
                        }

                        // [IMPORTANT] Jodi ScrollReveal / AOS wrapper plugin thake, seta dynamic reload kora:
                        // typeof ScrollReveal !== 'undefined' && ScrollReveal().sync();
                    },
                    error: function(xhr) {
                        console.log('Something went wrong!');
                        loader.addClass('d-none');
                        button.prop('disabled', false);
                    }
                });
            });
        });
    </script>
@endpush

