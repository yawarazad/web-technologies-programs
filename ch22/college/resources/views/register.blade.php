<x-layout title="Register">
  <form method="post">
    @csrf
    <x-field name="name" label="Name" autocomplete="name" />
    <x-field name="email" label="Email" type="email" autocomplete="email" />
    <x-field name="password" label="Password (at least 12 characters)" type="password"
      autocomplete="new-password" />
    <x-field name="password_confirmation" label="Password again" type="password"
      autocomplete="new-password" />
    <button>Register</button>
  </form>
</x-layout>
