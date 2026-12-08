@php($placeholder = \Illuminate\Support\Facades\Vite::asset('resources/images/placeholder/pattern-placeholder.svg'))

<x-image :image="['url' => $placeholder, 'alt' => 'A decorative pattern used as example content']" style="max-width: 24rem; height: auto;" />
