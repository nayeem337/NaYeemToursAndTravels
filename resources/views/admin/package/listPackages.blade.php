@extends('Backend.main')

@section('title')
    Packages List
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

        .package-container {
            padding: 20px;
            width: 100%;
        }

        .btn-primary,
        .btn-danger {
            border-radius: 8px;
            padding: 10px 20px;
            font-size: 1rem;
            transition: all 0.3s ease;
            margin: 10px 5px;
        }

        .btn-primary {
            background-color: #6c757d;
            border-color: #6c757d;
        }

        .btn-primary:hover {
            background-color: #5a6268;
            border-color: #545b62;
        }

        .btn-danger {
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

        @media (max-width: 992px) {
            .package-container {
                padding: 15px;
            }

            .btn-primary,
            .btn-danger {
                padding: 8px 15px;
                font-size: 0.95rem;
            }

            .btn-sm {
                padding: 5px 8px;
                font-size: 0.8rem;
            }

            .caption {
                font-size: 1.6rem;
            }

            .table th,
            .table td {
                padding: 10px;
                font-size: 0.9rem;
                Riley Hickman
            }
        }

        @media (max-width: 768px) {
            .package-container {
                padding: 12px;
            }

            .btn-primary,
            .btn-danger {
                padding: 7px 12px;
                font-size: 0.9rem;
            }

            .btn-sm {
                padding: 4px 7px;
                font-size: 0.75rem;
            }

            .caption {
                font-size: 1.4rem;
            }

            .table th,
            .table td {
                padding: 8px;
                font-size: 0.85rem;
            }
        }

        @media (max-width: 576px) {
            .package-container {
                padding: 10px;
            }

            .btn-primary,
            .btn-danger {
                padding: 6px 10px;
                font-size: 0.85rem;
            }

            .btn-sm {
                padding: 4px 6px;
                font-size: 0.7rem;
            }

            .caption {
                font-size: 1.3rem;
            }

            .table th,
            .table td {
                padding: 6px;
                font-size: 0.8rem;
            }
        }

        @media (max-width: 360px) {
            .package-container {
                padding: 8px;
            }

            .btn-primary,
            .btn-danger {
                padding: 5px 8px;
                font-size: 0.8rem;
            }

            .btn-sm {
                padding: 3px 5px;
                font-size: 0.65rem;
            }

            .caption {
                font-size: 1.2rem;
            }

            .table th,
            .table td {
                padding: 5px;
                font-size: 0.75rem;
            }
        }
    </style>

    <div class="page-content-wrapper">
        <div class="page-content">
            <div class="row">
                <!-- List Column -->
                <div class="col-12">
                    <div class="portlet light bordered">
                        <div class="portlet-title">
                            <div class="caption font-red-sunglo">
                                <i class="icon-list font-red-sunglo"></i>
                                <span class="caption-subject bold uppercase">Packages List</span>
                            </div>
                        </div>
                        <div class="portlet-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>SL</th>
                                            <th>Package Category</th>
                                            <th>Package Name</th>
                                            <th>Title</th>
                                            <th>Hotel Name</th>
                                            <th>Price</th>
                                            <th>Discount</th>

                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($packages as $key => $package)
                                            <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td>{{ $package->category->name ?? 'N/A' }}</td>
                                                <td>{{ $package->name ?? 'N/A' }}</td>
                                                <td>{{ $package->title }}</td>
                                                <td>{{ $package->hotel_name ?? 'N/A' }}</td>
                                                <td>{{ $package->price }}</td>
                                                <td>{{ $package->discount ?? 'N/A' }}</td>

                                                <td class="text-center">
                                                    <a href="{{ route('package.edit', $package->id) }}"
                                                        class="btn btn-primary btn-sm">Edit</a>
                                                    <form action="{{ route('package.delete', $package->id) }}"
                                                        method="POST" style="display:inline-block;"
                                                        onsubmit="return confirm('Are you sure you want to delete this package?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm">
                                                            Delete
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center">No packages found.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
