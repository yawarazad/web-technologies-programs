<x-layout :title="__('Welcome')">
  <form method="post" lang="en">
    @csrf
    <button name="lang" value="en">English</button>
    <button name="lang" value="hi" lang="hi">हिन्दी</button>
  </form>
</x-layout>
