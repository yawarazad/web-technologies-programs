<x-layout title="Change the Password">
  <form method="post">
    @csrf
    @method('PUT')
    <x-field name="old_password" label="Old password" type="password" />
    <x-field name="password" label="New password" type="password" />
    <x-field name="password_confirmation" label="New password again" type="password" />
    <button>Save</button>
  </form>
</x-layout>
