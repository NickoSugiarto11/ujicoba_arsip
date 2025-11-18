@extends('layouts.app')

@section('content')
<h2 class="text-lg font-semibold mb-2">Upload Dokumen</h2>

<form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 bg-white p-4 rounded shadow">
  @csrf
  <div>
    <label class="block text-sm">Judul</label>
    <input name="title" class="border rounded w-full p-2" required>
  </div>
  <div>
    <label class="block text-sm">Kategori</label>
    <select name="category_id" class="border rounded w-full p-2" required>
      <option value="">-- Pilih --</option>
      @foreach($categories as $cat)
      <option value="{{ $cat->id }}">{{ $cat->name }}</option>
      @endforeach
    </select>
  </div>
  <div>
    <label class="block text-sm">File</label>
    <input type="file" name="file" class="border rounded w-full p-2" required>
  </div>
  <div>
    <label class="block text-sm">Ringkasan</label>
    <textarea name="summary" class="border rounded w-full p-2"></textarea>
  </div>
  <div>
    <button class="px-4 py-2 bg-blue-600 text-white rounded">Upload</button>
  </div>
</form>
@endsection
