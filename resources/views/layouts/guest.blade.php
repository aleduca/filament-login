<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="utf-8">
  <title>Login</title>

  @vite('resources/css/app.css')
  @livewireStyles
</head>

<body class="min-h-screen flex items-center justify-center bg-gray-950">
  <livewire:auth.logo lazy />
  {{ $slot }}
  @livewireScripts
</body>

</html>
