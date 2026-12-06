@extends('layouts.app')

@section('title', __('site.errors.code_404').' – MI Recruiting')
@section('meta_description', __('site.errors.404.text'))

@section('content')
  <x-error-page
    code="404"
    :eyebrow="__('site.errors.code_404')"
    :title="__('site.errors.404.title')"
    :text="__('site.errors.404.text')"
  />
@endsection
