@extends('app')
@section('title', 'Customers')
@section('title-bar-actions')
@endsection
@section('content')
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-semibold text-gray-900">Customers</h2>
        @include('_partials.export-dropdown')
    </div>
    <s-page heading="Customers">
        <s-section>
            <s-text>Customers</s-text>
        </s-section>
    </s-page>
@endsection