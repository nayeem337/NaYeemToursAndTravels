@extends('Backend.main')

@section('title')
    Categories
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

        .category-container {
            padding: 20px;
            width: 100%;
        }

        .form-control {
            border-radius: 8px;
            padding: 12px;
            font-size: 1rem;
            width: 100%;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #6c757d;
            box-shadow: 0 0 0 0.2rem rgba(108, 117, 125, 0.25);
        }

        .form-control[readonly] {
            background: #e9ecef;
            cursor: not-allowed;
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
            .category-container {
                padding: 15px;
            }

            .form-control {
                padding: 10px;
                font-size: 0.95rem;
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
            .category-container {
                padding: 12px;
            }

            .form-control {
                padding: 9px;
                font-size: 0.9rem;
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
            .category-container {
                padding: 10px;
            }

            .form-control {
                padding: 8px;
                font-size: 0.85rem;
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
            .category-container {
                padding: 8px;
            }

            .form-control {
                padding: 6px;
                font-size: 0.8rem;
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
                <!-- Form Column -->
                <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                    <div class="portlet light bordered">
                        <div class="portlet-title">
                            <div class="caption font-red-sunglo">
                                <i class="icon-settings font-red-sunglo"></i>
                                <span class="caption-subject bold uppercase">Add Package Category</span>
                            </div>
                        </div>
                        <div class="portlet-body form">

                            <h4 class="text-center text-success"> {{ session('message') }} </h4>

                            <form method="POST"
                                action="{{ isset($category) ? route('category.update', $category->id) : route('category.store') }}">
                                @csrf



                                <div class="form-group">
                                    <label for="categoryName">Category Name</label>
                                    <input type="text" class="form-control" id="categoryName" name="name"
                                        value="{{ isset($category) ? $category->name : old('name') }}"
                                        placeholder="Enter category name" required>
                                </div>

                                <div class="form-group">
                                    <label for="categorySlug">Slug</label>
                                    <input type="text" class="form-control" id="categorySlug" name="slug"
                                        value="{{ isset($category) ? $category->slug : old('slug') }}"
                                        placeholder="Auto-generated slug" readonly>
                                </div>

                                <button type="submit" class="btn btn-primary">
                                    {{ isset($category) ? 'Update' : 'Save' }}
                                </button>



                            </form>
                        </div>
                    </div>
                </div>



                <!-- List Column -->
                <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                    <div class="portlet light bordered">
                        <div class="portlet-title">
                            <div class="caption font-red-sunglo">
                                <i class="icon-list font-red-sunglo"></i>
                                <span class="caption-subject bold uppercase">Package Categories List</span>
                            </div>
                        </div>
                        <div class="portlet-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th style="width: 5%">SL:</th>
                                            <th>Name</th>
                                            <th>Slug</th>
                                            <th style="width: 20%">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($categories as $category)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $category->name }}</td>
                                                <td>{{ $category->slug }}</td>
                                                <td>
                                                    <a href="{{ route('category.edit', $category->id) }}"
                                                        class="btn btn-primary btn-sm">Edit</a>

                                                    <form action="{{ route('category.destroy', $category->id) }}"
                                                        method="POST" style="display:inline-block;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm"
                                                            onclick="return confirm('Are you sure you want to delete this category?')">
                                                            Delete
                                                        </button>
                                                    </form>

                                                </td>
                                            </tr>
                                        @endforeach


                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>




            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const categoryInput = document.getElementById('categoryName');
            const slugInput = document.getElementById('categorySlug');

            // Auto-generate slug for add form
            categoryInput.addEventListener('input', function() {
                slugInput.value = generateSlug(this.value);
            });

            categoryInput.addEventListener('change', function() {
                if (!this.value) {
                    slugInput.value = '';
                }
            });

            // Generate slug function
            function generateSlug(text) {
                return text.toLowerCase()
                    .replace(/\s+/g, '-')
                    .replace(/[^\w\-]+/g, '')
                    .replace(/\-\-+/g, '-')
                    .replace(/^-+|-+$/g, '');
            }
        });
    </script>
@endsection
