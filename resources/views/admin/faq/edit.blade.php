@extends('Backend.main')

@section('title')
    Add FAQ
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
                                    Update FAQ
                                </span>
                            </div>
                        </div>
                        <br>
                        <br>
                        <div class="portlet-body form">
                            @if (session('message'))
                                <h4 class="text-center text-success">{{ session('message') }}</h4>
                            @endif

                            <form action="{{ route('faq.update', $faq->id) }}" method="POST">
                                @csrf

                                <!-- FAQ Question -->
                                <div class="form-group">
                                    <label for="faqQuestion">FAQ Question</label>
                                    <input type="text" class="form-control @error('question') is-invalid @enderror"
                                        id="faqQuestion" name="question" value="{{ old('question', $faq->question) }}">
                                    <!-- value is closed properly -->
                                    @error('question')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- FAQ Answer -->
                                <div class="form-group">
                                    <label for="faqAnswer">FAQ Answer</label>
                                    <textarea class="form-control summernote @error('answer') is-invalid @enderror" id="faqAnswer" name="answer"
                                        rows="6" placeholder="Enter FAQ answer">{{ old('answer', $faq->answer) }}</textarea>
                                    @error('answer')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>


                                <button type="submit" class="btn btn-primary"> Update </button>
                            </form>


                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
