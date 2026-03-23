<div>
  <x-layouts::guest>
    <h2 class="text-center mb-6 text-3xl">Login Personalizado</h2>

    <div class="text-center underline mb-3 mt-3">
      <a href="{{ route('filament.admin.auth.register') }}" wire:navigate>New User</a>
    </div>

    <form wire:submit="login">

      <div>
        <label class="block text-sm font-medium mb-1 text-left">
          Email
        </label>

        <input type="email" wire:model="email" class="w-full border border-gray-700 rounded p-2 focus:border-indigo-600 focus:ring-indigo-600" placeholder="E-mail">

        @error('email')
        <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div>

        <div class="flex justify-between items-center mb-1 mt-3">
          <label class="text-sm font-medium">
            Senha
          </label>

          <a href="{{ route('filament.admin.auth.password-reset.request') }}" wire:navigate class="text-sm text-indigo-200 hover:underline">
            Esqueci a senha
          </a>

        </div>

        <input type="password" wire:model="password" class="w-full border border-gray-700 rounded p-2 focus:border-indigo-600 focus:ring-indigo-600" placeholder="Password">

        @error('password')
        <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
        @enderror

      </div>

      <div class="flex items-center gap-2 mt-3">
        <input type="checkbox" wire:model="remember" class="rounded border-gray-600 text-indigo-600 focus:ring-indigo-600">

        <label class="text-sm text-gray-700">
          Lembrar de mim
        </label>
      </div>

      <button type="submit" class="bg-indigo-600 w-full rounded p-2 mt-6">
        <span wire:loading.remove wire:target="login">Login</span>
        <span wire:loading wire:target="login">
          <x-loading />
        </span>
      </button>
    </form>
  </x-layouts::guest>
</div>
