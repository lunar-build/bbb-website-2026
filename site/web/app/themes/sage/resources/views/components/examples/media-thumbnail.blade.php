@php($placeholder = \Illuminate\Support\Facades\Vite::asset('resources/images/placeholder/pattern-placeholder.svg'))

<div style="display: grid; gap: 1.5rem; grid-template-columns: repeat(auto-fit, minmax(12rem, 16rem));">
  <x-media-thumbnail :thumbnail="['url' => $placeholder]" alt="Image thumbnail" />
  <x-media-thumbnail type="video" :thumbnail="['url' => $placeholder]" alt="Video thumbnail with play icon" />
</div>
