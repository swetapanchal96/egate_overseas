@extends('layouts.app')


@section('title', isset($data) ? 'Edit Country Q&A' : 'Add Country Q&A')


@section('content')
@include('common.alert')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <form method="POST"
                        action="{{ isset($data) ? route('country.qa.update', [$country_id, $data->id]) : route('country.qa.store', $country_id) }}">
                        @csrf
                        @if(isset($data)) @method('PUT') @endif


                        <input type="hidden" name="country_id" value="{{ $country_id }}">


                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Question <span style="color:red;">*</span></label>
                                <input type="text" name="question" value="{{ old('question', $data->question ?? '') }}"
                                    class="form-control">
                                @if($errors->has('question'))
                                <span class="text-danger">{{ $errors->first('question') }}</span>
                                @endif
                            </div>


                            <div class="col-md-12 mb-3">
                                <label class="form-label">Answer <span style="color:red;">*</span></label>
                                <textarea name="answer" class="form-control ckeditor"
                                    rows="4">{{ old('answer', $data->answer ?? '') }}</textarea>
                                @if($errors->has('answer'))
                                <span class="text-danger">{{ $errors->first('answer') }}</span>
                                @endif
                            </div>


                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status</label>
                                <select name="iStatus" class="form-control">
                                    <option value="1" {{ (isset($data) && $data->iStatus == 1) ? 'selected' : ''
                                        }}>Active</option>
                                    <option value="0" {{ (isset($data) && $data->iStatus == 0) ? 'selected' : ''
                                        }}>Inactive</option>
                                </select>
                            </div>
                        </div>


                        <button type="submit" class="btn btn-success">{{ isset($data) ? 'Update' : 'Submit' }}</button>
                        <a href="{{ route('country.qa.index', $country_id) }}" class="btn btn-secondary">Back</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
<script src="https://cdn.ckeditor.com/4.21.0/standard/ckeditor.js"></script>
<script>
    CKEDITOR.replace('answer');
</script>