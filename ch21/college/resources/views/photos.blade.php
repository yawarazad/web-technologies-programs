<x-layout title="Photos">
  <form method="post" action="{{ route('photos') }}" enctype="multipart/form-data">
    @csrf
    <p><label>Title: <input name="title" value="{{ old('title') }}"></label></p>
    <p><label>Photo: <input type="file" name="photo" accept="image/*"></label></p>
    <button>Upload</button>
  </form>
  @foreach ($errors->all() as $message)
    <p class="error">{{ $message }}</p>
  @endforeach
  @foreach ($photos as $photo)
    <form method="post" action="{{ route('photos.destroy', $photo) }}">
      @csrf
      @method('DELETE')
      <p><img src="{{ asset('storage/' . $photo->path) }}" alt="{{ $photo->title }}"
           width="160"> <button>Delete</button></p>
    </form>
  @endforeach
</x-layout>
