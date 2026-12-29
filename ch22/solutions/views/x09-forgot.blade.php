<x-layout title="Forgotten Password">
  <form method="post">
    @csrf
    <x-field name="email" label="Email" type="email" />
    <button>Send a link</button>
  </form>
</x-layout>
