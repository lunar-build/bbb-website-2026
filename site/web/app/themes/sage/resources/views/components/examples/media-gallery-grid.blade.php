@php($placeholder = \Illuminate\Support\Facades\Vite::asset('resources/images/placeholder/pattern-placeholder.svg'))

{{-- Same wrapper + dialog as blocks/media-gallery.blade.php: media-gallery.js only binds tiles inside [data-media-gallery]. --}}
<div data-media-gallery>
  <x-media-gallery-grid :items="[
    ['type' => 'image', 'thumbnail' => ['url' => $placeholder], 'videoUrl' => null, 'alt' => 'Pattern example one', 'columnSpan' => 6],
    ['type' => 'image', 'thumbnail' => ['url' => $placeholder], 'videoUrl' => null, 'alt' => 'Pattern example two', 'columnSpan' => 6],
  ]" />

  <wa-dialog
    class="c-media-gallery__dialog"
    data-media-gallery-dialog
    label="{{ __('Media preview', 'sage') }}"
    light-dismiss
  >
    <div class="c-media-gallery__dialog-body" data-media-gallery-dialog-body></div>
  </wa-dialog>
</div>
