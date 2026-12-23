@php($placeholder = \Illuminate\Support\Facades\Vite::asset('resources/images/placeholder/pattern-placeholder.svg'))

<div style="max-width: 24rem;">
  <x-image-card :image="['url' => $placeholder, 'alt' => '']" :link="['url' => '#', 'title' => 'Cycling in the city', 'target' => '']" />
</div>
