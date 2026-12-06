@props(['user'])

<span {{ $attributes->class([
    'inline-flex shrink-0 items-center justify-center',
    'overflow-hidden rounded-full border border-gray-200',
    'bg-gray-100 font-semibold text-gray-700',
]) }}>
    @if ($user->profile_photo)
        <img
            src="{{ asset('storage/' . $user->profile_photo) }}"
            alt=""
            class="h-full w-full object-cover"
        />
    @else
        <span aria-hidden="true">
            {{ $user->profileInitials() }}
        </span>
    @endif
</span>
