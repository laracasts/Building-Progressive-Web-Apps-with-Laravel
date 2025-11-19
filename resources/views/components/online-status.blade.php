<div
  class="text-white text-sm px-3 py-2 transition-colors duration-300 bg-rose-700"
  x-show="!$store.net.confirmedOnline"
  x-cloak
  >
  
  <div class="flex items-center justify-between gap-3">
    <div class="flex items-center">
      <div class="mx-3">There appears to be issues with the application.</div>
    </div>

    <span class="text-white/80 text-xs" x-show="$store.net.lastChangedAt">
      <span class="hidden sm:inline">Updated:</span>
      <time x-text="(new Date($store.net.lastChangedAt)).toLocaleTimeString()"></time>
    </span>
  </div>
</div>