@extends('layouts.app')

@section('content')
<div class="flex justify-between mb-4">
  <h2 class="text-xl font-semibold">Dokumen</h2>
  <div>
    <a class="px-4 py-2 bg-blue-600 text-white rounded" href="{{ route('documents.create') }}">Upload Dokumen</a>
  </div>
</div>

<form class="mb-4">
  <div class="flex gap-2">
    <input name="keyword" value="{{ $keyword ?? '' }}" class="border rounded px-3 py-2 flex-1" placeholder="Cari..." />
    <button class="px-3 py-2 bg-gray-200 rounded">Cari</button>
  </div>
</form>

<div class="bg-white rounded shadow overflow-hidden">
  <table class="min-w-full">
    <thead class="bg-gray-50">
      <tr>
        <th class="px-4 py-2 text-left">Judul</th>
        <th class="px-4 py-2">Kategori</th>
        <th class="px-4 py-2">Uploaded</th>
        <th class="px-4 py-2">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @foreach($documents as $doc)
      <tr class="border-t">
        <td class="px-4 py-2">{{ $doc->title }}</td>
        <td class="px-4 py-2">{{ $doc->category->name ?? '-' }}</td>
        <td class="px-4 py-2">{{ $doc->created_at->format('Y-m-d') }}</td>
        <td class="px-4 py-2">
          <a class="px-2 py-1 bg-green-600 text-white rounded text-sm" href="{{ route('documents.download',$doc) }}">Download</a>
          <a class="px-2 py-1 bg-gray-200 rounded text-sm" href="{{ route('documents.show',$doc) }}">Detail</a>
          @if(auth()->user()->role == 'admin')
          <form action="{{ route('documents.destroy',$doc) }}" method="POST" class="inline">@csrf @method('DELETE')<button class="px-2 py-1 bg-red-600 text-white rounded text-sm">Hapus</button></form>
          @endif
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>

<div class="mt-4">{{ $documents->links() }}</div>
@endsection
