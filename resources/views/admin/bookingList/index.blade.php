@extends('Backend.main')

@section('title')
    Booking Info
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

        .booking-container {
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

        /* Pagination Styling */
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

        @media (max-width: 992px) {
            .booking-container {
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
            }
        }

        @media (max-width: 768px) {
            .booking-container {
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
            .booking-container {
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
    </style>

    <div class="page-content-wrapper">
        <div class="page-content booking-container">
            <div class="row">
                <div class="col-12">
                    <div class="portlet light bordered">
                        <div class="portlet-title">
                            <div class="caption font-red-sunglo">
                                <i class="icon-list font-red-sunglo"></i>
                                <span class="caption-subject bold uppercase">Booking Info</span>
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
                                            <th>Phone</th>
                                            <th>Package</th>
                                            <th>Booked At</th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($bookings as $booking)
                                            <tr>
                                                <td>{{ $loop->iteration + ($bookings->currentPage() - 1) * $bookings->perPage() }}
                                                </td>
                                                <td>{{ $booking->name }}</td>
                                                <td>{{ $booking->phone }}</td>
                                                <td>{{ $booking->package->name ?? '-' }}</td>
                                                <td>{{ $booking->created_at->format('d M Y H:i') }}</td>
                                                <td class="text-center">
                                                    <form action="{{ route('booking.delete', $booking->id) }}"
                                                        method="POST" style="display:inline-block;"
                                                        onsubmit="return confirm('Are you sure you want to delete this booking?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center">No bookings found!</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            {{--  Pagination Section --}}
                            <div class="d-flex justify-content-center mt-4">
                                {!! $bookings->links('pagination::bootstrap-5') !!}
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
