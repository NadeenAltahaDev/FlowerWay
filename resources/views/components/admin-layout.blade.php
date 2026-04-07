@props(['title' => 'FlowerWay Admin'])

@include('admin.layout', [
    'title' => $title,
    'slot' => $slot
])