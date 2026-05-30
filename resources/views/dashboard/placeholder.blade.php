@extends('layouts.dashboard-layout')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-6">{{ $title ?? 'Page' }}</h1>
    <p class="text-gray-500">{{ $summary ?? '' }}</p>
</div>
@endsection
