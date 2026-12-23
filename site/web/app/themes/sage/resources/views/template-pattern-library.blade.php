{{--
  Template Name: Pattern Library
--}}

@extends('layouts.app')

@section('content')
  @php($formFields = $formFields())

  {{-- .o-container only sets the shared max-width/gutter grid — the
  nav + content split lives on .c-pattern-library, one level in, so it
  gets its own grid-template-columns without clashing with .o-container's
  named grid lines (see resources/styles/base/_container.scss). --}}
  <div class="o-container">
    <div class="c-pattern-library">
      <nav class="c-pattern-library__nav" aria-label="{{ __('Pattern library navigation', 'sage') }}">
        <p class="c-pattern-library__nav-title">{{ __('Blocks', 'sage') }}</p>
        <ul>
          @foreach ($blocks as $block)
            <li>
              <a href="#{{ $block['slug'] }}">
                @include('partials.pattern-library-icon', ['icon' => $block['icon']])
                <span>{{ $block['name'] }}</span>
              </a>
            </li>
          @endforeach
        </ul>

        <p class="c-pattern-library__nav-title">{{ __('Components', 'sage') }}</p>
        <ul>
          @foreach ($components as $component)
            <li><a href="#component-{{ $component['name'] }}"><span>{{ $component['name'] }}</span></a></li>
          @endforeach
          @if ($formFields)
            <li><a href="#style-form-fields"><span>{{ __('Form fields', 'sage') }}</span></a></li>
          @endif
          <li><a href="#style-buttons"><span>{{ __('Buttons', 'sage') }}</span></a></li>
          <li><a href="#style-type-scale"><span>{{ __('Type scale', 'sage') }}</span></a></li>
        </ul>
      </nav>

      <div class="c-pattern-library__content">
        <div class="c-pattern-library__intro">
          <h1>{{ __('Pattern Library', 'sage') }}</h1>
          <p>{{ __('Every block available when building a page, shown with example content.', 'sage') }}</p>
        </div>

        @foreach ($blocks as $block)
          <section id="{{ $block['slug'] }}" class="c-pattern-library__entry">
            <div class="c-pattern-library__meta">
              <h2>
                @include('partials.pattern-library-icon', ['icon' => $block['icon']])
                {{ $block['name'] }}
              </h2>
              @if ($block['description'])
                <p>{{ $block['description'] }}</p>
              @endif
            </div>

            <div class="c-pattern-library__preview">
              {!! $block['html'] !!}
            </div>
          </section>
        @endforeach

        <div class="c-pattern-library__intro" id="components">
          <h2 class="u-heading-1">{{ __('Components', 'sage') }}</h2>
          <p>{{ __('The smaller building blocks that blocks are made from, shown on their own with example content.', 'sage') }}</p>
        </div>

        @foreach ($components as $component)
          <section id="component-{{ $component['name'] }}" class="c-pattern-library__entry">
            <div class="c-pattern-library__meta">
              <h3>{{ str_replace('-', ' ', ucfirst($component['name'])) }}</h3>
            </div>

            <div class="c-pattern-library__preview">
              {!! $component['html'] !!}
            </div>
          </section>
        @endforeach

        @if ($formFields)
          <section id="style-form-fields" class="c-pattern-library__entry">
            <div class="c-pattern-library__meta">
              <h3>{{ __('Form fields', 'sage') }}</h3>
              <p>{{ __('Every form field type as it appears in forms across the site. This is a static preview: the form scripts are not loaded, so character counters and date pickers do not respond. Test those on a live form.', 'sage') }}</p>
            </div>

            <div class="c-pattern-library__preview">
              <div class="c-pattern-library__variant">
                <p class="c-pattern-library__variant-label">{{ __('Default', 'sage') }}</p>
                {!! $formFields['default'] !!}
              </div>

              <div class="c-pattern-library__variant">
                <p class="c-pattern-library__variant-label">{{ __('With validation errors', 'sage') }}</p>
                {!! $formFields['errors'] !!}
              </div>
            </div>
          </section>
        @endif

        @include('partials.pattern-library-styles')
      </div>
    </div>
  </div>
@endsection
