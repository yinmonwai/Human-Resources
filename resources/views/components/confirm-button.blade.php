{{-- <button
    x-data
    x-on:click.prevent="
        {{ $attributes->has('confirm-status') ? "
            Swal.fire({
                title: 'Are you sure?',
                text: 'Are you sure to proceed?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, proceed',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    \$wire.submitCondition({$attributes->get('confirm-status')});
                }
            });
        " : '$el.closest(`form`).submit();' }}
    "
    {{ $attributes->merge(['type' => 'button', 'class' => '
        inline-flex items-center px-4 py-2 bg-green-700 border-transparent rounded-md font-medium text-sm text-white hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 font-arial'
    ]) }}>
    {{ $slot }}
</button> --}}

@props(['confirmStatus'])

@php
    $buttonText = trim($slot);
@endphp

<button
    x-data
    x-on:click.prevent="
        @if (isset($confirmStatus))
            Swal.fire({
                title: 'Are you sure?',
                text: 'Are you sure to {{ strtolower($buttonText) }}?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, {{ $buttonText }}',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $wire.submitCondition({{ $confirmStatus }});
                }
            });
        @else
            $el.closest('form').submit();
        @endif
    "
    {{ $attributes->merge(['type' => 'button', 'class' => '
        inline-flex items-center px-4 py-2 bg-green-700 border-transparent rounded-md font-medium text-sm text-white hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 font-arial'
    ]) }}
>
    {{ $slot }}
</button>
