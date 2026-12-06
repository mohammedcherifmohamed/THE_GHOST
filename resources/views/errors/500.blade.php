@extends('layouts.app')

@section('title', __('site.errors.code_500').' – MI Recruiting')
@section('meta_description', __('site.errors.500.text'))

@section('content')
  <x-error-page
    code="500"
    :eyebrow="__('site.errors.code_500')"
    :title="__('site.errors.500.title')"
    :text="__('site.errors.500.text')"
  />
@endsection
