@extends('layouts.admin.main')
@section('meta')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endsection
@section('content')
    <livewire:admin.schema.elemen-kuk-manager :unitId="$unit->id" />
@endsection

