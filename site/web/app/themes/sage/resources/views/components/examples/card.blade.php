@php($placeholder = \Illuminate\Support\Facades\Vite::asset('resources/images/placeholder/pattern-placeholder.svg'))

{{-- News card with an image and a category pill, then an event card with no image. --}}
<div style="display: grid; gap: 2rem; grid-template-columns: repeat(auto-fit, minmax(18rem, 1fr));">
  <x-card
    card-style="news"
    :image="['url' => $placeholder, 'alt' => '']"
    date="1 December 2026"
    :categories="[['label' => 'News', 'url' => '#']]"
    :heading="['text' => 'New cycle route opens', 'level' => 'h4', 'style' => 'h4']"
    :body="['text' => 'A new traffic-free route links the city centre to the station.', 'style' => 'body']"
    :link="['url' => '#', 'title' => 'New cycle route opens', 'target' => '', 'label' => 'Read more']"
  />

  <x-card
    card-style="event"
    :image="[]"
    date="14 December 2026"
    :heading="['text' => 'Winter family ride', 'level' => 'h4', 'style' => 'h4']"
    :body="['text' => 'An easy, flat ride for all ages. Meet at the park gates.', 'style' => 'body']"
    :link="['url' => '#', 'title' => 'Winter family ride', 'target' => '', 'label' => 'Find out more']"
  />
</div>
