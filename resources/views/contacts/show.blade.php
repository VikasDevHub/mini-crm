@extends('layouts.admin')
@section('page-title','Contact Details')
@section('content')
<div class="bg-white p-6 rounded shadow">
  <h2 class="text-xl font-bold">{{ $contact->name }}</h2>
  <p>Email: {{ $contact->email }}</p>
  <p>Phone: {{ $contact->phone }}</p>
  <p>Gender: {{ $contact->gender }}</p>
  @if($contact->profile_image)<img src="{{ asset('storage/'.$contact->profile_image) }}" class="w-32 h-32 object-cover"/>@endif
  <h3 class="mt-4 font-semibold">Custom Fields</h3>
  <ul>@foreach($contact->customValues as $cv)<li>{{ $cv->customField->label }}: {{ $cv->value }}</li>@endforeach</ul>
</div>
@endsection
