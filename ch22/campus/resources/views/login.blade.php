<x-layout title="Log In">
  <form method="post">
    @csrf
    <x-field name="email" label="Email" type="email" autocomplete="email" />
    <p><label for="password">Password:</label>
      <input type="password" id="password" name="password"
        autocomplete="current-password"></p>
    <p><button>Log in</button></p>
  </form>
</x-layout>
