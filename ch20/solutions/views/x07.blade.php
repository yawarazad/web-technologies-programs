<x-layout title="Progress">
  <x-progress :value="30" :max="40" label="Pages read" />
  <x-progress :value="150" label="Exercises" />
  <x-progress :value="5" :max="0" label="Nothing planned" />
</x-layout>
