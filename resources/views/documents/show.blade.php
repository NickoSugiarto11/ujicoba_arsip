@extends('layouts.app')

@section('content')
<div class="bg-white p-4 rounded shadow">
  <h2 class="text-xl font-semibold">{{ $document->title }}</h2>
  <p class="text-sm text-gray-600">Kategori: {{ $document->category->name ?? '-' }} — Uploaded: {{ $document->created_at->format('Y-m-d H:i') }}</p>
  <div class="mt-3">{{ $document->summary }}</div>
  <div class="mt-4">
    <a href="{{ route('documents.download',$document) }}" class="px-3 py-2 bg-green-600 text-white rounded">Download</a>
  </div>

  <div class="mt-4">
    <iframe src="{{ asset('storage/documents/'.$document->filename) }}" class="w-full h-[600px] border"></iframe>
  </div>
</div>
@endsection
