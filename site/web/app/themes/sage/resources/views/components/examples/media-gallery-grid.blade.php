@php($placeholder = \Illuminate\Support\Facades\Vite::asset('resources/images/placeholder/pattern-placeholder.svg'))

{{-- Each tile is a button that opens the lightbox on the live site. --}}
<x-media-gallery-grid :items="[
  ['type' => 'image', 'thumbnail' => ['url' => $placeholder], 'videoUrl' => null, 'alt' => 'Pattern example one', 'columnSpan' => 6],
  ['type' => 'image', 'thumbnail' => ['url' => $placeholder], 'videoUrl' => null, 'alt' => 'Pattern example two', 'columnSpan' => 6],
]" />
