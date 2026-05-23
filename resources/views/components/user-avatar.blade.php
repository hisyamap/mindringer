@props(['user', 'size' => 'w-16 h-16', 'margin' => 'mr-4'])

@if ($user->image)
    <img class="{{ $size }} {{ $margin }} rounded-full" src="{{ $user->imageUrl() }}" alt="{{ $user->name }}">
@else
    <img class="{{ $size }} {{ $margin }} rounded-full" src="/dummy-avatar.jpg" alt="dummy avatar">
@endif