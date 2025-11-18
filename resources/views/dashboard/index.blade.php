@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
  <div class="p-4 bg-white rounded shadow">
    <h3 class="text-sm text-gray-500">Total Dokumen</h3>
    <p class="text-2xl font-semibold">{{ $totalDocuments }}</p>
  </div>
  <div class="p-4 bg-white rounded shadow">
    <h3 class="text-sm text-gray-500">Total Kategori</h3>
    <p class="text-2xl font-semibold">{{ $totalCategories }}</p>
  </div>
  <div class="p-4 bg-white rounded shadow">
    <h3 class="text-sm text-gray-500">Recent Uploads</h3>
    <ul class="mt-2">
      @foreach($recent as $r)
      <li class="text-sm">{{ $r->title }} <span class="text-xs text-gray-400">({{ $r->created_at->diffForHumans() }})</span></li>
      @endforeach
    </ul>
  </div>
</div>
@endsection
