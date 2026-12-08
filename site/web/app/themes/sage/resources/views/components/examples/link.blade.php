<ul style="display: grid; gap: 1rem; list-style: none; padding: 0;">
  <li><x-link :link="['title' => 'Plan a cycling route', 'url' => '#', 'target' => '']" /></li>
  <li><x-link :link="['title' => 'Read more', 'url' => '#', 'target' => '']" context="Cycling in the city" /></li>
  <li><x-link :link="['title' => 'Opens in a new tab', 'url' => 'https://example.com', 'target' => '_blank']" /></li>
  <li><x-link :link="['title' => 'No icon', 'url' => '#', 'target' => '']" :icon="null" /></li>
</ul>
