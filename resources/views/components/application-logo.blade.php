<?php

/**
 * Custom logo component – loads the logo placed in public/hotel-logo.svg
 *
 * All Blade files that use <x-application-logo> will now display this image.
 */
?>
<img src="{{ asset('hotel-logo.svg') }}" alt="Hotel logo"
     {{ $attributes->merge(['class' => 'w-20 h-20']) }}>
