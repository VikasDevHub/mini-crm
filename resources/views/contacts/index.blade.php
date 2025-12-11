@extends('layouts.admin')
@section('page-title','Contacts')
@section('content')
<div class="mb-4 flex gap-4">
  <input id="q_name" placeholder="Search name" class="p-2 border" />
  <input id="q_email" placeholder="Search email" class="p-2 border" />
  <select id="q_gender" class="p-2 border">
    <option value="">Gender</option><option value="male">Male</option><option value="female">Female</option><option value="other">Other</option>
  </select>
  <button id="searchBtn" class="p-2 bg-black text-white">Search</button>
  <button id="createBtn" class="p-2 border">Create Contact</button>
</div>

<div id="contactsTable" class="bg-white rounded shadow p-4"></div>

@include('contacts._modals')
@endsection

@push('scripts')
<script type="module">
import { loadContacts } from '/resources/js/contacts.js';
loadContacts();
</script>
@endpush
