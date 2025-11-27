@extends('Backend.main')

@section('title')
    Privacy And Policy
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

        .page-content {
            padding: 20px;
        }

        .form-group {
            margin-bottom: 1.5rem;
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

        .btn-primary {
            border-radius: 8px;
            padding: 10px 20px;
            font-size: 1rem;
            transition: all 0.3s ease;
            margin: 15px 10px;
            background-color: #6c757d;
            border-color: #6c757d;
        }

        .btn-primary:hover {
            background-color: #5a6268;
            border-color: #545b62;
        }

        .current-image {
            margin-top: 10px;
            max-width: 200px;
            border-radius: 8px;
        }
    </style>

    <div class="page-content-wrapper">
        <div class="page-content">
            <div class="row">
                <div class="col-6 offset-3">
                    <div class="portlet light bordered">
                        <div class="portlet-title">
                            <div class="caption font-red-sunglo">
                                <i class="icon-settings font-red-sunglo"></i>
                                <span class="caption-subject bold uppercase">
                                    Privacy And Policy
                                </span>
                            </div>
                        </div>
                        <br><br>
                        <div class="portlet-body form">
                            @if (session('message'))
                                <h4 class="text-center text-success">{{ session('message') }}</h4>
                            @endif

                            <form action="{{ route('privacy-and-policy.update', $policy->id) }}" method="POST">
                                @csrf

                                <!-- Title -->
                                <div class="form-group">
                                    <label for="policyTitle">Title</label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror"
                                        id="policyTitle" name="title"
                                        value="{{ isset($policy) ? $policy->title : old('title') }}"
                                        placeholder="Enter title" required>
                                    @error('title')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Slug -->
                                <div class="form-group">
                                    <label for="policySlug">Slug</label>
                                    <input type="text" class="form-control @error('slug') is-invalid @enderror"
                                        id="policySlug" name="slug"
                                        value="{{ isset($policy) ? $policy->slug : old('slug') }}"
                                        placeholder="Auto-generated slug" readonly>
                                    @error('slug')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Description -->

                                {{-- <div class="form-group">
                                    <label for="policyDescription">Description</label>
                                    <textarea class="form-control summernote @error('description') is-invalid @enderror" id="policyDescription"
                                        name="description" rows="6" placeholder="Enter description">
                                        {{ isset($policy) ? $policy->description : old('description') }}
                                    </textarea>
                                    @error('description')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div> --}}



                                <div class="form-group">
                                    <label for="policyDescription">Description</label>
                                    <textarea id="policyDescription" name="description" rows="6"
                                        class="form-control summernote @error('description') is-invalid @enderror" placeholder="Enter description">{{ old('description', $policy->description ?? '') }}</textarea>

                                    @error('description')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>


                                <button type="submit" class="btn btn-primary"> Save </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const titleInput = document.getElementById('policyTitle');
            const slugInput = document.getElementById('policySlug');

            titleInput.addEventListener('input', function() {
                slugInput.value = generateSlug(this.value);
            });

            function generateSlug(text) {
                return text.toLowerCase()
                    .replace(/\s+/g, '-') // spaces to dashes
                    .replace(/[^\w\-]+/g, '') // remove invalid chars
                    .replace(/\-\-+/g, '-') // collapse multiple dashes
                    .replace(/^-+|-+$/g, ''); // trim
            }
        });
    </script>
@endsection
