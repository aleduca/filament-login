<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>

<div>
  @placeholder
  <div class="flex items-center justify-center min-h-[120px]">
    <div class="relative h-20 w-20 overflow-hidden rounded-full bg-gray-300 dark:bg-gray-700">
      <div class="absolute inset-0 -translate-x-full animate-[shimmer_1.6s_infinite]
            bg-gradient-to-r from-transparent via-white/30 to-transparent dark:via-white/10">
      </div>
    </div>
  </div>
  @endplaceholder
  {{-- <img src="{{ asset('images/logo.png') }}" width="80" height="80" class="h-20 w-auto mx-auto mb-3"> --}}
  <img src="{{ asset('images/logo.png') }}" class="h-20 w-auto mx-auto mb-3">
</div>
