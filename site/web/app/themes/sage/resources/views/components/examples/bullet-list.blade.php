{{-- Unordered with a heading, then ordered with nesting. --}}
<x-bullet-list
  heading="What to bring"
  heading-level="h4"
  heading-style="h4"
  :items="[
    ['text' => 'A helmet (recommended)'],
    ['text' => 'Water and a snack'],
    ['text' => 'A puncture repair kit'],
  ]"
/>

<div style="margin-top: 2rem;">
  <x-bullet-list
    heading="Before you set off"
    heading-level="h4"
    heading-style="h4"
    :ordered="true"
    :items="[
      ['text' => 'Check your tyre pressure'],
      ['text' => 'Test your brakes'],
      ['text' => 'Plan your route', 'level' => 0],
      ['text' => 'Pick a quiet road where you can', 'level' => 1],
    ]"
  />
</div>
