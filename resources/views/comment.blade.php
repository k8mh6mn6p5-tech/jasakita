<article class="divider"><div class="row spread"><b>{{ $review->customer->masked() }}</b><small>{{ $review->created_at->translatedFormat('d M Y') }}</small></div>
<span class="stars" aria-label="{{ $review->rating }} dari 5">{{ str_repeat('★',(int)$review->rating) }}{{ str_repeat('☆',5-$review->rating) }}</span><p class="pre">{{ $review->comment }}</p></article>
