<x-layout title="New Password">
  <form method="post" action="{{ route('password.store') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <input type="hidden" name="email" value="{{ $email }}">
    <x-field name="password" label="New password" type="password" />
    <x-field name="password_confirmation" label="New password again" type="password" />
    @error('email') <p class="error">{{ $message }}</p> @enderror
    <button>Save</button>
  </form>
</x-layout>
