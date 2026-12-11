@props(['title', 'value' => '0', 'description' => ''])

<div class="rounded-xl border border-gray-200 bg-white p-5 transition hover:border-green-200">

    <p class="text-sm font-medium text-gray-500">
        {{ $title }}
    </p>

    <div class="mt-3 flex items-end justify-between">
        <h3 class="text-3xl font-bold tracking-tight text-green-950">
            {{ $value }}
        </h3>

        <div class="mb-1 h-2 w-2 rounded-full bg-yellow-500"></div>
    </div>

    @if ($description)
        <p class="mt-2 text-xs text-gray-400">
            {{ $description }}
        </p>
    @endif

</div>
