@extends('Backend.main')

@section('title')
    Slider List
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

        .slider-container {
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

        .slider-image {
            max-width: 200px;
            border-radius: 6px;
        }

        @media (max-width: 992px) {
            .slider-container {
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
            .slider-container {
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
            .slider-container {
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
        <div class="page-content slider-container">
            <div class="row">
                <div class="col-12">
                    <div class="portlet light bordered">
                        <div class="portlet-title">
                            <div class="caption font-red-sunglo">
                                <i class="icon-list font-red-sunglo"></i>
                                <span class="caption-subject bold uppercase">Slider List</span>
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
                                            <th>Title</th>
                                            {{-- <th>Slug</th>
                                            <th>Short Description</th> --}}
                                            <th>Image</th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($sliders as $slider)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $slider->title }}</td>
                                                {{-- <td>{{ $slider->slug }}</td>
                                                <td>{{ Str::limit($slider->short_description, 100, '...') }}</td> --}}
                                                <td>
                                                    @if ($slider->image)
                                                        <img src="{{ asset($slider->image) }}" alt="Slider Image"
                                                            class="slider-image" height="100" width="600">
                                                    @else
                                                        N/A
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <a href="{{ route('slider.edit', $slider->id) }}"
                                                        class="btn btn-primary btn-sm">Edit</a>
                                                    <form action="{{ route('slider.delete', $slider->id) }}" method="POST"
                                                        style="display:inline-block;"
                                                        onsubmit="return confirm('Are you sure you want to delete this slider?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center">No sliders found.</td>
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
