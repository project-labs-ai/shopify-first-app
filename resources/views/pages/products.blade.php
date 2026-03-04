@extends('app')
@section('title', 'Products')
@section('title-bar-actions')
    <button variant="primary">Sync Products</button>
@endsection
@section('content')
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-semibold text-gray-900">Products</h2>
        @include('_partials.export-dropdown')
    </div>
    <s-page heading="Products">
        <s-section>
            <s-text>Products</s-text>
        </s-section>
    </s-page>
@endsection