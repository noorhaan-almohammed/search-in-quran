@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h4 class="mb-4 text-center">البحث الدلالي في التفسير</h4>

                    <!-- نموذج البحث -->
                    <form id="search-form" class="mb-4">
                        <div class="input-group">
                            <input type="text" id="question" class="form-control form-control-lg rounded-end-3 rounded-start-0" placeholder="اكتب سؤالك هنا..." required>
                            <button class="btn btn-primary btn-lg rounded-end-0 rounded-start-3" type="submit">بحث</button>
                        </div>
                    </form>

                    <!-- عرض النتائج -->
                    <div id="result" style="display:none;">
                        <h5 class="mb-3">النتائج:</h5>
                        <div id="result-content" class="d-flex flex-column gap-3"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
