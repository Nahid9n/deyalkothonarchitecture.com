<div class="post-item">
<div class="post-featured-image"><a href="{{ route('article.details',$article->slug) }}"><figure class="image-anime"><img loading="lazy" src="{{ asset($article->image) }}" alt="{{ $article->title }}"></figure></a></div>
<div class="post-item-body"><div class="post-item-content">
<p>{{ $article->category->name ?? '' }} · {{ $article->created_at->format('M d, Y') }} · {{ $article->read_time }} Min Read</p>
<h2><a href="{{ route('article.details',$article->slug) }}">{{ $article->title }}</a></h2></div>
<div class="post-item-btn"><a href="{{ route('article.details',$article->slug) }}" class="readmore-btn">Read More</a></div></div></div>
