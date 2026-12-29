<x-layout title="Log In">
  <form method="post">
    @csrf
    <x-field name="email" label="Email" type="email" autocomplete="email" />
    <x-field name="password" label="Password" type="password"
      autocomplete="current-password" />
    <button>Log in</button>
  </form>
</x-layout>
