<div>
  <x-layouts::guest>
    <h2 class="text-center mb-6 text-3xl">Resetar a Senha</h2>

    <form wire:submit="resetPassword">
      {{-- {{ $this->form }} --}}

       <div>
        <label class="block text-sm font-medium mb-1 text-left">
          E-mail
        </label>

        <input type="email" wire:model="email" disabled class="w-full border border-gray-700 rounded p-2 focus:border-indigo-600 focus:ring-indigo-600" placeholder="New Password" disabled>
      </div>

      <div class="mt-5">
        <label class="block text-sm font-medium mb-1 text-left">
          Password
        </label>

        <input type="password" wire:model="password" class="w-full border border-gray-700 rounded p-2 focus:border-indigo-600 focus:ring-indigo-600" placeholder="New Password">

        @error('password')
        <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="mt-5">
        <label class="block text-sm font-medium mb-1 text-left">
          Pssword Confirmation
        </label>

        <input type="password" wire:model="passwordConfirmation" class="w-full border border-gray-700 rounded p-2 focus:border-indigo-600 focus:ring-indigo-600" placeholder="Password Confirmation">

        @error('passwordConfirmation')
        <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
        @enderror
      </div>

      <button type="submit" class="bg-indigo-600 w-full rounded p-2 mt-6">
        <span wire:loading.remove wire:target="resetPassword">Resetar a Senha</span>
        <span wire:loading wire:target="resetPassword">
          <x-loading />
        </span>
      </button>
    </form>

  </x-layouts::guest>

</div>
