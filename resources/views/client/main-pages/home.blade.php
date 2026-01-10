@extends('/client/layout') 
@section('content')
    <!-- Hero Section -->
    @include('.client/slider/slider');

    <!-- Categories -->
    {{-- @include('.livewire/category'); --}}
    @livewire('category')

    <!-- Featured Products -->
    {{-- @include('.livewire/feature-product'); --}}
    @livewire('feature-product')
    <div class="mx-auto">
         @livewire('slider-product')
    </div>

    <!-- Newsletter -->
    @include('.client/subscription/subscrip');

    <!-- Footer -->
@endsection