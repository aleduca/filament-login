<div>
  <x-layouts::guest>
    <h2 class="text-center mb-6 text-3xl">Esqueceu a Senha?</h2>

    <form wire:submit="request">
      {{ $this->form }}

      <button type="submit" class="bg-indigo-600 w-full rounded p-2 mt-6">
        <span wire:loading.remove wire:target="request">Enviar e-mail</span>
        <span wire:loading wire:target="request">
          <x-loading />
        </span>
      </button>
    </form>

    <a href="{{ route('filament.admin.auth.login') }}" wire:navigate class="text-sm text-indigo-300 hover:underline block mt-4">
      <- Voltar para o login </a>

  </x-layouts::guest>

</div>
