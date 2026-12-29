<x-layout title="Books">
  <p><label>Search: <input type="search" id="word"></label></p>
  <p id="message" role="status"></p>
  <ul id="list"></ul>
  @can('change-books')
    <form id="add">
      <label>Title: <input name="title" required maxlength="100"></label>
      <label>Author: <input name="author" required maxlength="60"></label>
      <label>Year: <input name="year" inputmode="numeric" size="4" required></label>
      <button>Add</button>
    </form>
  @endcan
  <script src="/books.js"></script>
</x-layout>
