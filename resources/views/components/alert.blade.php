@props(['type', 'message', 'timeout' => '3000'])
@if (session()->has($type))
    <div class="p-4 mb-4 text-white {{ $type == 'success' ? 'bg-success' : 'bg-danger' }} " x-data="{ show: true }"
        x-init="setTimeout(() => show = false, {{ $timeout }})" x-show="show">
        {{ $message }}
    </div>
@endif
