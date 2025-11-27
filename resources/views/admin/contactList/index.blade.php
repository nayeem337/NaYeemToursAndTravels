@extends('Backend.main')

@section('title')
    Contact Info
@endsection

@section('content')
    <style>
        body {
            background-color: #f8f9fa;
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .contact-container {
            padding: 20px;
            width: 100%;
        }

        .btn-danger {
            border-radius: 8px;
            padding: 10px 20px;
            font-size: 1rem;
            transition: all 0.3s ease;
            margin: 10px 5px;
            background-color: #dc3545;
            border-color: #dc3545;
        }

        .btn-danger:hover {
            background-color: #c82333;
            border-color: #bd2130;
        }

        .btn-sm {
            padding: 6px 10px;
            font-size: 0.85rem;
            line-height: 1.5;
            border-radius: 6px;
        }

        .caption {
            color: #495057;
            font-weight: 600;
            margin: 20px 0;
            font-size: 1.8rem;
        }

        .table {
            width: 100%;
            margin-bottom: 1rem;
            border-collapse: collapse;
        }

        .table th,
        .table td {
            padding: 12px;
            vertical-align: middle;
            border: 1px solid #dee2e6;
        }

        .table th {
            background-color: #343a40;
            color: white;
        }

        .portlet {
            margin-bottom: 20px;
        }

        .pagination {
            display: flex;
            gap: 8px;
        }

        .pagination .page-item .page-link {
            border-radius: 8px;
            padding: 8px 14px;
            font-size: 0.95rem;
            font-weight: 500;
            color: #343a40;
            border: 1px solid #dee2e6;
            transition: all 0.3s ease;
        }

        .pagination .page-item.active .page-link {
            background-color: #6c757d;
            border-color: #6c757d;
            color: white;
            box-shadow: 0 4px 8px rgba(108, 117, 125, 0.4);
        }

        .pagination .page-item .page-link:hover {
            background-color: #f1f1f1;
            border-color: #adb5bd;
        }
    </style>

    <div class="page-content-wrapper">
        <div class="page-content contact-container">
            <div class="row">
                <div class="col-12">
                    <div class="portlet light bordered">
                        <div class="portlet-title">
                            <div class="caption font-red-sunglo">
                                <i class="icon-list font-red-sunglo"></i>
                                <span class="caption-subject bold uppercase">Contact Info</span>
                                @if (session('message'))
                                    <h4 class="text-center text-success">{{ session('message') }}</h4>
                                @endif
                            </div>
                        </div>

                        <div class="portlet-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>SL</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Subject</th>
                                            <th>Phone</th>
                                            <th>Comment</th>
                                            <th>Submitted At</th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($contacts as $contact)
                                            <tr>
                                                <td>{{ $loop->iteration + ($contacts->currentPage() - 1) * $contacts->perPage() }}
                                                </td>
                                                <td>{{ $contact->name }}</td>
                                                <td>{{ $contact->email }}</td>
                                                <td>{{ $contact->subject }}</td>
                                                <td>{{ $contact->phone }}</td>
                                                <td>{{ $contact->comment }}</td>
                                                <td>{{ $contact->created_at->format('d M Y H:i') }}</td>
                                                <td class="text-center">
                                                    <form action="{{ route('contact.delete', $contact->id) }}"
                                                        method="POST" style="display:inline-block;"
                                                        onsubmit="return confirm('Are you sure you want to delete this message?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="text-center">No contact messages found!</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex justify-content-center mt-4">
                                {!! $contacts->links('pagination::bootstrap-5') !!}
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
