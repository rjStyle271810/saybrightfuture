@extends('layouts.admin')

@section('title', 'Edit Field Group: ' . $fieldGroup->title)
@section('page-title', 'Edit Field Group')

@section('content')
    @include('admin.acf.builder', ['fieldGroup' => $fieldGroup])
@endsection
