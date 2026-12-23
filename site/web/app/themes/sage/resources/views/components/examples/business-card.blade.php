<x-business-card
  name="Example Cycles"
  heading-level="h4"
  :contact-info="[
    ['icon' => 'location-dot', 'text' => '1 High Street, Bath', 'href' => '#'],
    ['icon' => 'globe', 'text' => 'example.test', 'href' => '#'],
    ['icon' => 'phone', 'text' => '01225 000000', 'href' => 'tel:01225000000'],
  ]"
  :services="[
    ['icon' => 'bike', 'text' => 'Bike repairs'],
    ['icon' => 'bike', 'text' => 'Bike hire'],
  ]"
  description="A friendly local bike shop offering repairs, servicing and hire."
  :link="['title' => 'Visit website', 'url' => '#', 'target' => '']"
/>
