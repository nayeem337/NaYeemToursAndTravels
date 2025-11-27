@extends('Backend.main')

@section('title')
    Blog List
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

        .blog-container {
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

        .blog-image {
            max-width: 100px;
            border-radius: 6px;
        }
    </style>

    <div class="page-content-wrapper">
        <div class="page-content blog-container">
            <div class="row">
                <div class="col-12">
                    <div class="portlet light bordered">
                        <div class="portlet-title">
                            <div class="caption font-red-sunglo">
                                <i class="icon-list font-red-sunglo"></i>
                                <span class="caption-subject bold uppercase"> Blog List</span>
                            </div>
                        </div>

                        @if (session('message'))
                            <h4 class="text-center text-success">{{ session('message') }}</h4>
                        @endif

                        <div class="portlet-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>SL</th>
                                            <th>Title</th>
                                            {{-- <th>Slug</th>
                                            <th>Author Name</th>
                                            <th>Publication Date</th>
                                            <th>Content</th> --}}
                                            <th>Image</th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($blogs as $blog)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $blog->title }}</td>
                                                {{-- <td>{{ $blog->slug }}</td>
                                                <td>{{ $blog->author }}</td>
                                                <td>{{ $blog->publication_date }}</td>
                                                <td>{!! Str::limit(strip_tags($blog->content), 100, '...') !!}</td> --}}
                                                <td>
                                                    @if ($blog->image)
                                                        <img src="{{ asset('upload/blogs/' . $blog->image) }}"
                                                            alt="Blog Image" class="blog-image" height="100">
                                                    @else
                                                        No Image!
                                                    @endif
                                                </td>

                                                <td class="text-center">
                                                    <a href="{{ route('blogs.edit', $blog->id) }}"
                                                        class="btn btn-primary btn-sm">Edit</a>

                                                    <form action="{{ route('blogs.delete', $blog->id) }}" method="POST"
                                                        style="display:inline-block;"
                                                        onsubmit="return confirm('Are you sure you want to delete this blog?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                                    </form>
                                                </td>


                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="text-center">No blogs found.</td>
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
