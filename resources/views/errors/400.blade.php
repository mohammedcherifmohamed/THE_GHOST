@extends('layouts.app')

@section('title', __('site.errors.code_400').' – MI Recruiting')
@section('meta_description', __('site.errors.400.text'))

@section('content')
  <x-error-page
    code="400"
    :eyebrow="__('site.errors.code_400')"
    :title="__('site.errors.400.title')"
    :text="__('site.errors.400.text')"
  />
@endsection
