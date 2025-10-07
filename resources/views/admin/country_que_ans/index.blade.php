---
### ✅ `resources/views/admin/country_que_ans/index.blade.php`
```blade
@extends('layouts.app')

@section('title', 'Country Q&A List')

@section('content')
@include('common.alert')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Country Q&A List
                        <a href="{{ route('country.qa.create', $country_id) }}" class="btn btn-sm btn-primary" style="float: right;">
                            <i class="far fa-plus"></i> Question Answer
                        </a>
                    </h5>
                </div>
                <div class="card-body">
                    <form id="bulkDeleteForm" method="POST" action="{{ route('country.qa.bulk-delete', $country_id) }}">
                        @csrf
                        <div class="mb-3 d-flex justify-content-between">
                            <div>
                                <input type="text" name="search" class="form-control" placeholder="Search Question" value="{{ request('search') }}">
                            </div>
                            <div>
                                <button type="submit" class="btn btn-danger" id="bulkDelete">Delete Selected</button>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th><input type="checkbox" id="checkAll"></th>
                                        <th>Question</th>
                                        <th>Answer</th>
                                        <th>Status</th>
                                        <th>Created At</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($data as $item)
                                    <tr>
                                        <td><input type="checkbox" name="ids[]" value="{{ $item->id }}"></td>
                                        <td>{{ $item->question }}</td>
                                        <td>{{ \Illuminate\Support\Str::words(strip_tags($item->answer), 20, '...') }}</td>
                                        <td>
                                            <a href="{{ route('country.qa.toggle-status', [$country_id, $item->id]) }}">
                                                <span class="badge {{ $item->iStatus ? 'bg-success' : 'bg-danger' }}">
                                                    {{ $item->iStatus ? 'Active' : 'Inactive' }}
                                                </span>
                                            </a>
                                        </td>
                                        <td>{{ $item->created_at }}</td>
                                        <td>
                                            <a href="{{ route('country.qa.edit', [$country_id, $item->id]) }}" class="btn btn-sm btn-info"><i class="fas fa-edit"></i></a>
                                            <form action="{{ route('country.qa.destroy', [$country_id, $item->id]) }}" method="POST" style="display:inline-block">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </form>
                    <div class="d-flex justify-content-center mt-3">
                        {{ $data->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.getElementById('checkAll').onclick = function () {
        let checkboxes = document.getElementsByName('ids[]');
        for (let checkbox of checkboxes) {
            checkbox.checked = this.checked;
        }
    }
</script>
@endsection