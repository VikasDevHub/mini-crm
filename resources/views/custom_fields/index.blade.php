@extends('layouts.admin')
@section('page-title','Custom Fields')
@section('content')
<div class="bg-white p-6 rounded shadow">
  <a href="{{ route('custom-fields.create') }}" class="p-2 border">Create Field</a>
  <ul>@foreach($fields as $f)<li>{{ $f->label }} ({{ $f->key }}) - {{ $f->type }}</li>@endforeach</ul>
</div>
@endsection
