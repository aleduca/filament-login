<div>
  <x-layouts::guest>
    <h2 class="text-center mb-6 text-3xl">New User</h2>

    <form wire:submit="register">
      {{ $this->form }}

      <button type="submit" class="bg-indigo-600 w-full rounded p-2 mt-6">
        <span wire:loading.remove wire:target="register">New User</span>
        <span wire:loading wire:target="register">
          <x-loading />
        </span>
      </button>
    </form>

  </x-layouts::guest>
</div>
