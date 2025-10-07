@extends('layouts.app')

@section('title', 'Inquiries')

@section('content')

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            {{-- Alert Messages --}}
            @include('common.alert')

            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Inquiries</h5>
                    <button id="bulk-delete-btn" class="btn btn-danger btn-sm">Delete Selected</button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" id="select-all"></th>
                                    
                                    <th>Inquery For</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Created At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($inquiries as $inquiry)
                                    <tr id="row-{{ $inquiry->id }}">
                                        <td><input type="checkbox" class="row-checkbox" value="{{ $inquiry->id }}"></td>
                                        <td>{{ $inquiry->course ?? 'Contact Us' }}</td>
                                        <td>{{ $inquiry->name }}</td>
                                        <td>{{ $inquiry->email }}</td>
                                        <td>{{ $inquiry->phone }}</td>
                                        <td>{{ $inquiry->created_at ? $inquiry->created_at->format('d M Y') : '' }}</td>
                                        <td>
                                            <button type="button" class="btn btn-info btn-sm view-btn" data-id="{{ $inquiry->id }}">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button type="button" class="btn btn-danger btn-sm single-delete" data-id="{{ $inquiry->id }}">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">No Inquiries Found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-center mt-3">
                        {{ $inquiries->links() }}
                    </div>
                </div>
            </div>

            {{-- VIEW MODAL --}}
            <div class="modal fade" id="viewModal" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-info text-white">
                            <h5 class="modal-title">Inquiry Details</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p><strong>Name:</strong> <span id="view-name"></span></p>
                            <p><strong>Email:</strong> <span id="view-email"></span></p>
                            <p><strong>Phone:</strong> <span id="view-phone"></span></p>
                            <p><strong>Message:</strong></p>
                            <p id="view-message"></p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // SELECT ALL CHECKBOX
    $('#select-all').on('change', function () {
        $('.row-checkbox').prop('checked', $(this).prop('checked'));
    });

    // BULK DELETE
    $('#bulk-delete-btn').on('click', function () {
        let selected = [];
        $('.row-checkbox:checked').each(function () {
            selected.push($(this).val());
        });

        if (selected.length === 0) {
            alert('Please select at least one inquiry.');
            return;
        }

        if (!confirm('Are you sure you want to delete selected inquiries?')) return;

        $.ajax({
            url: "{{ route('inquiry.bulk-delete') }}",
            type: "POST",
            data: JSON.stringify({ ids: selected }),
            contentType: "application/json",
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            success: function (data) {
                if (data.success) {
                    alert(data.message);
                    location.reload();
                } else {
                    alert(data.message);
                }
            },
            error: function () {
                alert('Something went wrong. Please try again.');
            }
        });
    });

    // SINGLE DELETE
    $('.single-delete').on('click', function () {
        let id = $(this).data('id');
        if (!confirm('Are you sure you want to delete this inquiry?')) return;

        $.ajax({
            url: "{{ url('admin/inquiry/delete') }}/" + id,
            type: "DELETE",
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            success: function (data) {
                if (data.success) {
                    alert(data.message);
                    location.reload();
                } else {
                    alert('Unable to delete inquiry.');
                }
            },
            error: function () {
                alert('Something went wrong. Please try again.');
            }
        });
    });

    // VIEW INQUIRY DETAILS
    $('.view-btn').on('click', function () {
        let id = $(this).data('id');
        $.get("{{ url('admin/inquiry/view') }}/" + id, function (data) {
            $('#view-name').text(data.name);
            $('#view-email').text(data.email);
            $('#view-phone').text(data.phone);
            $('#view-message').text(data.message);
            new bootstrap.Modal(document.getElementById('viewModal')).show();
        });
    });
</script>
@endsection
